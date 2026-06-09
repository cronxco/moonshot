<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\ActivityLog;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Voyager;
use App\User;
use App\Invitation;
use App\Person;
use Auth;
use Storage;
use Illuminate\Support\Facades\DB;

class ManagementController extends Controller
{
    //
    public function index()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized action.');
        }
        // Generate stats here!
        $users = DB::table('users')->count();
        $attending = DB::table('people')->where("rsvp", "=", "1")->count();
        $declined = DB::table('people')->where("rsvp", "=", "2")->count();
        $gifts = DB::table('messages')->count();

        return view('manage/index');
    }

    public function invitationsIndex()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized action.');
        }
        $invitations = \App\Invitation::with(['people', 'users', 'messages'])->get()->keyBy('id');
        return view('manage/invitations')->with(compact('invitations'));
    }

    public function newInvitation()
    {

        return view('manage/newinvitation');
    }

    public function doNewInvitation(Request $request)
    {

        $user = Auth::user();

        // Get the request data
        $requestData = $request->all();

        // Write pledge
        $invitation = new Invitation;

        $invitation->short_description = $requestData['shortDescription'];
        $invitation->code = $requestData['code'];
        $invitation->address_first = $requestData['addressOne'];
        $invitation->address_second = $requestData['addressTwo'];
        $invitation->address_town = $requestData['addressTown'];
        $invitation->address_postcode = $requestData['addressPostcode'];
        $invitation->address_country = $requestData['addressCountry'];
        $invitation->evening = $requestData['invitationType'];
        $invitation->save();

        $invitation_id = $invitation->id;

        // Add first person

        $personOne = new Person;

        $personOne->invitation_id = $invitation_id;
        $personOne->first_name = $requestData['firstNameOne'];
        $personOne->last_name = $requestData['secondNameOne'];
        $personOne->email = $requestData['emailOne'];
        $personOne->child = $requestData['personTypeOne'];
        $personOne->save();

        // If second person

        if (!empty($requestData['firstNameTwo'])) {
            $personTwo = new Person;

            $personTwo->invitation_id = $invitation_id;
            $personTwo->first_name = $requestData['firstNameTwo'];
            $personTwo->last_name = $requestData['secondNameTwo'];
            $personTwo->email = $requestData['emailTwo'];
            $personTwo->child = $requestData['personTypeTwo'];
            $personTwo->save();
        }

        if (!empty($requestData['firstNameThree'])) {
            $personThree = new Person;

            $personThree->invitation_id = $invitation_id;
            $personThree->first_name = $requestData['firstNameThree'];
            $personThree->last_name = $requestData['secondNameThree'];
            $personThree->email = $requestData['emailThree'];
            $personThree->child = $requestData['personTypeThree'];
            $personThree->save();
        }

        if (!empty($requestData['firstNameFour'])) {
            $personFour = new Person;

            $personFour->invitation_id = $invitation_id;
            $personFour->first_name = $requestData['firstNameFour'];
            $personFour->last_name = $requestData['secondNameFour'];
            $personFour->email = $requestData['emailFour'];
            $personFour->child = $requestData['personTypeFour'];
            $personFour->save();
        }

        if (!empty($requestData['firstNameFive'])) {
            $personFive = new Person;

            $personFive->invitation_id = $invitation_id;
            $personFive->first_name = $requestData['firstNameFive'];
            $personFive->last_name = $requestData['secondNameFive'];
            $personFive->email = $requestData['emailFive'];
            $personFive->child = $requestData['personTypeFive'];
            $personFive->save();
        }

        if (!empty($requestData['firstNameSix'])) {
            $personSix = new Person;

            $personSix->invitation_id = $invitation_id;
            $personSix->first_name = $requestData['firstNameSix'];
            $personSix->last_name = $requestData['secondNameSix'];
            $personSix->email = $requestData['emailSix'];
            $personSix->child = $requestData['personTypeSix'];
            $personSix->save();
        }

        return redirect('manage/invitations#'.$invitation_id);
    }

    public function editInvitation($id)
    {
        $invitation_id = $id;
        $invitation = \App\Invitation::where('id', '=', $id)->get()->first();

        return view('manage/editinvitation')->with(compact('invitation'));
    }

    public function doEditInvitation($id, Request $request)
    {

        $requestData = $request->all();

        $invitation = \App\Invitation::find($id);

        $invitation->update(['short_description' => $requestData['shortDescription'], 'code' => $requestData['code'],'address_first' => $requestData['addressOne'], 'address_second' => $requestData['addressTwo'], 'address_town' => $requestData['addressTown'], 'address_postcode' => $requestData['addressPostcode'], 'address_country' => $requestData['addressCountry'], 'evening' => $requestData['invitationType']]);

        return redirect('manage/invitations#'.$id);
    }

    public function newPeople($id)
    {

        $invitation_id = $id;
        $invitation = \App\Invitation::where('id', '=', $id)->get()->first();

        return view('manage/newpeople')->with(compact('invitation_id', 'invitation'));
    }

    public function doNewPeople($id, Request $request)
    {

        $user = Auth::user();

        // Get the request data
        $requestData = $request->all();

        $invitation_id = $id;

        // Add first person

        $personOne = new Person;

        $personOne->invitation_id = $invitation_id;
        $personOne->first_name = $requestData['firstNameOne'];
        $personOne->last_name = $requestData['secondNameOne'];
        $personOne->email = $requestData['emailOne'];
        $personOne->child = $requestData['personTypeOne'];
        $personOne->save();

        // If second person

        if (!empty($requestData['firstNameTwo'])) {
            $personTwo = new Person;

            $personTwo->invitation_id = $invitation_id;
            $personTwo->first_name = $requestData['firstNameTwo'];
            $personTwo->last_name = $requestData['secondNameTwo'];
            $personTwo->email = $requestData['emailTwo'];
            $personTwo->child = $requestData['personTypeTwo'];
            $personTwo->save();
        }

        if (!empty($requestData['firstNameThree'])) {
            $personThree = new Person;

            $personThree->invitation_id = $invitation_id;
            $personThree->first_name = $requestData['firstNameThree'];
            $personThree->last_name = $requestData['secondNameThree'];
            $personThree->email = $requestData['emailThree'];
            $personThree->child = $requestData['personTypeThree'];
            $personThree->save();
        }

        if (!empty($requestData['firstNameFour'])) {
            $personFour = new Person;

            $personFour->invitation_id = $invitation_id;
            $personFour->first_name = $requestData['firstNameFour'];
            $personFour->last_name = $requestData['secondNameFour'];
            $personFour->email = $requestData['emailFour'];
            $personFour->child = $requestData['personTypeFour'];
            $personFour->save();
        }

        if (!empty($requestData['firstNameFive'])) {
            $personFive = new Person;

            $personFive->invitation_id = $invitation_id;
            $personFive->first_name = $requestData['firstNameFive'];
            $personFive->last_name = $requestData['secondNameFive'];
            $personFive->email = $requestData['emailFive'];
            $personFive->child = $requestData['personTypeFive'];
            $personFive->save();
        }

        if (!empty($requestData['firstNameSix'])) {
            $personSix = new Person;

            $personSix->invitation_id = $invitation_id;
            $personSix->first_name = $requestData['firstNameSix'];
            $personSix->last_name = $requestData['secondNameSix'];
            $personSix->email = $requestData['emailSix'];
            $personSix->child = $requestData['personTypeSix'];
            $personSix->save();
        }

        return redirect('manage/invitations#'.$invitation_id);
    }

    public function newPlusOne($id)
    {
        $plusone = new Person;
        $plusone->invitation_id = $id;
        $plusone->plus_one = 1;
        $plusone->save();

        return redirect('manage/invitations#'.$id);
    }

    public function editPerson($id)
    {
        $person_id = $id;
        $person = \App\Person::where('id', '=', $id)->get()->first();

        return view('manage/editperson')->with(compact('person'));
    }

    public function doEditPerson($id, Request $request)
    {
        $requestData = $request->all();

        $person = \App\Person::find($id);

        $person->update(['first_name' => $requestData['firstName'], 'last_name' => $requestData['secondName'], 'email' => $requestData['email'], 'child' => $requestData['personType'], 'rsvp' => $requestData['rsvp'], 'vegetarian' => $requestData['vegetarian'], 'dietary_requirements' => $requestData['dietaryRequirements']]);

        return redirect('manage/invitations');
    }

    public function deletePerson($id)
    {

        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized action.');
        }

        DB::table('people')->where('id', '=', $id)->delete();

        return redirect('manage/invitations');
    }

    public function deleteInvitation($id)
    {

        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized action.');
        }

        DB::table('invitations')->where('id', '=', $id)->delete();
        DB::table('people')->where('invitation_id', '=', $id)->delete();

        return redirect('manage/invitations');
    }

    public function bulkCodes($number)
    {
        function generateRandomString($length = 6)
        {
            $characters = '23456789ABCDEFGHJKLMNPQRTUVWXYZ';
            $letters = 'ABCDEFGHJKLMNPQRTUVWXYZ';
            $numbers = '23456789';
            $charactersLength = strlen($characters);
            $lettersLength = strlen($letters);
            $numbersLength = strlen($numbers);
            $randomString = '';
            $numLettersOne = 2;
            $numNumbersOne = 3;
            $numLettersTwo = 1;
            for ($i = 0; $i < $numLettersOne; $i++) {
                $randomString .= $letters[rand(0, $lettersLength - 1)];
            }
            for ($i = 0; $i < $numNumbersOne; $i++) {
                $randomString .= $numbers[rand(0, $numbersLength - 1)];
            }
            for ($i = 0; $i < $numLettersTwo; $i++) {
                $randomString .= $letters[rand(0, $lettersLength - 1)];
            }
            return $randomString;
        }

        for ($j = 0; $j < $number; $j++) {
            echo generateRandomString(6);
            echo "<br />";
        }
        echo "<br />";
    }
}
