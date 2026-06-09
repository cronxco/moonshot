<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\User;
use App\Invitation;
use App\Person;
use App\Music;
use Auth;
use Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\DB;
use App\Notifications\NewUser;
use App\Notifications\AllAttending;
use App\Notifications\AllDeclined;
use App\Notifications\PersonAttending;
use App\Notifications\PersonDeclined;
use App\Notifications\GenericAttending;
use App\Notifications\GenericDeclined;
use App\Notifications\PersonEdited;
use App\Notifications\GenericEdited;

class RSVPController extends Controller
{

    use RegistersUsers;

    protected $redirectTo = '/rsvp';

    // GET function
    public function newRSVP($code = null)
    {

        // Normalise the code

        $code  = strtoupper($code);

        // Check that the code is valid

        if (DB::table('invitations')->where('code', $code)->exists() == 0) {
            return redirect('/');
        } else {
            return view('rsvp/new', ['code' => $code]);
        }
    }

    // POST function
    public function createNewRSVP(Request $request, $code = null)
    {

        // Check that the code is valid

        if (DB::table('invitations')->where('code', $code)->exists() == 0) {
            return redirect('/');
        } else {
            // Get invitation number
            $invitation_id = DB::table('invitations')->where('code', $code)->value('id');

            // Check if evening invitation & amend role

            if (DB::table('invitations')->where('code', $code)->value('evening') == 0) {
                $role = '3';
            } else {
                $role = '4';
            }

            $this->validate($request, [
                    'name' => 'required|max:255',
                    'email' => 'required|email|max:255|unique:users',
                    'password' => 'required|confirmed|min:6',
                ]);

            // Get posted data
            $data = $request->all();

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => bcrypt($data['password']),
                'invitation_id' => $invitation_id,
                'role_id' => $role,
            ]);

            // Send email to confirm!
            $user->notify(new NewUser($user));

            // And now log them in!
            Auth::login($user);

            return redirect('/rsvp?tour=1');
        }
    }


    public function manage()
    {

        $user = Auth::user();
        $invitation_details = \App\Invitation::with(['people', 'users'])->where('id', '=', $user->invitation_id)->get()->first()->toArray();

        return view('rsvp/manage')->with(compact('user', 'invitation_details'));
    }

    public function updateRSVP(Request $request, $id, $action)
    {
        $user = Auth::user();
        // if $id = all
        if ($id == "all") {
            $invitation = \App\Invitation::find($user->invitation_id);
            // if $action = attending
            if ($action == "attending") {
                // Add check for unknown plus-ones
                if (\App\Person::where('invitation_id', $user->invitation_id)->where('plus_one', 1)->whereNull('first_name')->exists()) {
                    $request->session()->flash('message.level', 'danger');
                    $request->session()->flash('message.content', 'Please add the details for your plus one first');
                    // log this action
                    activity('rsvp')->log('All attending failed due to unnamed plus one');
                } elseif ($invitation->people()->update(['rsvp' => 1])) {
                    $request->session()->flash('message.level', 'success');
                    $request->session()->flash('message.content', 'Thank you for responding - we look forward to sharing our day with you');
                    // log this action
                    activity('rsvp')->performedOn($invitation)->log('All people on invitation '.$user->invitation_id.' marked as attending');
                    // send an email to confirm
                    $user->notify(new AllAttending($user));
                } else {
                    $request->session()->flash('message.level', 'danger');
                    $request->session()->flash('message.content', 'RSVP action failed. Please drop Dan or Will a message');
                    // log this action
                    activity('rsvp')->log('RSVP action failed');
                }
                // redirect back to the RSVP page
                return redirect('/rsvp');
            }
            // if $action = declined
            if ($action == "declined") {
                // mark everyone on the invitation as declined

                if ($invitation->people()->update(['rsvp' => 2])) {
                    $request->session()->flash('message.level', 'primary');
                    $request->session()->flash('message.content', "Thank you for taking the time to respond - sorry you're unable to join us - we've marked you as declined.");
                    // log this action
                    activity('rsvp')->performedOn($invitation)->log('All people on invitation '.$user->invitation_id.' marked as declined');
                    // send an email to confirm
                    $user->notify(new AllDeclined($user));
                } else {
                    $request->session()->flash('message.level', 'danger');
                    $request->session()->flash('message.content', 'RSVP action failed. Please drop Dan or Will a message');
                    // log this action
                    activity('rsvp')->log('RSVP action failed');
                }
                // redirect back to the RSVP page
                return redirect('/rsvp');
            }
        // if $id is something else
        } else {
            // check that the ID belongs to the current user's invitation...
            if (DB::table('people')->where('id', $id)->value('invitation_id') == $user->invitation_id) {
                $person = \App\Person::find($id);

                // if $action = attending
                if ($action == "attending") {
                    if (\App\Invitation::find($user->invitation_id)->people()->where('id', $id)->update(['rsvp' => 1])) {
                        $request->session()->flash('message.level', 'success');
                        $request->session()->flash('message.content', 'Thank you for responding - we look forward to sharing our day with you');
                        // log this action
                        activity('rsvp')->performedOn($person)->log('Person '.$id.' on invitation '.$user->invitation_id.' marked as attending');
                        // send an email to confirm
                        if ($person->email) {
                            $person->notify(new PersonAttending($person));
                        } else {
                            $user->notify(new GenericAttending($user));
                        }
                    } else {
                        $request->session()->flash('message.level', 'danger');
                        $request->session()->flash('message.content', 'RSVP action failed. Please drop Dan or Will a message');
                        // log this action
                        activity('rsvp')->log('RSVP action failed');
                    }
                    // redirect back to the RSVP page
                    return redirect('/rsvp');
                }
                // if $action = declined
                if ($action == "declined") {
                    // mark this person as declined
                    if (\App\Invitation::find($user->invitation_id)->people()->where('id', $id)->update(['rsvp' => 2])) {
                        $request->session()->flash('message.level', 'primary');
                        $request->session()->flash('message.content', "Thank you for taking the time to respond - sorry you're unable to join us - we've marked you as declined.");
                        // log this action
                        activity('rsvp')->performedOn($person)->log('Person '.$id.' on invitation '.$user->invitation_id.' marked as declined');
                        // send an email to confirm
                        if ($person->email) {
                            $person->notify(new PersonDeclined($person));
                        } else {
                            $user->notify(new GenericDeclined($user));
                        }
                    } else {
                        $request->session()->flash('message.level', 'danger');
                        $request->session()->flash('message.content', 'RSVP action failed. Please drop Dan or Will a message');
                        // log this action
                        activity('rsvp')->log('RSVP action failed');
                    }
                    // redirect back to the RSVP page
                    return redirect('/rsvp');
                }
                // if $action = details
                if ($action == "details") {
                    // export details and render the view
                    $person_details = DB::table('people')->where('id', $id)->first();
                    return view('rsvp/details')->with(compact('user', 'person_details'));
                }
                // if $action = add
                if ($action == "add") {
                    // export details and render the view
                    $person_details = DB::table('people')->where('id', $id)->first();
                    return view('rsvp/plusone')->with(compact('user', 'person_details'));
                }
            } else {
                abort(403);
            }
        }
    }

    public function changeDetails(Request $request)
    {

        // Get posted data
        $data = $request->all();
        $user = Auth::user();
        // Update Details
        if (\App\Person::find($data['id'])->update(['email' => $data['email'], 'vegetarian' => $data['vegetarian'],'dietary_requirements' => $data['dietary_requirements']])) {
            $person = \App\Person::find($data['id']);
            $request->session()->flash('message.level', 'success');
            $request->session()->flash('message.content', "Details updated!");
            // log this action
            activity('rsvp')->performedOn($person)->log('Details for person '.$data['id'].' updated');
            // send an email to confirm
            if ($person->email) {
                $person->notify(new PersonEdited($person));
            }
            else {
                $user->notify(new GenericEdited($user));
            }
        } else {
            $request->session()->flash('message.level', 'danger');
            $request->session()->flash('message.content', 'Updating details failed. Please drop Dan or Will a message');
            // log this action
            activity('rsvp')->log('RSVP action failed');
        }
        // redirect back to the RSVP page
        return redirect('/rsvp');
    }

    public function addDetails(Request $request)
    {

        // Get posted data
        $data = $request->all();
        $user = Auth::user();
        // Update Details
        if (\App\Person::find($data['id'])->update(['first_name' => $data['first_name'], 'last_name' => $data['last_name'], 'email' => $data['email'], 'vegetarian' => $data['vegetarian'], 'dietary_requirements' => $data['dietary_requirements']])) {
            $person = \App\Person::find($data['id']);
            $request->session()->flash('message.level', 'success');
            $request->session()->flash('message.content', "Details added!");
            // log this action
            activity('rsvp')->performedOn($person)->log('Details for person '.$data['id'].' added');
        } else {
            $request->session()->flash('message.level', 'danger');
            $request->session()->flash('message.content', 'Updating details failed. Please drop Dan or Will a message');
            // log this action
            activity('rsvp')->log('RSVP action failed');
        }
        // redirect back to the RSVP page
        return redirect('/rsvp');
    }

    public function invitationSVG()
    {

        $user = Auth::user();
        $invitation_details = DB::table('invitations')->where('id', $user->invitation_id)->first();

        return view('rsvp/svg')->with(compact('user', 'invitation_details'));
    }

    public function musicIndex()
    {
        $user = Auth::user();
        $submitted_songs = DB::table('music')->where('user_id', $user->id)->get()->toArray();

        return view('rsvp/music')->with(compact('user', 'submitted_songs'));
    }

    public function submitSong(Request $request)
    {
        // Get posted data
        $requestData = $request->all();
        $user = Auth::user();

        // Custom messages
        $messages = [
            'same'    => 'The :attribute and :other must match.',
            'size'    => 'The :attribute must be exactly :size.',
            'between' => 'The :attribute value :input is not between :min and :max.',
            'in'      => 'The :attribute must be one of the following types: :values',
        ];

        // Validate with redirect
        Validator::make($request->all(), [
            'artist' => 'required',
            'song' => 'required',
        ], $messages)->validate();

        // Write song
        $song = new Music;

        $song->user_id = $user->id;
        $song->artist = $requestData['artist'];
        $song->song = $requestData['song'];
        $song->save();

        return redirect('music');
    }

    public function deleteSong(Request $request)
    {
        $requestData = $request->all();
        DB::table('music')->where('id', '=', $requestData['id'])->delete();
        return redirect('music');
    }

    public function __construct()
    {
        // Prevent RSVPing while logged in!
        $this->middleware('guest')->except('manage', 'invitationSVG', 'updateRSVP', 'changeDetails', 'addDetails', 'musicIndex', 'submitSong', 'deleteSong');
        // Prevent accessing protected routes unless logged in!
        $this->middleware('auth')->except('newRSVP', 'createNewRSVP');
    }
}
