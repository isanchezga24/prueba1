@extends('layout')

@section('content')
<div class="card">
    <div class="card-header">
        Current Cars
        <a href="{{ route('autoa.advanced') }}" class="btn btn-sm btn-info float-end">Advanced Search</a>
    </div> 
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Plate</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Owner</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @each('auto_row', $autos, 'auto')
            </tbody>
        </table>
    </div>
</div>
@endsection