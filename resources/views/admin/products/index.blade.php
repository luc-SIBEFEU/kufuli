@extends('layouts.admin')
@section('title', 'Produits')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h2>Produits</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-kufuli">+ Ajouter un produit</a>
</div>
<table class="table table-bordered bg-white shadow-sm">
    <thead class="table-light">
        <tr>
            <th>Nom</th>
            <th>Type</th>
            <th>Prix unitaire</th>
            <th>Prix installation</th>
            <th>Actif</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($produits as $p)
            <tr>
                <td>{{ $p->nom }}</td>
                <td>{{ $p->type }}</td>
                <td>{{ number_format($p->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                <td>{{ number_format($p->prix_installation, 0, ',', ' ') }} FCFA</td>
                <td>{{ $p->actif ? 'Oui' : 'Non' }}</td>
                <td>
                    <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                    <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce produit ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Aucun produit.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $produits->links() }}
@endsection
