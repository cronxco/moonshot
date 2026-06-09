@php
  // How many people should there be?
    $split_number = $group_details['split_number'];

  // How many people are there?
    $people = 0;
    foreach ($group_details['messages'] as $peoplearray) {
      $people ++;
    }

    $remaining_people = $split_number - $people;

  @endphp

@extends('layouts.app')

@section('content')

<section class="section">
	<div class="container">
		<h1 class="title is-spaced mt-4">Gifts</h1>
    <p>&nbsp;</p>
    <div class="row mb-3">
      <div class="col-md-7 mb-3">
        <h3 class="mb-4">🎁 Group Details</h3>
        <div class="card border-primary mb-4">
            <div class="card-body">
              <div class="content mb-4">
                <h5 class="card-title">Group gift of £{{$group_details['amount']}}</h5>
              </div>
              <div class="content">
              <p class="card-text">
                  Any remaining people can join this group gift by going to https://danandwill.com/gifts and entering the group code <kbd>{{$group_details['code']}}</kbd>.
              </p>
              </div>
            </div>
          </div>
        <div class="card border-primary mb-4">
          <iframe class="card-img-top"
            width="600"
            max-height="300"
            frameborder="0" style="border:0"
            src="https://www.google.com/maps/embed/v1/place?key=AIzaSyC7KjGKAUtL3BYL-3Z9XAfT2ndxBebGOFM&q=@php echo $group_details['gift']['map_location']; @endphp" allowfullscreen>
          </iframe>
          <!-- <img class="card-img-top" src="https://danandwill.com/storage/@php echo $group_details['gift']['image']; @endphp" alt="Card image cap"> -->
          <div class="card-body">
            <div class="content mb-4">
              <h5 class="card-title">@php echo $group_details['gift']['name']; @endphp</h5>
              @php echo $group_details['gift']['description']; @endphp
            </div>
            <div class="content">
              @php
              if (isset($group_details['gift']['date'])){ $eventDate = new DateTime($group_details['gift']['date']); @endphp
                <span class="badge badge-dark float-right">@php echo $eventDate->format('d/m/Y'); @endphp</span><br />
              @php }
              if (isset($group_details['gift']['location'])){ @endphp
                <span class="badge @php switch ($group_details['gift']['location_category']) { case 0: echo "badge-dark"; break; case 1: echo "badge-primary"; break; case 2: echo "badge-secondary"; break; case 3: echo "badge-danger"; break; case 4: echo "badge-warning"; break; case 5: echo "badge-success"; break; case 6: echo "badge-info"; break;} @endphp float-right">@php echo $group_details['gift']['location']; @endphp</span><br />
              @php }
              @endphp
              </div>
          </div>
          <!-- <iframe class="card-img-top"
            width="600"
            max-height="300"
            frameborder="0" style="border:0"
            src="https://www.google.com/maps/embed/v1/place?key=AIzaSyC7KjGKAUtL3BYL-3Z9XAfT2ndxBebGOFM&q=@php echo $group_details['gift']['map_location']; @endphp" allowfullscreen>
          </iframe> -->
        </div>
      </div>

      <div class="col-md-5 mb-3">
        <h3 class="mb-4">Group Members</h3>
        @php
          $giftnumber = 0;
          foreach ($group_details['messages'] as $message) {
          $paid = 0;
          $giftnumber ++;
          foreach ($message['payments'] as $payment) {
            $paid = $paid + $payment['amount'];
          }
        @endphp
        <div class="card mb-3 @php if ($paid >= $message['amount']) { echo 'border-success'; }  @endphp">
            <div class="card-body">
              <h5 class="card-title">Gift &#8470; {{$giftnumber}}</h5>
              <h6 class="card-subtitle mb-2 text-muted">Gift from {{ $message['from'] }}</h6>
              <p class="card-text">
                  @php if ($paid >= $message['amount']) { echo 'Fully paid'; } else { @endphp Paid £{{ $paid }} @php } @endphp
              </p>
            </div>
          </div>
          @php } @endphp
          @php for ($i = 0; $i < $remaining_people; $i++)  { $giftnumber ++; @endphp
          <div class="card mb-3 border-secondary @endphp">
            <div class="card-body">
              <h5 class="card-title">Gift &#8470; {{$giftnumber}}</h5>
              <h6 class="card-subtitle mb-2 text-muted">Unclaimed Gift</h6>
            </div>
          </div>
        @php } @endphp
      </div>
		</div>
	</div>
</section>
@endsection
