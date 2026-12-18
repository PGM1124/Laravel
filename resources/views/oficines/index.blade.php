@extends('layouts.app')

@section('content')
    <h1 class="h3">Oficines</h1>

    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>Nom</th>
            <th>Empleats</th>
        </tr>
        </thead>
        <tbody>
@foreach ($oficines as $oficina)
    <tr>
        <td>{{ $oficina->nom }}</td>
        <td>{{ $oficina->empleats_count }}</td>
    </tr>
@endforeach
@endsection
