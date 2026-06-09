@extends('layouts.app')

@section('footerscripts')
<script>
  function calcSplit()
  {

      TOTAL = document.gift.totalAmount.value
      PEOPLE = document.gift.numberPeople.value
      RESULT = Math.ceil(TOTAL/PEOPLE)

      //display the result
      document.getElementById("personAmount").value = RESULT;
  };
</script>
@endsection

@section('content')

@php
  // Sum pledges
  $pledgetotal = 0;
  foreach ($gift_details['pledges'] as $pledge) {
    $pledgetotal = $pledgetotal + $pledge['amount'];
  }
  // calculate percentage & remaining
  $percentpledged = ($pledgetotal/$gift_details['price'])*100;
  $pledgeremaining = $gift_details['price']-$pledgetotal;
@endphp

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
        <h3 class="mb-4">Group details</h3>
        <form id="gift" name="gift" action="{{ url('/gift/new') }}" method="post">
            {{ csrf_field() }}
            <input type="hidden" name="giftType" id="giftType" value="group"/>
            <input type="hidden" name="giftID" id="giftID" value="@php echo $gift_details['id']; @endphp"/>
            <input type="hidden" name="originalTotal" id="originalTotal" value="@php echo $pledgeremaining; @endphp"/>
            <div class="form-row">
              <div class="col-md-4">
                <div class="form-group">
                  <label for="totalAmount">Total gift amount</label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <div class="input-group-text">£</div>
                    </div>
                    <input type="number" class="form-control form-control-lg" id="totalAmount" name="totalAmount" value="@php echo $pledgeremaining; @endphp" max="@php echo $pledgeremaining; @endphp" onchange="calcSplit();">
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label for="numberPeople">Number of people/couples</label>
                  <div class="input-group">
                    <input type="number" class="form-control form-control-lg" id="numberPeople" name="numberPeople" value="2" min="2" max="10" onchange="calcSplit();">
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label for="personAmount">Amount per person/couple</label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <div class="input-group-text">£</div>
                    </div>
                    <input type="number" class="form-control form-control-lg" id="personAmount" name="personAmount" value="@php echo $pledgeremaining/2; @endphp" aria-describedby="amountHelp" readonly>
                  </div>
                  <small id="amountHelp" class="form-text text-muted">Rounded up to the nearest pound.</small>
                </div>
              </div>
            </div>

          <h3 class="mb-4">Your Gift</h3>
          <div class="form-group">
            <label for="fromName">From</label>
            <input type="text" class="form-control form-control-lg" id="fromName" name="fromName" value="@php if (!empty($invitation_details->long_description)) {
              echo $invitation_details->long_description;
            } else {
                echo $invitation_details->short_description;
            }
            @endphp" aria-describedby="fromHelp" required>
            <small id="fromHelp" class="form-text text-muted">This only applies to <i>your</i> gift, not for the whole group.<br />Other members of the group will get the opportunity to add their own names &amp; messages.</small>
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
            src="https://www.google.com/maps/embed/v1/place?key=AIzaSyC7KjGKAUtL3BYL-3Z9XAfT2ndxBebGOFM&q=@php echo $gift_details['map_location']; @endphp" allowfullscreen>
          </iframe>
          <!-- <img class="card-img-top" src="https://danandwill.com/storage/@php echo $gift_details['image']; @endphp" alt="Card image cap"> -->
          <div class="card-header">
            <div class="progress">
              <div class="progress-bar" style="width: @php echo $percentpledged; @endphp%" role="progressbar" aria-valuenow="@php echo $pledgetotal; @endphp" aria-valuemin="0" aria-valuemax="@php echo $gift_details['price']; @endphp"></div>
            </div>
          </div>
          <div class="card-body">
              <div class="content mb-4">
                <h5 class="card-title">@php echo $gift_details['name']; @endphp</h5>
                @php if (isset($gift_details['location'])){ @endphp
                  <span class="badge @php switch ($gift_details['location_category']) { case 0: echo "badge-dark"; break; case 1: echo "badge-primary"; break; case 2: echo "badge-secondary"; break; case 3: echo "badge-danger"; break; case 4: echo "badge-warning"; break; case 5: echo "badge-success"; break; case 6: echo "badge-info"; break;} @endphp float-left">@php echo $gift_details['location']; @endphp</span><br />
                @php }
                if (isset($gift_details['date'])){ $eventDate = new DateTime($gift_details['date']); @endphp
                  <span class="badge badge-dark float-left">@php echo $eventDate->format('d/m/Y'); @endphp</span><br />
                @php }
                @endphp
                <p class="mt-4">@php echo $gift_details['description']; @endphp</p>
              </div>
            </div>
          <!-- <iframe class="card-img-top"
            width="600"
            max-height="300"
            frameborder="0" style="border:0"
            src="https://www.google.com/maps/embed/v1/place?key=AIzaSyC7KjGKAUtL3BYL-3Z9XAfT2ndxBebGOFM&q=@php echo $gift_details['map_location']; @endphp" allowfullscreen>
          </iframe> -->
          <div class="card-footer">
              @php if ($gift_details['price'] <= '400') { @endphp
              @php if ($percentpledged == 0) { @endphp
              <button type="button" class="btn btn-outline-info float-left" disabled><b>£@php echo $gift_details['price']; @endphp</button>
              @php } else { @endphp
              <button type="button" class="btn btn-outline-secondary float-left" disabled><span data-toggle="tooltip" data-placement="top" title="£@php echo $pledgetotal;@endphp funded (@php echo round($percentpledged);@endphp%)"><b>£@php echo $pledgeremaining;}@endphp</span></b></button>
                @php } @endphp
          </div>
        </div>
      </div>
		</div>
	</div>
</section>
@endsection
