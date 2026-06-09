@extends('layouts.app')

@section('content')

<section class="section">
	<div class="container">
		<h1 class="title is-spaced mt-4">Gifts</h1>
    <p>&nbsp;</p>
    <div class="row mb-3">
      <div class="col-md-7 mb-3">
        <h3 class="mb-4">🎉 Thank You!</h3>
        <p>Thank you very much for your gift, we're excited that you'll be part of our honeymoon.</p>
        <p>We'll be posting photos from our wedding preparation, the wedding itself and the honeymoon on Instagram <a href="https://instagram.com/DanandWill19">@DanandWill19</a>, if you haven't already - give us a follow!</p>
        <h4 class="mb-4 mt-4">How to pay</h4>
        <p>There are two ways that you can pay for your gift – either by bank transfer or by card payment.</p>
        <p>Card payments cost us a little bit of money, but we wanted to give you the choice. If you use bank transfer, we'll donate the money we would have paid on card processing fees to two charities we selected.</p>
        <h4 class="mb-4 mt-4">Our chosen charities</h4>
        <p><a href="https://www.railwaychildren.org.uk"><b>Railway Children</b></a> is an international children's charity working with street children in India, East Africa and the UK.</p>
        <p><a href="https://thecalmzone.net"><b>The Campaign Against Living Miserably (CALM)</b></a> is a UK charity leading a movement against male suicide, the single biggest killer of men under 45 in the UK.</p>
      </div>

      <div class="col-md-5 mb-3">
        @php
        if ($returnData['numberPeople'] >= "2") {
        @endphp
        <div class="card border-success mb-4">
            <div class="card-body">
              <div class="content mb-4">
                <h5 class="card-title">Share the group code
              </div>
              <div class="content">
              <p>
                Other people can join this group gift by going to https://danandwill.com/gifts and entering the group code <kbd>@php echo $returnData['groupCode']; @endphp</kbd>.
              </div>
            </div>
          </div>
        @php
        }
        @endphp
        <div class="card border-info mb-4">
          <div class="card-body">
            <div class="content mb-4">
              <h5 class="card-title">Pay by bank transfer</h5>
            </div>
            <div class="content">
            <p>
              <table class="table">
                <tbody>
                  <tr>
                    <th scope="row">Bank:</th>
                    <td>Monzo Bank</td>
                  </tr>
                  <tr>
                    <th scope="row">Sort Code:</th>
                    <td>04-00-04</td>
                  </tr>
                  <tr>
                    <th scope="row">Account No:</th>
                    <td>34&nbsp;36&nbsp;78&nbsp;48</td>
                  </tr>
                  <tr>
                    <th scope="row">Reference:</th>
                    <td><kbd>@php echo $returnData['paymentCode']; @endphp</kbd></td>
                  </tr>
                  <tr>
                    <th scope="row">Amount:</th>
                    <td>£@php echo $returnData['personAmount']; @endphp</td>
                  </tr>
                </tbody>
              </table>
            </p>
            <p>
              <i>Please double check the reference as that's how we can automatically match payments to gifts without spoiling the surprise of who has given us what!</i>
            </p>
            </div>
          </div>
        </div>
        <div class="card border-dark mb-4">
          <div class="card-body">
            <div class="content mb-4">
              <h5 class="card-title">Pay by credit or debit card</h5>
            </div>
            <div class="content">
            <p>
              <form action="/processpayment" method="post" id="payment-form" name="payment-form">
                {{ csrf_field() }}
                <div class="form-row">
                  <label for="card-element">
                    Enter card details
                  </label>
                  <div id="card-element" class="form-control">
                    <!-- A Stripe Element will be inserted here. -->
                  </div>

                  <!-- Used to display Element errors. -->
                  <div id="card-errors" role="alert"></div>
                </div>
                <input type="hidden" id="paymentCode" value="@php echo $returnData['paymentCode']; @endphp">
                <input type="hidden" id="personAmount" value="@php echo $returnData['personAmount']; @endphp">
                <br />
                <button type="submit" class="btn btn-dark btn-block" id="pay-button">Pay £@php echo $returnData['personAmount']; @endphp</button>
              </form>
            </p>
            <p>
              <i>Payments are processed securely by <a href="https://stripe.com/gb">Stripe</a>. No card details are ever transfered to or stored on our servers. This payment might appear on your statement as <code>CRONX CO</code> or <code>DAN & WILL HONEYMOON</code></i>
            </p>
            </div>
          </div>
        </div>
      </div>
		</div>
	</div>
</section>
@endsection

@section('footerscripts')

<script>
  var stripe = Stripe('pk_live_3ITq5L9Fn6YI5bTvV0Rw73u5');
  var elements = stripe.elements();
  var card = elements.create('card', {
        style: {
          base: {
            iconColor: '#666EE8',
            color: '#31325F',
            lineHeight: '1.5em',
            fontWeight: 300,
            fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
            fontSize: '15px',
  '::placeholder': {
              color: '#CFD7E0',
            },
          },
        }
      });
  card.mount('#card-element');

  // Handle real-time validation errors from the card Element.
  card.addEventListener('change', function(event) {
    var displayError = document.getElementById('card-errors');
    if (event.error) {
      displayError.textContent = event.error.message;
    } else {
      displayError.textContent = '';
    }
  });

  // Handle form submission.
  var stripeform = document.getElementById('payment-form');
  stripeform.addEventListener('submit', function(event) {
    event.preventDefault();

    stripe.createToken(card).then(function(result) {
      if (result.error) {
        // Inform the user if there was an error.
        var errorElement = document.getElementById('card-errors');
        errorElement.textContent = result.error.message;
      } else {
        // Send the token to your server.
        stripeTokenHandler(result.token);
      }
    });
  });

      // Submit the form with the token ID.
      function stripeTokenHandler(token) {
        // Insert the token ID into the form so it gets submitted to the server
        var stripeform = document.getElementById('payment-form');
        var hiddenInput = document.createElement('input');
        hiddenInput.setAttribute('type', 'hidden');
        hiddenInput.setAttribute('name', 'stripeToken');
        hiddenInput.setAttribute('value', token.id);
        stripeform.appendChild(hiddenInput);
        var hiddenInput = document.createElement('input');
        hiddenInput.setAttribute('type', 'hidden');
        hiddenInput.setAttribute('name', 'paymentCode');
        hiddenInput.setAttribute('value', '@php echo $returnData['paymentCode']; @endphp');
        stripeform.appendChild(hiddenInput);
        var hiddenInput = document.createElement('input');
        hiddenInput.setAttribute('type', 'hidden');
        hiddenInput.setAttribute('name', 'personAmount');
        hiddenInput.setAttribute('value', '@php echo $returnData['personAmount']; @endphp');
        stripeform.appendChild(hiddenInput);

        // Submit the form
        stripeform.submit();
      }
</script>
@endsection
