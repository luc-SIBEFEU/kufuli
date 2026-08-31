<div class="row g-4">
    @forelse($produits as $produit)
        <div class="col-md-4">
            <div class="card h-100 card-produit shadow-sm">
                <img src="{{ $produit->image ? asset('storage/'.$produit->image) : 'https://placehold.co/400x300?text=Kufuli' }}" class="card-img-top">
                <div class="card-body d-flex flex-column">
                    @if($produit->type)
                        <span class="badge bg-light text-dark border mb-2 align-self-start">{{ $produit->type }}</span>
                    @endif
                    <h5>{{ $produit->nom }}</h5>
                    <p class="text-muted small">{{ Str::limit(strip_tags($produit->description), 80) }}</p>
                    <p class="fw-bold text-kufuli mt-auto">{{ number_format($produit->prix_unitaire, 0, ',', ' ') }} FCFA</p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('products.show', $produit) }}" class="btn btn-outline-secondary btn-sm flex-fill">Voir le détail</a>
                        <form action="{{ route('cart.add', $produit) }}" method="POST">
                            @csrf
                            <button class="btn btn-kufuli btn-sm" title="Ajouter au panier">
                                <i class="fa-solid fa-cart-plus"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <p class="text-muted text-center py-5">Aucun produit ne correspond à votre recherche.</p>
        </div>
    @endforelse
</div>
<div class="mt-4">{{ $produits->links() }}</div>
