@extends('layouts.app')

@section('content')

@if (Auth::check() && Auth::user()->hasRole('admin'))

@php
function truncate($text, $chars = 45) {
    if (strlen($text) <= $chars) {
        return $text;
    }
    $text = $text." ";
    $text = substr($text,0,$chars);
    $text = substr($text,0,strrpos($text,' '));
    $text = $text."...";
    return $text;
}

@endphp

<section class="section">
	<div class="container">
		<h1 class="title is-spaced mt-4">Status</h1>

    <h2 class="subtitle is-spaced mt-3 mb-4">Admin tasks</h2>

    <div class="row">
				<a href="https://danandwill.com/status/generate"><button class="btn btn-outline-primary float-right">Regenerate</button></a>
		</div>

    <h2 class="subtitle is-spaced mt-3 mb-4">Activity Log</h2>
    <div class="table-responsive">
    <table class="table table-striped" data-sorting="true">
      <thead>
        <tr>
          <th scope="col" data-type="number">#</th>
          <th scope="col">Category</th>
          <th scope="col">Description</th>
          <th scope="col">Subject</th>
          <th scope="col">Causer</th>
          <!-- <th scope="col">Properties</th> -->
          <th scope="col" data-type="date" data-format-string="YYYY-MM-DD HH:mm">Created</th>
        </tr>
      </thead>
      <tbody>
      @php foreach($activitylog as $log) {

        if (is_null($log->causer_id)) {
          $causerid = null;
          $causedby = "System";
        }
        else {
          $causerid = $log->causer_id;
          if (isset($users[$causerid])) {
            $causedby = $users[$causerid]->email;
          }
          else {
            $causedby = "Deleted User";
          }
        }

        // Subject

        if (is_null($log->subject_type)) {
          $subject = "Unknown";
        }
        elseif ($log->subject_type == "App\Person") {
          $subjectid = $log->subject_id;
          if (isset($people[$subjectid])) {
            $subject = $people[$subjectid]->first_name.' '.$people[$subjectid]->last_name;
          }
          else {
            $subject = "Deleted Person";
          }
        }
        elseif ($log->subject_type == "App\Invitation") {
          $subjectid = $log->subject_id;
          if (isset($invitations[$subjectid])) {
            $subject = $invitations[$subjectid]->short_description;
          }
          else {
            $subject = "Deleted Invitation";
          }
        }
        elseif ($log->subject_type == "App\User") {
          $subjectid = $log->subject_id;
          if (isset($users[$subjectid])) {
            $subject = $users[$subjectid]->email;
          }
          else {
            $subject = "Deleted User";
          }
        }
        elseif ($log->subject_type == "App\Payment") {
          $subjectid = $log->subject_id;
          if (isset($payments[$subjectid])) {
            $subject = "Payment of £".number_format($payments[$subjectid]->amount,2)." via ".$payments[$subjectid]->method;
          }
          else {
            $subject = "Deleted Payment";
          }
        }
        elseif ($log->subject_type == "App\Message") {
          $subjectid = $log->subject_id;
          if (isset($messages[$subjectid])) {
            $subject = "Message from ".$messages[$subjectid]->from;
          }
          else {
            $subject = "Deleted Message";
          }
        }
        elseif ($log->subject_type == "App\Pledge") {
          $subjectid = $log->subject_id;
          if (isset($pledges[$subjectid])) {
            $subject = "Gift of £".$pledges[$subjectid]->amount;
          }
          else {
            $subject = "Deleted Gift";
          }
        }
        else {
          $subject = "Class not set yet";
        }

        @endphp

        <tr>
          <th scope="row">@php echo $log->id; @endphp</th>
          <td>@php echo $log->log_name; @endphp</td>
          <td>@php echo $log->description; @endphp</td>
          <td data-toggle="tooltip" data-placement="top" title="@php echo $subject; @endphp">@php if ($log->subject_id) {echo $log->subject_type.'&#x5c;'.$log->subject_id;} @endphp</td>
          <td data-toggle="tooltip" data-placement="top" title="@php echo $causedby; @endphp">@php if ($log->causer_id) {echo $log->causer_type.'&#x5c;'.$log->causer_id;} @endphp</td>
          <!-- <td>@php echo truncate($log->properties); @endphp</td> -->
          <td>@php echo $log->created_at; @endphp</td>
        </tr>
      @php } @endphp
      </tbody>
    </table>
  </div>
</div>
</section>

@else

<script type="text/javascript">
  window.location = "/login";//here double curly bracket
</script>

@endif
@endsection
