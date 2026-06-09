@extends('layouts.app')

@section('content')

<section class="section">
  <div class="container">
    <h1 class="title is-spaced mt-4">Manage</h1>
    <h2 class="subtitle is-spaced mt-3 mb-4">Edit Invitation</h2>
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
      <div class="col-md-8 mb-3">
        <h3 class="mb-4">Invitation</h3>
        <form id="invitation" name="invitation" action="/manage/edit/invitation/{{$invitation->id}}" method="post">
            {{ csrf_field() }}
              <div class="form-group">
                <label for="shortDescription">Invitation Name</label>
                <input type="text" class="form-control form-control-lg" id="shortDescription" name="shortDescription" aria-describedby="descriptionHelp" value="{{$invitation->short_description}}" required>
                <small id="descriptionHelp" class="form-text text-muted">This is the bit that gets printed on the invitation &mdash; see the guidance for conventions.</small>
              </div>
              <div class="form-row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="code">Code</label>
                    <div class="input-group">
                      <input type="text" class="form-control form-control-lg" id="code" name="code" value="{{$invitation->code}}">
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="invitationType">Invitation Type</label>
                    <div class="input-group">
                      <select class="form-control form-control-lg" id="invitationType" name="invitationType">
                        <option value="0" @php if ($invitation->evening == "0"){ echo "selected='selected'";} @endphp>Day + Evening</option>
                        <option value="1" @php if ($invitation->evening == "1"){ echo "selected='selected'";} @endphp>Evening</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="addressOne">Address</label>
                    <div class="input-group">
                      <input type="text" class="form-control form-control-lg" id="addressOne" name="addressOne" value="{{$invitation->address_first}}">
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="addressTwo">Address (part 2)</label>
                    <div class="input-group">
                      <input type="text" class="form-control form-control-lg" id="addressTwo" name="addressTwo" value="{{$invitation->address_second}}">
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="addressTown">Town</label>
                    <div class="input-group">
                      <input type="text" class="form-control form-control-lg" id="addressTown" name="addressTown" value="{{$invitation->address_town}}">
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="addressPostcode">Postcode</label>
                    <div class="input-group">
                      <input type="text" class="form-control form-control-lg" id="addressPostcode" name="addressPostcode" value="{{$invitation->address_postcode}}">
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="addressCountry">Country</label>
                    <div class="input-group">
                      <input type="text" class="form-control form-control-lg" id="addressCountry" name="addressCountry" value="{{$invitation->address_country}}">
                    </div>
                  </div>
                </div>
              </div>

      </div>
      <div class="col-md-4 mb-3">
        <h3>Naming</h3>
        <p>
          <ol>
            <li>No titles (Mr, Mrs etc.)</li>
            <li>Phillip <b>and</b> Karen Scott (same surname)</li>
            <li>Joe Bloggs <b>&amp;</b> Jane Doe (different surname)</li>
            <li>Luke and Diane Wood & Children</li>
            <li>Double check the codes aren't rude!</li>
          </ol>
        </p>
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
