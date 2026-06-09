<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\ActivityLog;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\User;
use App\Invitation;
use App\Person;
use Auth;
use Storage;
use Illuminate\Support\Facades\DB;

class StatusController extends Controller
{
    public function show()
    {

        $user = Auth::user();
        $activitylog = DB::table('activity_log')->latest()->get()->toArray();
        $invitations = DB::table('invitations')->get()->keyBy('id');
        $people = DB::table('people')->get()->keyBy('id');
        $users = DB::table('users')->get()->keyBy('id');
        $gifts = DB::table('gifts')->get()->keyBy('id');
        $pledges = DB::table('pledges')->get()->keyBy('id');
        $messages = DB::table('messages')->get()->keyBy('id');
        $payments = DB::table('payments')->get()->keyBy('id');

        return view('status')->with(compact('user', 'activitylog', 'invitations', 'people', 'users', 'gifts', 'pledges', 'messages', 'payments'));
    }

    public function generateInvitations()
    {
        $invitation_array = DB::table('invitations')->get()->toArray();

        $invitation_count = 0;
        $namecard_count = 0;
        $orderofservice_count = 0;

        foreach ($invitation_array as $invitation_details) {
            $people_array = DB::table('people')->where('invitation_id', $invitation_details->id)->get()->toArray();

            // Check they're not a linked one - if so skip
            if ($invitation_details->linked_id == 0){
                $invitation_count ++;
                Storage::disk('local')->put('public/invitations/invitation_'.$invitation_count.'.svg', view('rsvp/svgexport')->with(compact('invitation_details'))->render(), [ 'Content-type' => 'image/svg+xml']);
            } else {
                // Do nothing!
            }

            // If invitation isn't an evening one
            if ($invitation_details->evening == 0) {
                if (setting('moonshot.placename_all') == 1) {
                    foreach ($people_array as $person_details) {
                        $namecard_count++;
                        Storage::disk('local')->put('public/namecards/person_'.$namecard_count.'.svg', view('rsvp/placecard')->with(compact('person_details'))->render(), [ 'Content-type' => 'image/svg+xml']);
                    }
                } else {
                    foreach ($people_array as $person_details) {
                        if ($person_details->rsvp == 1) {
                            $namecard_count++;
                            Storage::disk('local')->put('public/namecards/person_'.$namecard_count.'.svg', view('rsvp/placecard')->with(compact('person_details'))->render(), [ 'Content-type' => 'image/svg+xml']);
                        }
                    }
                }

                // Generate orders of service
                foreach ($people_array as $person_details) {
                    if ($person_details->seat_id > 0) {
                        $orderofservice_count++;
                        Storage::disk('local')->put('public/ordersofservice/person_'.$orderofservice_count.'.svg', view('rsvp/orderofservice')->with(compact('person_details'))->render(), [ 'Content-type' => 'image/svg+xml']);
                    }
                }
            }
        }
        // TODO: Log that we've generated invitations
    }
}
