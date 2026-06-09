@extends('layouts.app')

@section('content')

<div class="container">
  <div class="row">
    <div class="col-sm">
    </div>
     <div class="col-sm-6">
		      <h1 class="title is-spaced mt-4">Create an account</h1>
		      <p>&nbsp;</p>
		      <h4 class="subtitle">
		        To RSVP (and to give you access to the rest of the website) you need to create an account. <br /><br />You only need one account per invitation (though if you want to create an additional account, you can re-use the link).
		      </h4>
		      <p>&nbsp;</p>
			<form method="POST" action="/rsvp/{{ $code }}">
      {{ csrf_field() }}
      <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
			    <input class="form-control form-control-lg" type="text" placeholder="Name" id="name" name="name" required autofocus>
          @if ($errors->has('name'))
              <span class="help-block">
                  <strong>{{ $errors->first('name') }}</strong>
              </span>
          @endif
			</div>
			<div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
			    <input class="form-control form-control-lg" type="email" placeholder="Email" id="email" name="email" required>
          @if ($errors->has('email'))
              <span class="help-block">
                  <strong>{{ $errors->first('email') }}</strong>
              </span>
          @endif
			</div>
			<div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
			    <input class="form-control form-control-lg" type="password" placeholder="Password" id="password" name="password" required>
			</div>
      <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
			    <input class="form-control form-control-lg" type="password" placeholder="Confirm Password" id="password-confirm" name="password_confirmation" required>
          @if ($errors->has('password'))
              <span class="help-block">
                  <strong>{{ $errors->first('password') }}</strong>
              </span>
          @endif
			</div>
			<div class="form-group text-right">
        <button type="submit" class="btn btn-lg btn-success">
            Register
        </button>
        <br />
        <a class="btn btn-link" href="/privacy">
            Privacy Policy
        </a>
			</div>
    </form>
    </div>
       <div class="col-sm">
    </div>
  </div>
</div>


@endsection
