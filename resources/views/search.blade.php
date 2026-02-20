@extends('layout')

@section('content')
<h1>Bilatu Autoa</h1>
<form action="{{ route('autoa.search') }}" method="GET" class="mb-4">
    <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Sartu Matrikula...">
        <button class="btn btn-primary" type="submit">Bilatu</button>
    </div>
</form>

@if(isset($autos))
    <h3>Resultados:</h3>
    <table class="table">
        @each('auto_row', $autos, 'auto')
    </table>
@endif
@endsection