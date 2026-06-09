@extends('layouts.app')

@section('content')

<section class="section">
	<div class="container">
		<h1 class="title is-spaced mt-4">RSVP</h1>
		<p>&nbsp;</p>
		<div class="container">
		  <div class="row">
		    <div class="col-sm">
			<div class="card text-center">
				<div class="card-body" data-intro="Thanks for signing up!<br />Here’s your invitation." data-step="1">
            			<div class="content embed-responsive embed-responsive-4by3" style="height:100%;">
              			<!-- INSERT SVG HERE -->
				            <object data="/invitation.svg" type="image/svg+xml" class="embed-responsive-item">
              			<img src="/invitation.svg" alt="Wedding invitation"/>
              			</object>

            			</div>
          			</div>
          			<div class="card-footer" data-intro="Here you can accept the invitation on behalf of everyone or let us know that none of you can make it." data-step="2">
				      <ul class="nav nav-pills card-header-pills nav-fill">
					      <li class="nav-item">
					        <a class="nav-link text-success" href="/rsvp/update/all/attending">Everyone can attend</a>
					      </li>
					      <li class="nav-item">
					        <a class="nav-link text-danger" href="/rsvp/update/all/declined">Nobody can attend</a>
					      </li>
					    </ul>
				  </div>
				</div>
			</div>
		</div>

    <p>&nbsp;</p>

			<div class="card-deck">
        @php
				$peoplecount = 0;
        foreach ($invitation_details['people'] as $person) {
				$peoplecount ++;

				if ($person['plus_one'] == "1" && !$person['first_name']) {
				@endphp
				<div class="card border-warning">
						<div class="card-header text-right ">Plus One</div>
						<div class="card-body">
              <div class="media">
                <div class="media-content">
									<h5 class="card-title">Plus One</h5>
									<p class="subtitle">Please add their details below</p>
                </div>
							</div>
						</div>
            <div class="card-footer">
            <ul class="nav nav-pills card-header-pills nav-fill">
							<li class="nav-item">
								<a class="nav-link disabled" href="#"><s>Attending</s></a>
							</li>
							<li class="nav-item">
									<a class="nav-link disabled" href="#"><s>Can't attend</s></a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/rsvp/update/@php echo $person['id'];@endphp/add">Add details</a>
							</li>
            </ul>
            </div>
          </div>

				@php } else { @endphp
          <div class="card @php if ($person['rsvp'] == 1) { echo "border-success"; } elseif ($person['rsvp'] == 2) { echo "border-danger"; } else { echo "border-warning"; } @endphp" @php if($peoplecount==1){ @endphp data-intro="You can also RSVP individually here." data-step="3" @php } @endphp>
						<div class="card-header text-right @php if ($person['rsvp'] == 1) { echo "text-white bg-success"; } elseif ($person['rsvp'] == 2) { echo "text-white bg-danger"; } @endphp">
					    @php if ($person['rsvp'] == 1) { echo "Attending"; } elseif ($person['rsvp'] == 2) { echo "Can't attend"; } else { echo "Awaiting Response"; } @endphp
					  </div>
						<div class="card-body">
              <div class="media">
                <div class="media-content">
                  <h5 class="card-title">@php if ($person['child'] == 0) { echo $person['first_name']." ".$person['last_name'];} else {echo $person['first_name'];} @endphp</h5>
                  <p class="subtitle">@php if ($person['email']) { echo $person['email']; } elseif ($person['child'] == 0) { echo "<i class='text-danger'>No email on record</i>"; } else { echo "Child";} @endphp</p>
                </div>
              </div>

              <div class="content">
              @php if ($person['vegetarian'] == 1) { echo "🌱 Vegetarian option selected"; } else { echo "Non-vegetarian option selected";} @endphp
                <br />
              @php if ($person['dietary_requirements'] == null) { echo "No dietary requirements entered"; } else { echo "Dietary requirements: ".$person['dietary_requirements']; } @endphp
              </div>
            </div>
            <div class="card-footer">
            <ul class="nav nav-pills card-header-pills nav-fill">
                <li class="nav-item">
									@php if ($person['rsvp'] == 1) { @endphp
										<a class="nav-link disabled"><s>Attending</s></a>
									@php } else { @endphp
										<a class="nav-link text-success" href="/rsvp/update/@php echo $person['id'];@endphp/attending">Attending</a>
									@php } @endphp
                </li>
                <li class="nav-item">
									@php if ($person['rsvp'] == 2) { @endphp
										<a class="nav-link disabled"><s>Can't attend</s></a>
									@php } else { @endphp
										<a class="nav-link text-danger" href="/rsvp/update/@php echo $person['id'];@endphp/declined">Can't attend</a>
									@php } @endphp
                </li>
                <li class="nav-item" @php if($peoplecount==1){ @endphp data-intro="If a person's email address is wrong (or missing) or if you need to add dietary requirements, you can do that here." data-step="4" @php } @endphp>
                  <a class="nav-link" href="/rsvp/update/@php echo $person['id'];@endphp/details">Edit details</a>
                </li>
              </ul>
            </div>
          </div>
				@php
				}
        }
        @endphp
      </div>
		</div>
	</div>
</section>
@endsection

@section('footerscripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/intro.js/2.9.3/intro.min.js"></script>
@endsection