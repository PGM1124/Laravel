@extends('layouts.app')

@section('content')
    <h1 class="h3">Productes</h1>

    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>SKU</th>
            <th>Nom</th>
            <th>Plataforma</th>
            <th>Categories</th>
            <th class="text-end">Preu</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($productes as $producte)
            <tr>
                <td>{{ $producte->sku }}</td>
                <td>{{ $producte->nom }}</td>
                <td>{{ $producte->plataforma->value }}</td>
                <td>{{ $producte->categoria?->nom ?? '—' }}</td>
                <td class="text-end">{{ number_format($producte->preu_venda, 2, ',', '.') }} €</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-muted">No hi ha cap producte.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
