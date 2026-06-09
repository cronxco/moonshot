@extends('layouts.app')

@section('content')

@guest

<script type="text/javascript">
	window.location = "/login";//here double curly bracket
</script>

@endguest
@auth

<h1> Hello logged in user </h1>

@endauth
@endsection
