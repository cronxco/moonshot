@extends('layouts.app')

@section('content')


<div class="container">
  <div class="row">
    <div class="col-sm">
    </div>
     <div class="col-sm-6">
		      <h1 class="title is-spaced mt-4">Edit Details</h1>
		      <p>&nbsp;</p>
		      <h4 class="subtitle">
		        We're just as excited about our veggie option and we'll do our best to accommodate any other dietary requirements.
		      </h4>
		      <p>&nbsp;</p>
      <form class="form-horizontal" method="POST" action="/rsvp/update/details">
        {{ csrf_field() }}
  			<div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
          <input id="id" name="id" value="@php echo $person_details->id; @endphp" hidden>
          @if ($person_details->child == 0)
          <label for="email">Email address</label>
			    <input class="form-control form-control-lg" type="email" placeholder="Email" id="email" name="email" value="@php if ($person_details->email){ echo $person_details->email; } @endphp" autofocus>
            @if ($errors->has('email'))
                <span class="help-block">
                    <strong>{{ $errors->first('email') }}</strong>
                </span>
            @endif
          @else
          <input type="hidden" placeholder="Email" id="email" name="email" value="">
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
