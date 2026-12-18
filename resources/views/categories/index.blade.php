@extends('layouts.app')

@section('content')
    <h1 class="h3">Categories</h1>
    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>Nom</th>
            <th>Productes</th>
        </tr>
        </thead>
        <tbody>
    @foreach ($categories as $categoria)
        <tr>
            <td>{{ $categoria->nom }}</td>
            <td>{{ $categoria->productes_count }}</td>
        </tr>
    @endforeach
@endsection
