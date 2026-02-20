@extends('layout')

@section('content')
<div class="card">
    <div class="card-header">New Car</div> 
    <div class="card-body">
        <form action="{{ route('autoa.store') }}" method="POST">
            @csrf
            <h4>Car Details</h4>
            <div class="mb-3">
                <label>Plate</label>
                <input type="text" name="plaka" class="form-control">
            </div>
            <div class="mb-3">
                <label>Brand</label>
                <input type="text" name="marka" class="form-control">
            </div>
            <div class="mb-3">
                <label>Model</label>
                <input type="text" name="modeloa" class="form-control">
            </div>

            <hr>
            <h4>User Details</h4>
            
            <div class="mb-3">
                <label>Select Existing User</label>
                <select name="existing_user_id" class="form-control">
                    <option value="">-- Create New User --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->izena }} {{ $user->abizena }}</option>
                    @endforeach
                </select>
            </div>

            <div class="p-3 border bg-light">
                <p>Or create a new one:</p>
                <div class="mb-2">
                    <label>Izena (Name)</label>
                    <input type="text" name="new_izena" class="form-control">
                </div>
                <div class="mb-2">
                    <label>Abizena (Surname)</label>
                    <input type="text" name="new_abizena" class="form-control">
                </div>
                <div class="mb-2">
                    <label>Posta Elektronikoa (Email)</label>
                    <input type="email" name="new_posta" class="form-control">
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">+ Add Car & User</button> 
        </form>
    </div>
</div>
@endsection