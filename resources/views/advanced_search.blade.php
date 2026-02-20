@extends('layout')

@section('content')
<div class="card mb-4">
    <div class="card-header">Advanced Search</div>
    <div class="card-body">
        <form action="{{ route('autoa.advanced') }}" method="GET" class="row g-3">
            <div class="col-md-5">
                <label>Search by Date</label>
                <div class="input-group">
                    <input type="date" name="date" class="form-control">
                    <button type="submit" name="search_type" value="date" class="btn btn-primary">Search Date</button>
                </div>
            </div>
            <div class="col-md-1 text-center align-self-center">OR</div>
            <div class="col-md-6">
                <label>Search by User</label>
                <div class="input-group">
                    <select name="user_id" class="form-control">
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->izena }} {{ $u->abizena }}</option>
                        @endforeach
                    </select>
                    <button type="submit" name="search_type" value="user" class="btn btn-primary">Search User</button>
                </div>
            </div>
        </form>
    </div>
</div>

@if(count($autos) > 0)
<div class="card">
    <div class="card-header">Results</div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Plate</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Owner</th>
                </tr>
            </thead>
            <tbody>
                @foreach($autos as $auto)
                    <tr>
                        <td>{{ $auto->plaka }}</td>
                        <td>{{ $auto->marka }}</td>
                        <td>{{ $auto->modeloa }}</td>
                        <td>{{ $auto->user->izena }} {{ $auto->user->abizena }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection