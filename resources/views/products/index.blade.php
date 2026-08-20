@extends('layouts.app')
@section('title', 'Nos Produits')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Nos serrures connectées</h1>
    <div class="row g-4">
        @forelse($produits as $produit)
            <div class="col-md-4">
                <div class="card h-100 card-produit shadow-sm">
                    <img src="{{ $produit->image ? asset('storage/'.$produit->image) : 'https://placehold.co/400x300?text=Kufuli' }}" class="card-img-top">
                    <div class="card-body d-flex flex-column">
                        <h5>{{ $produit->nom }}</h5>
                        <p class="text-muted small">{{ Str::limit($produit->description, 80) }}</p>
                        <p class="fw-bold text-kufuli mt-auto">{{ number_format($produit->prix_unitaire, 0, ',', ' ') }} FCFA</p>
                        <a href="{{ route('products.show', $produit) }}" class="btn btn-kufuli btn-sm">Voir le détail</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Aucun produit disponible.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $produits->links() }}</div>
</div>
@endsection
