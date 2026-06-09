@extends('layouts.app')

@section('content')

<section class="section">
	<div class="container">
		<h1 class="title is-spaced mt-4">Gifts</h1>
    <p>&nbsp;</p>
    <div class="row mb-3">
      <div class="col-md-8 mb-3">
        <h3 class="mb-4">Edit your message</h3>
        <p>You can edit your message any time before the wedding. At some point between the wedding and the honeymoon, we'll be exporting the messages so that we can take them with us!</p>
        <p>If you encounter any issues, give one of us a shout!</p>
        <form id="gift" name="gift" action="{{ url('/gift/manage') }}" method="post">
          {{ csrf_field() }}
          <input type="hidden" id="id" name="id" value="{{ $message_details->id }}">
          <div class="form-group">
            <label for="from">From</label>
            <input type="text" class="form-control form-control-lg" id="from" name="from" value="{{ $message_details->from }}" required>
          </div>
          <div class="form-group">
            <label for="message">Message</label>
            <textarea class="form-control form-control-lg" id="message" name="message" aria-describedby="messsageHelp" required>{{ $message_details->message }}</textarea>
          </div>

          <button type="submit" class="btn btn-success btn-large float-right">Submit</button>
        </form>
      </div>
      <div class="col-md-4 mb-3">
        @php
          $paid = 0;
          foreach ($message_details['payments'] as $payment) {
            $paid = $paid + $payment['amount'];
          }
        @endphp
        <div class="card mb-3 @php if ($paid >= $message_details['amount']) { echo 'border-success'; }  @endphp">
          <div class="card-body">
            <h5 class="card-title" data-toggle="tooltip" data-placement="left" data-html="true" title="{{ $message_details['pledge']['gift']['description'] }}">{{ $message_details['pledge']['gift']['name'] }}</h5>
            <h6 class="card-subtitle mb-2 text-muted">@php if ($message_details['pledge']['split_number'] == 1) { @endphp Individual Gift of £{{ $message_details['amount'] }} @php } else { @endphp Group Gift of £{{ $message_details['pledge']['amount'] }} (£{{ $message_details['amount'] }} each) @php } @endphp @php if ($paid >= $message_details['amount']) { echo '&ndash; fully paid'; } else { @endphp &ndash; paid £{{ $paid }} @php } @endphp</h6>
          </div>
        </div>
      </div>
    </div>
	</div>
</section>
@endsection
