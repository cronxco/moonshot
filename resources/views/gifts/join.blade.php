@extends('layouts.app')

@section('content')

<section class="section">
	<div class="container">
		<h1 class="title is-spaced mt-4">Gifts</h1>
    <p>&nbsp;</p>
    @if ($errors->any())
      <div class="alert alert-danger">
          <ul>
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
    @endif
    <div class="row mb-3">
      <div class="col-md-8 mb-3">
        <h3 class="mb-4">Join a group gift</h3>
        <p>You're joining a group gift created by {{ $creator['name'] }} for £{{ $amount }} each. You can see more information about the honeymoon activity in the card below.</p>
        <p>Use the form below to add your own message &amp; the payment details will be shown on the next screen.</p>
      </div>
      <div class="col-md-4 mb-3">
        <div class="card mb-3">
          <div class="card-body">
            <h5 class="card-title">Group gift created by {{ $creator['name'] }}</h5>
            <h6 class="card-subtitle mb-2 text-muted">Gift of £{{ $pledge_details['amount'] }} (£{{ $amount }} each)</h6>
          </div>
        </div>
      </div>
    </div>
    <div class="row mb-3">
      <div class="col-md-8 mb-3">
        <h3 class="mb-4">Add a message</h3>
        <form id="gift" name="gift" action="{{ url('/gift/join/complete') }}" method="post">
          {{ csrf_field() }}
          <input type="hidden" name="giftType" id="giftType" value="solo"/>
          <input type="hidden" name="giftID" id="giftID" value="@php echo $pledge_details['gift']['id']; @endphp"/>
          <input type="hidden" name="pledgeID" id="pledgeID" value="@php echo $pledge_details['id']; @endphp"/>
          <input type="hidden" id="totalAmount" name="totalAmount" value="@php echo $pledge_details['amount']; @endphp">
          <input type="hidden" id="numberPeople" name="numberPeople" value="@php echo $pledge_details['split_number']; @endphp">
          <div class="form-group">
            <label for="fromName">From</label>
            <input type="text" class="form-control form-control-lg" id="fromName" name="fromName" value="@php if (!empty($invitation_details->long_description)) { echo $invitation_details->long_description;} else {echo $invitation_details->short_description;} @endphp" required>
          </div>
          <div class="form-group">
            <label for="giftMessage">Message</label>
            <textarea class="form-control form-control-lg" id="giftMessage" name="giftMessage" aria-describedby="messsageHelp" required></textarea>
            <small id="messsageHelp" class="form-text text-muted">If you'd like, feel free to leave a message with your gift, we'll take them with us for our honeymoon. You can come back and edit it later.</small>
          </div>

          <button type="submit" class="btn btn-success btn-large float-right">Submit</button>
        </form>
      </div>

      <div class="col-md-4 mb-3">
        <div class="card">
          <iframe class="card-img-top"
            width="600"
            max-height="300"
            frameborder="0" style="border:0"
            src="https://www.google.com/maps/embed/v1/place?key=AIzaSyC7KjGKAUtL3BYL-3Z9XAfT2ndxBebGOFM&q=@php echo $pledge_details['gift']['map_location']; @endphp" allowfullscreen>
          </iframe>
          <!-- <img class="card-img-top" src="https://danandwill.com/storage/@php echo $pledge_details['gift']['image']; @endphp" alt="Card image cap"> -->
          <div class="card-body">
            <div class="content mb-4">
              <h5 class="card-title">@php echo $pledge_details['gift']['name']; @endphp</h5>
              @php if (isset($pledge_details['gift']['location'])){ @endphp
                <span class="badge @php switch ($pledge_details['gift']['location_category']) { case 0: echo "badge-dark"; break; case 1: echo "badge-primary"; break; case 2: echo "badge-secondary"; break; case 3: echo "badge-danger"; break; case 4: echo "badge-warning"; break; case 5: echo "badge-success"; break; case 6: echo "badge-info"; break;} @endphp float-left">@php echo $pledge_details['gift']['location']; @endphp</span><br />
              @php }
              if (isset($pledge_details['gift']['date'])){ $eventDate = new DateTime($pledge_details['gift']['date']); @endphp
                <span class="badge badge-dark float-left">@php echo $eventDate->format('d/m/Y'); @endphp</span><br />
              @php }
              @endphp
              <p class="mt-4">@php echo $pledge_details['gift']['description']; @endphp</p>
            </div>
            </div>
          <!-- <iframe class="card-img-top"
            width="600"
            max-height="300"
            frameborder="0" style="border:0"
            src="https://www.google.com/maps/embed/v1/place?key=AIzaSyC7KjGKAUtL3BYL-3Z9XAfT2ndxBebGOFM&q=@php echo $pledge_details['gift']['map_location']; @endphp" allowfullscreen>
          </iframe> -->
        </div>
      </div>
		</div>
	</div>
</section>
@endsection
