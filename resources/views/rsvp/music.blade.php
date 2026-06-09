@extends('layouts.app')

@section('content')


<div class="container">

    <div class="row">
        <div class="col-sm">
        </div>
        <div class="col-sm-6">
            <h1 class="title is-spaced mt-4">Suggest songs</h1>
            <p>&nbsp;</p>
            @php if (!empty($submitted_songs)) { @endphp
            <h4 class="subtitle">
                These are the songs you've suggested so far:
            </h4>
            <p>&nbsp;</p>
            <table class="table table-striped">
            <tr>
                <th>Artist</th>
                <th>Song</th>
                <th>&nbsp;</th>
            </tr>
            @php foreach ($submitted_songs as $song) { @endphp
            <tr>
                <td>@php echo $song->artist @endphp</td>
                <td>@php echo $song->song @endphp</td>
                <td>
                <form method="POST" action="/music/delete">
                    {{ csrf_field() }}
                    <input id="id" name="id" value="@php echo $song->id; @endphp" hidden>
                    <button type="submit" class="btn btn-danger float-right"><i class="far fa-minus-square"></i></button>
                </form>
                </td>
            </tr>
            @php } @endphp
            </table>
            @php } else { @endphp
            <p>Looks like you haven't suggested any songs yet!</p>
            @php } @endphp
        </div>
        <div class="col-sm">
        </div>
    </div>

    <div class="row">
        <div class="col-sm">
        </div>
        <div class="col-sm-6">
                <p>&nbsp;</p>
                <h4 class="subtitle">
                    Feel free to suggest songs you'd like to hear our DJ play!
                </h4>
                <p>&nbsp;</p>
        <form class="form-horizontal" method="POST" action="/music/new">
            {{ csrf_field() }}
                <div class="form-group{{ $errors->has('artist') ? ' has-error' : '' }}">
            <label for="artist">Artist</label>
                    <input class="form-control form-control-lg" type="text" placeholder="Artist" id="artist" name="artist">
                @if ($errors->has('artist'))
                    <span class="help-block">
                        <strong>{{ $errors->first('artist') }}</strong>
                    </span>
                @endif
                </div>
                <div class="form-group{{ $errors->has('song') ? ' has-error' : '' }}">
            <label for="song">Song</label>
                    <input class="form-control form-control-lg" type="text" placeholder="Song" id="song" name="song">
                @if ($errors->has('song'))
                    <span class="help-block">
                        <strong>{{ $errors->first('song') }}</strong>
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
