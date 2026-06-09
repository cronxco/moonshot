<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get(
    '/',
    function () {
        return view('welcome');
    }
);

Auth::routes();

Route::redirect('/home', '/');

Route::group(
    ['prefix' => 'admin'],
    function () {
        Voyager::routes();
    }
);

// RSVP management routes
Route::get('/rsvp', 'RSVPController@manage');
Route::get('/invitation.svg', 'RSVPController@invitationSVG');
Route::get('/rsvp/update/{id}/{action}', 'RSVPController@updateRSVP');
Route::post('/rsvp/update/details', 'RSVPController@changeDetails');
Route::post('/rsvp/update/add', 'RSVPController@addDetails');

// RSVP generation routes
Route::get('/rsvp/{code}', 'RSVPController@newRSVP');
Route::get('/RSVP/{code}', 'RSVPController@newRSVP');
Route::post('/rsvp/{code}', 'RSVPController@createNewRSVP');
Route::post('/RSVP/{code}', 'RSVPController@createNewRSVP');

// Status Page
Route::get('/status', 'StatusController@show');
Route::get('/status/generate', 'StatusController@generateInvitations');

// Gift management routes
Route::get('/gifts', 'GiftController@index');
Route::get('/gift/{id}/new/{type}', 'GiftController@newPledge');
Route::post('/gift/new', 'GiftController@newPledgeDo');
Route::post('/gift/join', 'GiftController@joinPledge');
Route::post('/gift/join/complete', 'GiftController@joinPledgeDo');
Route::get('/gift/manage/{id}', 'GiftController@editMessage');
Route::post('/gift/manage', 'GiftController@editMessageDo');
Route::get('/gift/payment/{id}', 'GiftController@paymentDetails');
Route::get('/gift/group/{id}', 'GiftController@groupDetails');

// Photo upload route
Route::post('/upload', 'UploadController@upload');

// Management
Route::get('/manage', 'ManagementController@index');
Route::get('/manage/invitations', 'ManagementController@invitationsIndex');
Route::get('/manage/new/invitation', 'ManagementController@newInvitation');
Route::post('/manage/new/invitation', 'ManagementController@doNewInvitation');
Route::get('manage/edit/invitation/{id}', 'ManagementController@editInvitation');
Route::post('manage/edit/invitation/{id}', 'ManagementController@doEditInvitation');
Route::get('/manage/new/people/{id}', 'ManagementController@newPeople');
Route::post('/manage/new/people/{id}', 'ManagementController@doNewPeople');
Route::get('manage/edit/person/{id}', 'ManagementController@editPerson');
Route::get('manage/new/plusone/{id}', 'ManagementController@newPlusOne');
Route::post('manage/edit/person/{id}', 'ManagementController@doEditPerson');
Route::get('/manage/delete/person/{id}', 'ManagementController@deletePerson');
Route::get('/manage/delete/invitation/{id}', 'ManagementController@deleteInvitation');
Route::get('/manage/codes/{number}', 'ManagementController@bulkCodes');

// Music requests
Route::get('/music', 'RSVPController@musicIndex');
Route::post('/music/new', 'RSVPController@submitSong');
Route::post('/music/delete', 'RSVPController@deleteSong');

// Monzo webhook
Route::post('webhook', 'GiftController@monzoTransaction');

// Stripe payments
Route::post('processpayment', 'GiftController@stripeTransaction');

// Else try to show a page!
Route::get('/{slug}', 'PageController@show');
