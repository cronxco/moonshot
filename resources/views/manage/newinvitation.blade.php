@extends('layouts.app')

@section('content')

@php
function generateRandomString($length = 6) {
    $characters = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

$code = generateRandomString();
@endphp

<section class="section">
  <div class="container">
    <h1 class="title is-spaced mt-4">Manage</h1>
    <h2 class="subtitle is-spaced mt-3 mb-4">New Invitation</h2>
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
        <form id="invitation" name="invitation" action="{{ url('/manage/new/invitation') }}" method="post">
            {{ csrf_field() }}
              <div class="form-group">
                <label for="shortDescription">Invitation Name</label>
                <input type="text" class="form-control form-control-lg" id="shortDescription" name="shortDescription" aria-describedby="descriptionHelp" required>
                <small id="descriptionHelp" class="form-text text-muted">This is the bit that gets printed on the invitation &mdash; see the guidance for conventions.</small>
              </div>
              <div class="form-row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="code">Code</label>
                    <div class="input-group">
                      <input type="text" class="form-control form-control-lg" id="code" name="code" value="{{$code}}">
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="invitationType">Invitation Type</label>
                    <div class="input-group">
                      <select class="form-control form-control-lg" id="invitationType" name="invitationType">
                        <option value="0">Day + Evening</option>
                        <option value="1">Evening</option>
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
                      <input type="text" class="form-control form-control-lg" id="addressOne" name="addressOne">
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="addressTwo">Address (part 2)</label>
                    <div class="input-group">
                      <input type="text" class="form-control form-control-lg" id="addressTwo" name="addressTwo">
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="addressTown">Town</label>
                    <div class="input-group">
                      <input type="text" class="form-control form-control-lg" id="addressTown" name="addressTown">
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="addressPostcode">Postcode</label>
                    <div class="input-group">
                      <input type="text" class="form-control form-control-lg" id="addressPostcode" name="addressPostcode">
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="addressCountry">Country</label>
                    <div class="input-group">
                      <input type="text" class="form-control form-control-lg" id="addressCountry" name="addressCountry" value="United Kingdom">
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
          <h3 class="mb-4">People</h3>
      </div>
    </div>
    <div class="row mb-3">
      <div class="col-md-6 mb-3">
          <div class="card h-100">
            <div class="card-header">
              <h5>Person 1</h5>
            </div>
            <div class="card-body">
              <div class="content mb-4">
                <div class="form-group">
                  <label for="firstNameOne">First Name</label>
                  <input type="text" class="form-control form-control-lg" id="firstNameOne" name="firstNameOne" required>
                </div>
                <div class="form-group">
                  <label for="secondNameOne">Second Name</label>
                  <input type="text" class="form-control form-control-lg" id="secondNameOne" name="secondNameOne" required>
                </div>
                <div class="form-group">
                  <label for="emailOne">Email</label>
                  <input type="text" class="form-control form-control-lg" id="emailOne" name="emailOne">
                </div>
                <div class="form-group">
                    <label for="personTypeOne">Person Type</label>
                    <div class="input-group">
                      <select class="form-control form-control-lg" id="personTypeOne" name="personTypeOne">
                        <option value="0">Adult</option>
                        <option value="1">Child</option>
                      </select>
                    </div>
                  </div>
              </div>
            </div>
          </div>
      </div>
      <div class="col-md-6 mb-3">
          <div class="card h-100">
            <div class="card-header">
              <h5>Person 2</h5>
            </div>
            <div class="card-body">
              <div class="content mb-4">
                <div class="form-group">
                  <label for="firstNameTwo">First Name</label>
                  <input type="text" class="form-control form-control-lg" id="firstNameTwo" name="firstNameTwo">
                </div>
                <div class="form-group">
                  <label for="secondNameTwo">Second Name</label>
                  <input type="text" class="form-control form-control-lg" id="secondNameTwo" name="secondNameTwo">
                </div>
                <div class="form-group">
                  <label for="emailTwo">Email</label>
                  <input type="text" class="form-control form-control-lg" id="emailTwo" name="emailTwo">
                </div>
                <div class="form-group">
                    <label for="personTypeTwo">Person Type</label>
                    <div class="input-group">
                      <select class="form-control form-control-lg" id="personTypeTwo" name="personTypeTwo">
                        <option value="0">Adult</option>
                        <option value="1">Child</option>
                      </select>
                    </div>
                  </div>
              </div>
            </div>
          </div>
      </div>
    </div>
    <div class="row mb-3">
      <div class="col-md-6 mb-3">
          <div class="card h-100">
            <div class="card-header">
              <h5>Person 3</h5>
            </div>
            <div class="card-body">
              <div class="content mb-4">
                <div class="form-group">
                  <label for="firstNameThree">First Name</label>
                  <input type="text" class="form-control form-control-lg" id="firstNameThree" name="firstNameThree">
                </div>
                <div class="form-group">
                  <label for="secondNameThree">Second Name</label>
                  <input type="text" class="form-control form-control-lg" id="secondNameThree" name="secondNameThree">
                </div>
                <div class="form-group">
                  <label for="emailThree">Email</label>
                  <input type="text" class="form-control form-control-lg" id="emailThree" name="emailThree">
                </div>
                <div class="form-group">
                    <label for="personTypeThree">Person Type</label>
                    <div class="input-group">
                      <select class="form-control form-control-lg" id="personTypeThree" name="personTypeThree">
                        <option value="0">Adult</option>
                        <option value="1">Child</option>
                      </select>
                    </div>
                  </div>
              </div>
            </div>
          </div>
      </div>
      <div class="col-md-6 mb-3">
          <div class="card h-100">
            <div class="card-header">
              <h5>Person 4</h5>
            </div>
            <div class="card-body">
              <div class="content mb-4">
                <div class="form-group">
                  <label for="firstNameFour">First Name</label>
                  <input type="text" class="form-control form-control-lg" id="firstNameFour" name="firstNameFour">
                </div>
                <div class="form-group">
                  <label for="secondNameFour">Second Name</label>
                  <input type="text" class="form-control form-control-lg" id="secondNameFour" name="secondNameFour">
                </div>
                <div class="form-group">
                  <label for="emailFour">Email</label>
                  <input type="text" class="form-control form-control-lg" id="emailFour" name="emailFour">
                </div>
                <div class="form-group">
                    <label for="personTypeFour">Person Type</label>
                    <div class="input-group">
                      <select class="form-control form-control-lg" id="personTypeFour" name="personTypeFour">
                        <option value="0">Adult</option>
                        <option value="1">Child</option>
                      </select>
                    </div>
                  </div>
              </div>
            </div>
          </div>
      </div>
    </div>
    <div class="row mb-3">
      <div class="col-md-6 mb-3">
          <div class="card h-100">
            <div class="card-header">
              <h5>Person 5</h5>
            </div>
            <div class="card-body">
              <div class="content mb-4">
                <div class="form-group">
                  <label for="firstNameFive">First Name</label>
                  <input type="text" class="form-control form-control-lg" id="firstNameFive" name="firstNameFive">
                </div>
                <div class="form-group">
                  <label for="secondNameFive">Second Name</label>
                  <input type="text" class="form-control form-control-lg" id="secondNameFive" name="secondNameFive">
                </div>
                <div class="form-group">
                  <label for="emailFive">Email</label>
                  <input type="text" class="form-control form-control-lg" id="emailFive" name="emailFive">
                </div>
                <div class="form-group">
                    <label for="personTypeFive">Person Type</label>
                    <div class="input-group">
                      <select class="form-control form-control-lg" id="personTypeFive" name="personTypeFive">
                        <option value="0">Adult</option>
                        <option value="1">Child</option>
                      </select>
                    </div>
                  </div>
              </div>
            </div>
          </div>
      </div>
      <div class="col-md-6 mb-3">
          <div class="card h-100">
            <div class="card-header">
              <h5>Person 6</h5>
            </div>
            <div class="card-body">
              <div class="content mb-4">
                <div class="form-group">
                  <label for="firstNameSix">First Name</label>
                  <input type="text" class="form-control form-control-lg" id="firstNameSix" name="firstNameSix">
                </div>
                <div class="form-group">
                  <label for="secondNameSix">Second Name</label>
                  <input type="text" class="form-control form-control-lg" id="secondNameSix" name="secondNameSix">
                </div>
                <div class="form-group">
                  <label for="emailSix">Email</label>
                  <input type="text" class="form-control form-control-lg" id="emailSix" name="emailSix">
                </div>
                <div class="form-group">
                    <label for="personTypeSix">Person Type</label>
                    <div class="input-group">
                      <select class="form-control form-control-lg" id="personTypeSix" name="personTypeSix">
                        <option value="0">Adult</option>
                        <option value="1">Child</option>
                      </select>
                    </div>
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
