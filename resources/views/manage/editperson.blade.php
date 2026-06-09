@extends('layouts.app')

@section('content')

<section class="section">
  <div class="container">
    <h1 class="title is-spaced mt-4">Manage</h1>
    <h2 class="subtitle is-spaced mt-3 mb-4">Edit person</h2>
    <p>&nbsp;</p>
    @if ($errors->any())
      <div class="alert alert-danger">
          <ul>
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
    @endif
    <div class="row mb-3">
      <div class="col-md-12 mb-3">
          <div class="card h-100">
            <div class="card-body">
              <div class="content mb-4">
              <form id="people" name="people" action="/manage/edit/person/{{$person->id}}" method="post">
                {{ csrf_field() }}
                <div class="form-group">
                  <label for="firstName">First Name</label>
                  <input type="text" class="form-control form-control-lg" id="firstName" name="firstName" value="{{$person->first_name}}" required>
                  <label for="secondName">Second Name</label>
                  <input type="text" class="form-control form-control-lg" id="secondName" name="secondName" value="{{$person->last_name}}" required>
                </div>
                <div class="form-group">
                  <label for="email">Email</label>
                  <input type="text" class="form-control form-control-lg" id="email" name="email" value="{{$person->email}}">
                </div>
                <div class="form-group">
                    <label for="personType">Person Type</label>
                    <div class="input-group">
                      <select class="form-control form-control-lg" id="personType" name="personType" value="{{$person->child}}">
                        <option value="0" @php if ($person->child == "0"){ echo "selected='selected'";} @endphp>Adult</option>
                        <option value="1" @php if ($person->child == "1"){ echo "selected='selected'";} @endphp>Child</option>
                      </select>
                    </div>
                    <label for="rsvp">RSVP</label>
                    <div class="input-group">
                      <select class="form-control form-control-lg" id="rsvp" name="rsvp" value="{{$person->rsvp}}">
                        <option value="0" @php if ($person->rsvp == "0"){ echo "selected='selected'";} @endphp>No Response</option>
                        <option value="1" @php if ($person->rsvp == "1"){ echo "selected='selected'";} @endphp>Attending</option>
                        <option value="2" @php if ($person->rsvp == "2"){ echo "selected='selected'";} @endphp>Declined</option>
                      </select>
                    </div>
                    <label for="vegetarian">Vegetarian</label>
                    <div class="input-group">
                      <select class="form-control form-control-lg" id="vegetarian" name="vegetarian" value="{{$person->vegetarian}}">
                        <option value="0" @php if ($person->vegetarian == "0"){ echo "selected='selected'";} @endphp>Non Vegetarian</option>
                        <option value="1" @php if ($person->vegetarian == "1"){ echo "selected='selected'";} @endphp>Vegetarian</option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group">
                  <label for="dietaryRequirements">Dietary Requirements</label>
                  <input type="text" class="form-control form-control-lg" id="dietaryRequirements" name="dietaryRequirements" value="{{$person->dietary_requirements}}">
                </div>
              </div>
            </div>
          </div>
      </div>
    </div>
    <div class="row mb-3">
      <div class="col-md-12 mb-3">
          <button type="submit" class="btn btn-success btn-large float-right">Submit</button>
        </form>
      </div>
    </div>
  </div>
</section>
@endsection
