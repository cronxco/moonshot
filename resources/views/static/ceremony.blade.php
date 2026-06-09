@extends('layouts.app')

@section('content')

@if (Auth::check() && (Auth::user()->hasRole('ceremony') OR Auth::user()->hasRole('admin')))

<section class="section">
	<div class="container">
		<h1 class="title is-spaced mt-4">Ceremony & Dinner</h1>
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
					<h3 class="mt-5"><i class="fas fa-info-circle"></i> Things to know about Eltham Palace</h3>
					<h4 class="mt-4 mb-3">Some Restrictions</h4>
					<p>Various parts of Eltham Palace are Grade I or Grade II* listed. Because of this, there are a few restrictions that English Heritage put in place to protect the building from accidental damage.</p>
					<h5 class="mt-3 mb-3">👠 Heels</h5>
					<p>Pencil-thin or metal-tipped stilettos and kitten heels are not allowed in Eltham Palace as they may damage the floors. We will have a few pairs of heel protectors in case &mdash; though they're not the prettiest things!</p>
					<h5 class="mt-3 mb-3">🍷 Drinks</h5>
					<p>Due to the risk of staining, we're only allowed to have dark coloured drinks (defined by English Heritage, not us!) at dinner, and not later in the evening. This also means that dessert will be the last time to have coffee and tea!</p>
					<h5 class="mt-3 mb-3">🎉 Confetti</h5>
					<p>We've agreed with English Heritage that we're not going to have confetti (as fun as it can be). We're also having to be careful with the flowers we use, so that we don't introduce anything that might harm the furniture or wooden beams.</p>
					<h4 class="mt-4 mb-3">The building</h4>
					<h5 class="mt-3 mb-3">The Entrance Hall</h5>
					<p>The wood-panelled entrance hall was created by the Swedish designer Rolf Engströmer and is topped by a glass dome. There are two staircases leading into the entrance hall, down which we'll enter before exchanging our vows surounded by you &mdash; our family and friends.</p>
					<h5 class="mt-3 mb-3">The Italian Drawing Room</h5>
					<p>If June brings rain, we'll have drinks in this burnt orange and blue drawing room and the adjoining dining room (by the Italian designer Peter Malacrida).</p>
					<h5 class="mt-3 mb-3">The South Gardens</h5>
					<p>If we're fortunate enough to have sun, we'll be able to enjoy the second longest day out on the south gardens and the flagstone terrace.</p>
					<h5 class="mt-3 mb-3">Virginia and Stephen's Bedrooms</h5>
					<p>English Heritage have kindly agreed that the bedrooms will be open for visitors during the first part of the drinks reception for people to take a look around.</p>
					<h5 class="mt-3 mb-3">The Great Hall</h5>
					<p>The medieval great hall, built for Edward IV in the 1470s is our venue for dinner and dancing and sits under a stunning false hammer beam oak roof.</p>
				</div>
				<div class="col-md-4">
					<h3 class="mt-5"><i class="far fa-clock"></i> Timings</h3>
					<h4 class="mt-4 mb-3">Arrival</h4>
					<p>Please arrive from 2.30pm, to be seated at 2.55pm. Entry is via the bridge across the North Moat, through into the Entrance Hall.</p>
					<h4 class="mt-4 mb-3">The Ceremony</h4>
					<p>The ceremony will start at 3pm and will be led by registrars from Greenwich Council. Towards the end of the ceremony, we will sign the marriage register.</p>
					<h4 class="mt-4 mb-3">Drinks &amp; Photos</h4>
					<p>Assuming the weather is on our side, we'll be having drinks and photos in the South Garden. We'll start off with a group photo so please don't run away after the ceremony!</p>
					<p></p>
					<h4 class="mt-4 mb-3">The Wedding Breakfast</h4>
					<p>We'll aim to be seated by 5pm. Speeches will be between the sorbet &amp; dessert. The wedding breakfast should be done by 7.30pm.</p>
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
