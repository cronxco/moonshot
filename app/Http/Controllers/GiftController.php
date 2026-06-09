<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\User;
use App\Gift;
use App\Pledge;
use App\Message;
use App\Payment;
use Illuminate\Support\Facades\DB;
use App\Notifications\NewUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Validator;
use Cartalyst\Stripe\Stripe;
use App\Notifications\FullyPaid;
use App\Notifications\PartlyPaid;
use App\Notifications\NewGift;

class GiftController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $gift_details = \App\Gift::with(['pledges'])->orderBy('date', 'asc')->get()->toArray();

        $user_messages = \App\Message::with(['pledge.gift', 'payments'])
            ->where('invitation_id', $user->invitation_id)
            ->get()->toArray();

        return view('gifts/index')->with(compact('user', 'gift_details', 'user_messages'));
    }

    public function newPledge($id = null, $type = null)
    {

        $user = Auth::user();
        $invitation_details = DB::table('invitations')->where('id', $user->invitation_id)->first();
        $gift_details = \App\Gift::with(['pledges'])->where('id', $id)->first();

        if ($type == "all") {
            return view('gifts/all')->with(compact('user', 'gift_details', 'invitation_details'));
        } elseif ($type == "custom") {
            return view('gifts/custom')->with(compact('user', 'gift_details', 'invitation_details'));
        } elseif ($type == "group") {
            return view('gifts/group')->with(compact('user', 'gift_details', 'invitation_details'));
        }
    }

    public function newPledgeDo(Request $request)
    {

        $user = Auth::user();

        // Get the request data
        $requestData = $request->all();

        // Custom messages
        $messages = [
            'same'    => 'The :attribute and :other must match.',
            'size'    => 'The :attribute must be exactly :size.',
            'between' => 'The :attribute value :input is not between :min and :max.',
            'in'      => 'The :attribute must be one of the following types: :values',
        ];

        // Validate with redirect
        Validator::make($request->all(), [
            'totalAmount' => 'required|between:0,'.$requestData["originalTotal"],
            'numberPeople' => 'required|between:1,10',
            'fromName' => 'required',
            'giftMessage' => 'required',
        ], $messages)->validate();

        $code = substr(md5(microtime()), rand(0, 26), 5);

        // Write pledge
        $pledge = new Pledge;

        $pledge->code = $code;
        $pledge->gift_id = $requestData['giftID'];
        $pledge->amount = $requestData['totalAmount'];
        $pledge->user_id = $user->id;
        $pledge->split_number = $requestData['numberPeople'];
        $pledge->save();

        $pledge_id = $pledge->id;

        $person_amount = ceil($requestData['totalAmount'] / $requestData['numberPeople']);

        $payment_code = self::addMessage($pledge_id, $person_amount, $requestData);

        $returnData['totalAmount'] = $requestData['totalAmount'];
        $returnData['numberPeople'] = $requestData['numberPeople'];
        $returnData['personAmount'] = $person_amount;
        $returnData['paymentCode'] = $payment_code;
        $returnData['groupCode'] = $code;

        \Notification::send($user, new NewGift($user));
        return view('gifts/conf/gift')->with(compact('returnData'));
    }

    public function editMessage($code)
    {
        $user = Auth::user();

        $message_details = \App\Message::with(['pledge.gift', 'payments'])
            ->where('invitation_id', $user->invitation_id)
            ->where('code', $code)
            ->first();

        if (is_null($message_details)) {
            // Not allowed
            abort(403, 'Unauthorized action.');
        } else {
            // Return  the management view
            return view('gifts/manage')->with(compact('user', 'message_details'));
        }
    }

    public function editMessageDo(Request $request)
    {
        // Get posted data
        $data = $request->all();
        // Update Details
        if (\App\Message::find($data['id'])->update(['from' => $data['from'], 'message' => $data['message']])) {
            $message = \App\Message::find($data['id']);
            $request->session()->flash('message.level', 'success');
            $request->session()->flash('message.content', "Message updated!");
            // log this action
            activity('gifts')->performedOn($message)->log('Message updated');
        } else {
            $request->session()->flash('message.level', 'danger');
            $request->session()->flash('message.content', 'Updating message failed. Please drop Dan or Will a message');
            // log this action
            activity('gifts')->log('Message editing failed');
        }
        // redirect back to the RSVP page
        return redirect('/gifts');
    }

    public function paymentDetails($code)
    {
        $user = Auth::user();
        // Check they should have access
        $message_details = \App\Message::with(['pledge.gift', 'payments'])
            ->where('invitation_id', $user->invitation_id)
            ->where('code', $code)
            ->first();
        if (is_null($message_details)) {
            // Not allowed
            abort(403, 'Unauthorized action.');
        } else {
            // Return  the management view
            return view('gifts/paymentdetails')->with(compact('user', 'message_details'));
        }
    }

    public function groupDetails($code)
    {
        $user = Auth::user();
        // Check they should have access
        $message_details = \App\Message::where('invitation_id', $user->invitation_id)
            ->where('code', $code)
            ->first();
        if (is_null($message_details)) {
            // Not allowed
            abort(403, 'Unauthorized action.');
        } else {
            // Get the group details
            $group_id = $message_details->pledge_id;
            $group_details = \App\Pledge::with(['messages.payments', 'gift'])
            ->where('id', $group_id)
            ->first();
            // Return  the management view
            return view('gifts/groupdetails')->with(compact('user', 'message_details', 'group_details'));
        }
    }

    public function joinPledge(Request $request)
    {

        $user = Auth::user();
        $invitation_details = DB::table('invitations')->where('id', $user->invitation_id)->first();
        // Get the request data
        $requestData = $request->all();
        $code = strtolower($requestData['groupCode']);
        // Check that the join code is valid
        if (\App\Pledge::where('code', $code)->exists() == 1) {
            // Get the pledge details
            $pledge_details = \App\Pledge::with(['gift', 'messages'])->where('code', $code)->first();
            $count = 0;
            foreach ($pledge_details['messages'] as $message) {
                $count ++;
            }
            if ($count >= $pledge_details['split_number']) {
                // Too many people
                // Set fail message
                $request->session()->flash('message.level', 'danger');
                $request->session()->flash('message.content', 'This group code has already been used the maximum number of times.');
                // log this action
                activity('gifts')->log('Expired group code '.$code.' used.');
                // Return
                return redirect('/gifts');
            } else {
                $creator = \App\User::where('id', $pledge_details['user_id'])->first();
                $amount = ceil($pledge_details['amount'] / $pledge_details['split_number']);
                // Return the view
                return view('gifts/join')->with(compact('user', 'pledge_details', 'amount', 'invitation_details', 'creator'));
            }
        } else {
            // ERROR
            return redirect('/gifts');
        }
    }

    public function joinPledgeDo(Request $request)
    {
        $user = Auth::user();

        // Get the request data
        $requestData = $request->all();

        // Custom messages
        $messages = [
            'same'    => 'The :attribute and :other must match.',
            'size'    => 'The :attribute must be exactly :size.',
            'between' => 'The :attribute value :input is not between :min and :max.',
            'in'      => 'The :attribute must be one of the following types: :values',
        ];

        // Validate with redirect
        Validator::make($request->all(), [
            'fromName' => 'required',
            'giftMessage' => 'required',
        ], $messages)->validate();

        $person_amount = ceil($requestData['totalAmount'] / $requestData['numberPeople']);

        $payment_code = self::addMessage($requestData['pledgeID'], $person_amount, $requestData);

        $returnData['totalAmount'] = $requestData['totalAmount'];
        $returnData['numberPeople'] = $requestData['numberPeople'];
        $returnData['personAmount'] = $person_amount;
        $returnData['paymentCode'] = $payment_code;

        \Notification::send($user, new NewGift($user));
        return view('gifts/conf/join')->with(compact('returnData'));
    }

    private function addMessage($pledge_id, $amount, $requestData)
    {
        $user = Auth::user();
        $paymentcode = "HM".rand(10000, 99999);

        // Write pledge
        $message = new Message;

        $message->pledge_id = $pledge_id;
        $message->user_id = $user->id;
        $message->invitation_id = $user->invitation_id;
        $message->code = $paymentcode;
        $message->amount = $amount;
        $message->from = $requestData['fromName'];
        $message->message = $requestData['giftMessage'];
        $message->save();

        return $paymentcode;
    }

    public function stripeTransaction(Request $request)
    {
        $user = Auth::user();

        $txData = $request->all();

        Storage::put('stripe.txt', print_r($txData, true));

        $stripe = new Stripe(env('STRIPE_SECRET'), '2018-11-08');

        try {
            $charge = $stripe->charges()->create([
                'amount' => $txData['personAmount'],
                'currency' => 'gbp',
                'description' => $txData['paymentCode'],
                'source' => $txData['stripeToken'],
                'statement_descriptor' => 'Dan & Will Honeymoon',
            ]);
        } catch (\Cartalyst\Stripe\Exception\InvalidRequestException $e) {
            // Get the status code
            $code = $e->getCode();

            // Get the error message returned by Stripe
            $message = $e->getMessage();

            // Get the error type returned by Stripe
            $type = $e->getErrorType();
            // Set fail message
            $request->session()->flash('message.level', 'danger');
            $request->session()->flash('message.content', 'Your payment failed, please contact Will for more information.');
            // log this action
            activity('payment')->log('Payment code '.$code.', error type '.$type.' with message '.$message);
            // Return
            return redirect('/gifts');
        } catch (\Cartalyst\Stripe\Exception\CardErrorException $e) {
            // Get the status code
            $code = $e->getCode();

            // Get the error message returned by Stripe
            $message = $e->getMessage();

            // Get the error type returned by Stripe
            $type = $e->getErrorType();
            // Set fail message
            $request->session()->flash('message.level', 'danger');
            $request->session()->flash('message.content', 'Your payment failed, please contact Will for more information.');
            // log this action
            activity('payment')->log('Payment code '.$code.', error type '.$type.' with message '.$message);
            // Return
            return redirect('/gifts');
        }

        $message = \App\Message::where('code', $txData['paymentCode'])->first();

        // Record the payment
        $payment = new Payment;
        $payment->message_id = $message->id;
        $payment->method = "stripe";
        $payment->amount = $txData['personAmount'];
        $payment->data = $charge;
        $payment->save();

        // You can only pay the full amount, so we can send the one notification here!
        \Notification::send($user, new FullyPaid($user));
        return view('gifts/conf/payment');
    }

    public function monzoTransaction(Request $request)
    {
        $txDetails = $request->all();
        Storage::put('transaction.txt', print_r($txDetails, true));

        // Find the transaction ID
        $txData = $txDetails['data'];
        $txCode = $txData['description'];
        $txAmount = $txData['amount'] / 100;

        // Define the Regex pattern
        $re = '/HM\d{5}/i';

        if (preg_match($re, $txCode)) {
        // Then do awesome payment handling stuff
            // First, check if the code matches with a message
            $code  = strtoupper($txCode);
            if (\App\Message::where('code', $code)->exists() == 1) {
                // Get message details & the corresponding user
                $message = \App\Message::with(['payments'])->where('code', $code)->first();
                $paid = 0;
                foreach ($message['payments'] as $payment) {
                    $paid = $paid + $payment['amount'];
                }
                $pledgeAmount = $message->amount;
                $newPaid = $paid + $txAmount;
                $user = \App\User::where('id', $message->user_id)->first();
                // Then, add the payment to the database
                $payment = new Payment;
                $payment->message_id = $message->id;
                $payment->method = "monzo";
                $payment->amount = $txAmount;
                $payment->save();
                // Check if it's now fully paid?
                if ($newPaid >= $pledgeAmount) {
                    //If so, send a notification confirming that it's all settled
                    \Notification::send($user, new FullyPaid($user));
                } else {
                    // If not, send a payment confirmation with the amount remaining
                    $amountRemaining = $pledgeAmount - $newPaid;
                    $user->amountRemaining = $amountRemaining;
                    $user->amountPaid = $newPaid;
                    $user->pledgeAmount = $pledgeAmount;
                    \Notification::send($user, new PartlyPaid($user));
                }
            }
        // End awesome payment handing
        }
    }

    public function __construct()
    {
        // Everything should be behind auth except the webhook
        $this->middleware('auth')->except('monzoTransaction');
    }
}
