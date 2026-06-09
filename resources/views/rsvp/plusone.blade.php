@extends('layouts.app')

@section('content')


<div class="container">
  <div class="row">
    <div class="col-sm">
    </div>
     <div class="col-sm-6">
		      <h1 class="title is-spaced mt-4">Add Details</h1>
		      <p>&nbsp;</p>
		      <h4 class="subtitle">
		        Add details for your plus one below.
		      </h4>
		      <p>&nbsp;</p>
      <form class="form-horizontal" method="POST" action="/rsvp/update/add">
        {{ csrf_field() }}
  			<div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
          <input id="id" name="id" value="@php echo $person_details->id; @endphp" hidden>
          <label for="first_name">First name</label>
			    <input class="form-control form-control-lg" type="text" placeholder="First name" id="first_name" name="first_name" value="@php if ($person_details->first_name){ echo $person_details->first_name; } @endphp" required autofocus>
          @if ($errors->has('first_name'))
              <span class="help-block">
                  <strong>{{ $errors->first('first_name') }}</strong>
              </span>
          @endif
          <label for="email">Last name</label>
			    <input class="form-control form-control-lg" type="text" placeholder="Last name" id="last_name" name="last_name" value="@php if ($person_details->last_name){ echo $person_details->last_name; } @endphp" required autofocus>
          @if ($errors->has('last_name'))
              <span class="help-block">
                  <strong>{{ $errors->first('last_name') }}</strong>
              </span>
          @endif
          <label for="email">Email address</label>
			    <input class="form-control form-control-lg" type="email" placeholder="Email" id="email" name="email" value="@php if ($person_details->email){ echo $person_details->email; } @endphp" autofocus>
          @if ($errors->has('email'))
              <span class="help-block">
                  <strong>{{ $errors->first('email') }}</strong>
              </span>
          @endif
			  </div>
			  <div class="form-group{{ $errors->has('vegetarian') ? ' has-error' : '' }}">
          <label for="vegetarian">Vegetarian?</label>
          <select class="form-control form-control-lg" id="vegetarian" name="vegetarian"  required>
              <option value="0" @php if ($person_details->vegetarian == 0) { echo "selected";} @endphp)>Non-vegetarian</option>
              <option value="1" @php if ($person_details->vegetarian == 1) { echo "selected";} @endphp>Vegetarian</option>
          </select>
          @if ($errors->has('vegetarian'))
              <span class="help-block">
                  <strong>{{ $errors->first('vegetarian') }}</strong>
              </span>
          @endif
			  </div>
        <div class="form-group{{ $errors->has('dietary_requirements') ? ' has-error' : '' }}">
          <label for="dietary_requirements">Dietary Requirements</label>
          <textarea class="form-control form-control-lg" id="dietary_requirements" name="dietary_requirements" >@php if ($person_details->dietary_requirements){ echo $person_details->dietary_requirements; } @endphp</textarea>
          @if ($errors->has('dietary_requirements'))
              <span class="help-block">
                  <strong>{{ $errors->first('dietary_requirements') }}</strong>
              </span>
          @endif
			  </div>
  			<div class="form-group text-right">
          <button type="submit" class="btn btn-lg btn-success">
              Submit
          </button>
  			</div>
    </form>
     </div>
       <div class="col-sm">
    </div>
  </div>
</div>
@endsection
