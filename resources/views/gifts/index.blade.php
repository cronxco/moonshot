@extends('layouts.app')

@section('content')

<section class="section">
	<div class="container">
		<h1 class="title is-spaced mt-4">Gifts</h1>
    <p>&nbsp;</p>
    <div class="row">
      <div class="col-md-8">
        <h3 class="mb-3">What is this?</h3>
        <p>What a better way to start married life then with a trip of a lifetime &mdash; to the other side of the world! We've had Australia and New Zealand on our list for some time, and we're eagerly planning our honeymoon.</p>
        <p>If you'd like to give us a wedding gift, we'd love a contribution towards this next adventure. Below you'll find a list of ideas we've had &mdash; if you'd like, you can pledge money towards any of them in full or in part, as a big group or as just you.</p>
        <p>We're all set up for either card payments or bank transfers &mdash; if you pay by bank transfer, you'll be given a unique code to put as the payment reference so we can do some magic ✨ to match things up. Also, if you use bank transfer, we'll make a donation on your behalf to two charities we've chosen, <a href="https://www.railwaychildren.org.uk/">Railway Children</a> and <a href="https://www.thecalmzone.net/">CALM</a>.</p>
        <p>&nbsp;</p>
      </div>
      <div class="col-md-4">
        @php if (!empty($user_messages)) { @endphp
        <h3 class="mb-3">Manage gift</h3>
          @php foreach ($user_messages as $message) {
            $paid = 0;
            foreach ($message['payments'] as $payment) {
              $paid = $paid + $payment['amount'];
            }
          @endphp
            <div class="card mb-3 @php if ($paid >= $message['amount']) { echo 'border-success'; }  @endphp">
              <div class="card-body">
                <h5 class="card-title" data-toggle="tooltip" data-placement="left" data-html="true" title="{{ $message['pledge']['gift']['description'] }}">{{ $message['pledge']['gift']['name'] }}</h5>
                <h6 class="card-subtitle mb-2 text-muted">@php if ($message['pledge']['split_number'] == 1) { @endphp Individual Gift of £{{ $message['amount'] }} @php } else { @endphp Group Gift of £{{ $message['pledge']['amount'] }} (£{{ $message['amount'] }} each) @php } @endphp @php if ($paid >= $message['amount']) { echo '&ndash; fully paid'; } else { @endphp &ndash; paid £{{ $paid }} @php } @endphp</h6>
                <p class="card-text">
                <blockquote class="blockquote">
                  <p class="mb-0">{{ $message['message'] }}</p>
                  <footer class="blockquote-footer">{{ $message['from'] }}</footer>
                </blockquote>
                </p>
                <ul class="nav float-right">
                  @php if ($message['amount'] > $paid) { @endphp
                  <li class="nav-item">
                    <a class="nav-link disabled" href="gift/payment/{{$message['code']}}">Payment Info</a>
                  </li>
                  @php }
                  if ($message['pledge']['split_number'] >= 2) { @endphp
                  <li class="nav-item">
                    <a class="nav-link" href="gift/group/{{$message['code']}}">View Group</a>
                  </li>
                  @php } @endphp
                  <li class="nav-item">
                    <a class="nav-link" href="gift/manage/{{$message['code']}}">Edit</a>
                  </li>
                </ul>
              </div>
            </div>
          @php } @endphp
        <h3 class="mb-3 mt-2">Join a group</h3>
        <form id="group" name="group" action="{{ url('/gift/join') }}" method="post">
          {{ csrf_field() }}
          <div class="input-group mb-3">
            <input type="text" class="form-control" placeholder="Group code" name="groupCode" id="groupCode">
            <div class="input-group-append">
              <button class="btn btn-outline-info" type="submit">Join</button>
            </div>
          </div>
        </form>
        @php } else { @endphp
        <h3 class="mb-3">Join a group</h3>
        <form id="group" name="group" action="{{ url('/gift/join') }}" method="post">
          {{ csrf_field() }}
          <div class="input-group mb-3">
            <input type="text" class="form-control" placeholder="Group code" id="groupCode" name="groupCode">
            <div class="input-group-append">
              <button class="btn btn-outline-info" type="submit">Join</button>
            </div>
          </div>
        </form>
        @php } @endphp
      </div>
    </div>
    <div class="row mb-3">
        @php

        $giftcount = 0;

        foreach ($gift_details as $gift) {

          // Sum pledges
          $pledgetotal = 0;
          foreach ($gift['pledges'] as $pledge) {
            $pledgetotal = $pledgetotal + $pledge['amount'];
          }
          // calculate percentage & remaining
          $percentpledged = ($pledgetotal/$gift['price'])*100;
          $pledgeremaining = $gift['price']-$pledgetotal;

          // Check if we should be showing the card!
          if ($pledgeremaining >= 1) {

          // Divisible by 3?


          // Add one to the count
          $giftcount ++;

        @endphp
          <div class="col-md-4 mb-3">
          <div class="card h-100">
						<iframe class="card-img-top"
						  width="600"
						  max-height="300"
						  frameborder="0" style="border:0"
						  src="https://www.google.com/maps/embed/v1/place?key=AIzaSyC7KjGKAUtL3BYL-3Z9XAfT2ndxBebGOFM&q=@php echo $gift['map_location']; @endphp" allowfullscreen>
						</iframe>
						<!-- <img class="card-img-top" src="https://danandwill.com/storage/@php echo $gift['image']; @endphp" alt="Card image cap"> -->
            <div class="card-header">
              <div class="progress">
                <div class="progress-bar" style="width: @php echo $percentpledged; @endphp%" role="progressbar" aria-valuenow="@php echo $pledgetotal; @endphp" aria-valuemin="0" aria-valuemax="@php echo $gift['price']; @endphp"></div>
              </div>
            </div>
            <div class="card-body">
              <div class="content mb-4">
                <h5 class="card-title">@php echo $gift['name']; @endphp</h5>
                @php if (isset($gift['location'])){ @endphp
                  <span class="badge @php switch ($gift['location_category']) { case 0: echo "badge-dark"; break; case 1: echo "badge-primary"; break; case 2: echo "badge-secondary"; break; case 3: echo "badge-danger"; break; case 4: echo "badge-warning"; break; case 5: echo "badge-success"; break; case 6: echo "badge-info"; break;} @endphp float-left">@php echo $gift['location']; @endphp</span><br />
                @php }
                if (isset($gift['date'])){ $eventDate = new DateTime($gift['date']); @endphp
                  <span class="badge badge-dark float-left">@php echo $eventDate->format('d/m/Y'); @endphp</span><br />
                @php }
                @endphp
                <p class="mt-4">@php echo $gift['description']; @endphp</p>
              </div>
            </div>
						<!-- <iframe class="card-img-top"
							width="600"
							max-height="300"
							frameborder="0" style="border:0"
							src="https://www.google.com/maps/embed/v1/place?key=AIzaSyC7KjGKAUtL3BYL-3Z9XAfT2ndxBebGOFM&q=@php echo $gift['map_location']; @endphp" allowfullscreen>
						</iframe> -->
            <div class="card-footer">
                @php if ($gift['price'] <= '400') { @endphp
								@php if ($percentpledged == 0) { @endphp
								<button type="button" class="btn btn-outline-info float-left" disabled><b>£@php echo $gift['price']; @endphp</button>
								@php } else { @endphp
                <button type="button" class="btn btn-outline-secondary float-left" disabled><span data-toggle="tooltip" data-placement="top" title="£@php echo $pledgetotal;@endphp funded (@php echo round($percentpledged);@endphp%)"><b>£@php echo $pledgeremaining;}@endphp</span></b></button>
                @php } @endphp
              <div class="btn-group float-right" role="group">
                <button id="btnGroupDrop1" type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Pick me ☝️
                </button>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="btnGroupDrop1">
                  @php if ($pledgeremaining <= '75') { @endphp
                  <a class="dropdown-item" href="/gift/@php echo $gift['id'];@endphp/new/all">Gift full £@php echo $pledgeremaining;@endphp</a>
                  @php } @endphp
                  <a class="dropdown-item" href="/gift/@php echo $gift['id'];@endphp/new/custom">Gift custom amount</a>
                  @php if ($gift['price'] <= '400') { @endphp
                  <a class="dropdown-item" href="/gift/@php echo $gift['id'];@endphp/new/group">Set up a group gift</a>
                  @php } @endphp
                </div>
              </div>
            </div>
          </div>
        </div>
        @php
        }
        }
        @endphp
		</div>
	</div>
</section>
@endsection
