@extends('layouts.app')

@section('content')

<section class="section">
	<div class="container">
        <h1 class="title is-spaced mt-4">Manage</h1>
        <h2 class="subtitle is-spaced mt-3 mb-4">Invitations</h2>
        <div class="row">
            <div class="col-md-12 mb-3">
                <a href="/manage/new/invitation"><button class="btn btn-outline-success float-right mr-3"><i class="fas fa-ticket-alt"></i> New invitation</button></a>
            </div>
            </div>

            <div class="table-responsive">
            <table class="table" data-sorting="true">
            <thead>
                <tr>
                <th scope="col" data-type="number">#</th>
                <th scope="col">Code</th>
                <th scope="col">Name</th>
                <th scope="col">Address</th>
                <th scope="col">Type</th>
                <th scope="col">Flags</th>
                <!-- <th scope="col">Properties</th> -->
                <th scope="col" data-type="date" data-format-string="YYYY-MM-DD HH:mm">Updated</th>
                <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
            @php foreach($invitations as $invitation) { @endphp
                <tr class="table-primary">
                <th scope="row" id="{{$invitation->id}}">{{$invitation->id}}</th>
                <td><kbd>{{$invitation->code}}</kbd></td>
                <td>{{$invitation->short_description}}</td>
                <td>@php echo $invitation->address_first.' '.$invitation->address_second.' '.$invitation->address_town.' '.$invitation->address_postcode.' '.$invitation->country; @endphp</td>
                <td>@php if ($invitation->evening == "1") {echo '<span data-toggle="tooltip" data-placement="top" title="Evening Guest"><i class="far fa-moon"></i>&nbsp;</span>';} else { echo '<span data-toggle="tooltip" data-placement="top" title="Day Guest"><i class="far fa-sun"></i>&nbsp;</span>';}
                if ($invitation->linked_id != "0") { echo '<a href="#'.$invitation->linked_id.'"><span data-toggle="tooltip" data-placement="top" title="Linked"><i class="fas fa-link"></i>&nbsp;</span></a>';} @endphp</td>
                <td>@php $count=sizeof($invitation->users); if ($count >= 1) {echo '<span data-toggle="tooltip" data-placement="top" title="Account Created"><i class="far fa-envelope-open"></i>&nbsp;</span>';} $gift=sizeof($invitation->messages); if ($gift >= 1){echo '<i class="fas fa-gift"></i>&nbsp;'; }@endphp</td>
                <td>@php echo $invitation->updated_at; @endphp</td>
                <td>
                    <div class="btn-group" role="group">
                        <div class="btn-group" role="group">
                            <button id="add{{$count}}" type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="far fa-plus-square"></i></button>
                            <div class="dropdown-menu" aria-labelledby="add{{$count}}">
                            <a class="dropdown-item" href="/manage/new/people/{{$invitation->id}}">People</a>
                            <a class="dropdown-item" href="/manage/new/plusone/{{$invitation->id}}">Plus One</a>
                            </div>
                        </div>
                    <button type="button" class="btn btn-warning"><a href="/manage/edit/invitation/{{$invitation->id}}"><i class="far fa-edit"></i></a></button>
                    <button type="button" class="btn btn-danger"><a href="/manage/delete/invitation/{{$invitation->id}}"><i class="far fa-minus-square"></i></a></button>
                    </div>
                </td>
                </tr>
                @php foreach($invitation->people as $person) { @endphp
                    <tr class='@php if ($person->rsvp == "0") { echo "table-light"; } elseif ($person->rsvp == "1") { echo "table-success"; } elseif ($person->rsvp == "2") { echo "table-danger"; } @endphp'>
                    <td>&nbsp;</td>
                    <td>{{$person->id}}</td>
                    <td>{{$person->first_name}} {{$person->last_name}}</td>
                    <td>{{$person->email}}</td>
                    <td>@php if ($person->child == "1") { echo '<i class="fas fa-child"></i>';} @endphp</td>
                    <td>@php if ($person->rsvp == "1") { echo '<span data-toggle="tooltip" data-placement="top" title="Attending"><i class="far fa-smile"></i>&nbsp;</span>'; } elseif ($person->rsvp == "2") { echo '<span data-toggle="tooltip" data-placement="top" title="Declined"><i class="far fa-frown"></i>&nbsp;</span>'; } @endphp
                    @php if ($person->vegetarian == "1") { echo '<span data-toggle="tooltip" data-placement="top" title="Vegetarian"><i class="fas fa-leaf"></i>&nbsp;</span>';}
                    if (!empty($person->dietary_requirements)) { echo '<span data-toggle="tooltip" data-placement="top" title="Dietary Reqs"><i class="fas fa-utensils"></i>&nbsp;</span>';}
                    @endphp
                    </td>
                    <td>@php echo $person->created_at; @endphp</td>
                    <td>
                        <div class="btn-group float-right" role="group" >
                        <button type="button" class="btn btn-warning"><a href="/manage/edit/person/{{$person->id}}"><i class="far fa-edit"></i></a></button>
                        <button type="button" class="btn btn-danger"><a href="/manage/delete/person/{{$person->id}}"><i class="far fa-minus-square"></i></a></button>
                        </div>
                    </td>
                    </tr>
                @php } @endphp
            @php } @endphp
            </table>
            </div>
    </div>
</section>

@endsection