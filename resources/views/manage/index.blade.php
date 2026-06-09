@extends('layouts.app')

@section('content')

<section class="section">
	<div class="container">
		<h1 class="title is-spaced mt-4">Management</h1>

    <h2 class="subtitle is-spaced mt-3 mb-4">Admin tasks</h2>

    <div class="row">
      <div class="col-md-12 mb-3">
        <a href="/status/generate"><button class="btn btn-outline-primary float-right mr-3"><i class="far fa-file-pdf"></i> Regenerate Invitation Files</button></a>
        <a href="/manage/invitations"><button class="btn btn-outline-secondary float-right mr-3"><i class="fas fa-ticket-alt"></i> Manage Invitations</button></a>
        <a href="/manage/gifts"><button class="btn btn-outline-secondary float-right mr-3"><i class="fas fa-gifts"></i> Manage Gifts</button></a>
      </div>
    </div>

    <h2 class="subtitle is-spaced mt-3 mb-4">Stats</h2>

    <div class="row">
      <div class="col-md-3 mb-3">
      Stat 1
      </div>
      <div class="col-md-3 mb-3">
      Stat 2
      </div>
      <div class="col-md-3 mb-3">
      Stat 3
      </div>
      <div class="col-md-3 mb-3">
      Stat 4
      </div>
    </div>
  </div>
</section>

@endsection