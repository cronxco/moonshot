@extends('layouts.app')

@section('content')

<section class="section">
	<div class="container">
		<h1 class="title is-spaced mt-4">Gifts</h1>
    <p>&nbsp;</p>
    <div class="row mb-3">
      <div class="col-md-7 mb-3">
        <h3 class="mb-4">Payment confirmed</h3>
        <p>Thank you, Stripe are now processing your payment and your gift is now confirmed.</p>
        <p>You can still update the message associated with your gift &mdash; if you have any other issues, please get in touch!</p>
        <p><button class="btn btn-lg btn-outline-primary float-right"><a href="/gifts"><i class="fas fa-arrow-left"></i> Back to gift overview</a></button></p>
      </div>
		</div>
	</div>
</section>
@endsection

