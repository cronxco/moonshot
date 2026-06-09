@extends('layouts.app')

@section('content')


<div class="container">
  <div class="row">
    <div class="col-sm">
    </div>
     <div class="col-sm-6">
		      <h1 class="title">Login</h1>
		      <p>&nbsp;</p>
		      <h4 class="subtitle">
		        If you don't have login details yet, you need to use the RSVP link from your invitation.
		        <br /><br />
		        If you've mislaid your invitation, please get in touch with Dan or Will!
		      </h4>
		      <p>&nbsp;</p>
      <form class="form-horizontal" method="POST" action="{{ route('login') }}">
        {{ csrf_field() }}
  			<div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
			    <input class="form-control form-control-lg" type="email" placeholder="Email" id="email" name="email" required autofocus>
          @if ($errors->has('email'))
              <span class="help-block">
                  <strong>{{ $errors->first('email') }}</strong>
              </span>
          @endif
			</div>
			<div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
			    <input class="form-control form-control-lg" type="password" placeholder="Password" id="password" name="password" required>
          @if ($errors->has('password'))
              <span class="help-block">
                  <strong>{{ $errors->first('password') }}</strong>
              </span>
          @endif
			</div>
			<div class="form-group text-right">
        <button type="submit" class="btn btn-lg btn-success">
            Login
        </button>
      <br />
      <a class="btn btn-link" href="{{ route('password.request') }}">
          Forgot Your Password?
      </a>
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
