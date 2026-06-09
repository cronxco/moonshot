@extends('layouts.app')

@section('content')

@if (Auth::check() && (Auth::user()->hasRole('ceremony') OR Auth::user()->hasRole('admin')))

<section class="section">
	<div class="container">
		<h1 class="title is-spaced mt-4">Evening</h1>
		<p>&nbsp;</p>
		<div class="container">
			<div class="row">
				<div class="col-md-8">
					<h3 class="mt-5"><i class="far fa-clock"></i> Evening Timings</h3>
					<h4 class="mt-4 mb-3">Cake and First Dance</h4>
					<p>We're planning to cut the cake and have our first dance around 8pm.</p>
					<h4 class="mt-4 mb-3">Dancing</h4>
					<p>DJ Ash will be providing the music for the evening &ndash; do let us know if you have any requests.</p>
					<p>There will be a cash bar throughout &ndash; please see the drinks restrictions below.</p>
					<p>There will also be food &mdash; bacon rolls and cake &mdash; served around 9pm for anyone who has danced up an appetite!</p>
					<h4 class="mt-4 mb-3">Last Orders and Last Dance</h4>
					<p>We'll be wrapping things up just before 11.30pm with one last dance.</p>
					<h3 class="mt-5"><i class="fas fa-subway"></i> Transport info</h3>
					<p>If you want to head back into Central London, you want to be on the 12.10am train from Mottingham Station (calls at London Bridge Waterloo East and Charing Cross). We'd suggest you leave at least 20 minutes to walk there.</p>
					<h3 class="mt-5"><i class="fas fa-wine-glass-alt"></i> Drinks restrictions</h3>
					<p>Due to the risk of staining, we're not allowed to serve any dark coloured drinks during the evening &mdash; this includes red wine & coke.</p>
				</div>
				<div class="col-md-4">
					<h3 class="mt-5"><i class="fas fa-bed"></i> Places to stay</h3>
					<h4 class="mt-4 mb-3">The Closest</h4>
					<p>The closest hotel is the <a href="https://www.premierinn.com/gb/en/hotels/england/greater-london/london/london-eltham.html">Premier Inn Eltham</a> although it's actually in New Eltham - about 2 miles from the palace.</p>
					<h4 class="mt-4 mb-3">A Short Taxi Journey: Greenwich</h4>
					<p>There are loads of hotels in Greenwich, a £12-16 Uber away. From our searches, we've also found some nice looking places on airbnb in Greenwich too! Lots of options.</p>
					<h4 class="mt-4 mb-3">Further Away</h4>
					<p>If you catch the last train back (12.10am from Mottingham station) then you'll be back in central London by 12.30am - with all the hotel / airbnb options that gives you!</p>
				</div>
			</div>
		</div>
	</div>
</section>

@elseif (Auth::check() && (Auth::user()->hasRole('evening') OR Auth::user()->hasRole('admin')))

<section class="section">
	<div class="container">
		<h1 class="title is-spaced mt-4">Evening</h1>
		<p>&nbsp;</p>
		<div class="container">
			<div class="row">
				<div class="col-md-8">
					<h3 class="mt-5"><i class="far fa-map"></i> Getting to Eltham Palace</h3>
					<h4 class="mt-4 mb-3">Public Transport</h4>
					<p>Eltham Palace is a 15-20 minute walk from both <a href="https://ojp.nationalrail.co.uk/service/ldbboard/dep/ELW">Eltham</a> and <a href="https://ojp.nationalrail.co.uk/service/ldbboard/dep/ELW">Mottingham</a> stations, which both have departures from Charing Cross, Cannon Street and London Bridge. Eltham also has trains from London Victoria.</p>
					<h4 class="mt-4 mb-3">Driving</h4>
					<p>There's parking space at Eltham Palace if you want to drive. If you're staying in a nearby hotel, it's also possible (with prior arrangement) to leave your car at Eltham Palace overnight.</p>
					<p>Please get in touch with either Dan or Will if you're planning on driving to the wedding.</p>
					<h3 class="mt-5"><i class="far fa-clock"></i> Timings for the Evening</h3>
					<h4 class="mt-4 mb-3">When to arrive?</h4>
					<p>We'd appreciate it if you could arrive after 7.30pm so that our caterers can things ready for the evening.</p>
					<h4 class="mt-4 mb-3">Cake and First Dance</h4>
					<p>We're planning to cut the cake and have our first dance around 8pm.</p>
					<h4 class="mt-4 mb-3">Dancing</h4>
					<p>DJ Ash will be providing the music for the evening &ndash; do let us know if you have any requests.</p>
					<p>There will be a cash bar throughout &ndash; please see the drinks restrictions below.</p>
					<p>There will also be food &mdash; bacon rolls and cake &mdash; served around 9pm for anyone who has danced up an appetite!</p>
					<h4 class="mt-4 mb-3">Last Orders and Last Dance</h4>
					<p>We'll be wrapping things up just before 11.30pm with one last dance.</p>
					<h3 class="mt-5"><i class="fas fa-subway"></i> Transport info</h3>
					<p>If you want to head back into Central London, you want to be on the 12.10am train from Mottingham Station (calls at London Bridge Waterloo East and Charing Cross). We'd suggest you leave at least 20 minutes to walk there.</p>
					<h3 class="mt-5"><i class="fas fa-wine-glass-alt"></i> Drinks restrictions</h3>
					<p>Due to the risk of staining, we're not allowed to serve any dark coloured drinks during the evening &mdash; this includes red wine & coke.</p>
				</div>
				<div class="col-md-4">
					<h3 class="mt-5"><i class="fas fa-bed"></i> Places to stay</h3>
					<h4 class="mt-4 mb-3">The Closest</h4>
					<p>The closest hotel is the <a href="https://www.premierinn.com/gb/en/hotels/england/greater-london/london/london-eltham.html">Premier Inn Eltham</a> although it's actually in New Eltham - about 2 miles from the palace.</p>
					<h4 class="mt-4 mb-3">A Short Taxi Journey: Greenwich</h4>
					<p>There are loads of hotels in Greenwich, a £12-16 Uber away. From our searches, we've also found some nice looking places on airbnb in Greenwich too! Lots of options.</p>
					<h4 class="mt-4 mb-3">Further Away</h4>
					<p>If you catch the last train back (12.10am from Mottingham station) then you'll be back in central London by 12.30am - with all the hotel / airbnb options that gives you!</p>
				</div>
			</div>
		</div>
	</div>
</section>

@else

<script type="text/javascript">
	window.location = "/login";//here double curly bracket
</script>

@endif
@endsection
