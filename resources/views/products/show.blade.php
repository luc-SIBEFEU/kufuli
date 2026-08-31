@extends('layouts.app')
@section('title', $product->nom)

@section('content')
<div class="container py-5">
    <div class="row g-5">
        <div class="col-md-6">
            <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/600x450?text=Kufuli' }}" class="img-fluid rounded shadow-sm">
        </div>
        <div class="col-md-6">
            <h1>{{ $product->nom }}</h1>
            <p class="text-muted">{{ $product->type }}</p>
            <div class="rich-content">{!! $product->description !!}</div>
            @if($product->fonctionnalites)
                <h6>Fonctionnalités</h6>
                <p class="text-muted">{!! $product->fonctionnalites !!}</p>
            @endif
            <h3 class="text-kufuli">{{ number_format($product->prix_unitaire, 0, ',', ' ') }} FCFA</h3>
            <p style="color:red;" class="small">{{ $product->prix_installation != 0 ? ('+'.number_format($product->prix_installation, 0, ',', ' ').' FCFA si installation incluse') : 'Installtion gratuite' }}</p>

            <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-3">
                @csrf
                <div class="row g-2 align-items-center mb-3">
                    <div class="col-auto">
                        <label class="form-label small mb-0">Quantité</label>
                        <input type="number" name="quantite" value="1" min="1" class="form-control" style="width:90px;">
                    </div>
                    <div class="col-auto">
                        <div class="form-check mt-4">
                            <input type="checkbox" name="installation" value="1" class="form-check-input" id="installation">
                            <label class="form-check-label" for="installation">Avec installation</label>
                        </div>
                    </div>
                </div>
                <button class="btn btn-kufuli btn-lg"><i class="fa-solid fa-cart-plus"></i> Ajouter au panier</button>
            </form>
        </div>
    </div>

    <hr class="my-5">

    <div class="row">
        <div class="col-md-7">
            <h4 class="mb-4">Commentaires ({{ $product->comments->count() }})</h4>
            @forelse($product->comments as $comment)
                <div class="border-bottom pb-3 mb-3">
                    <strong>{{ $comment->client }}</strong>
                    <span class="text-muted small"> — {{ $comment->created_at->format('d/m/Y') }}</span>
                    <p class="mb-0">{{ $comment->message }}</p>
                </div>
            @empty
                <p class="text-muted">Aucun commentaire pour le moment. Soyez le premier !</p>
            @endforelse
        </div>
        <div class="col-md-5">
            <h5>Laisser un commentaire</h5>
            <form action="{{ route('products.comments.store', $product) }}" method="POST">
                @csrf
                <div class="mb-2">
                    <input type="text" name="client" class="form-control" placeholder="Votre nom" value="{{ old('client') }}" required>
                </div>
                <div class="mb-2">
                    <input type="email" name="email" class="form-control" placeholder="Votre email" value="{{ old('email') }}" required>
                </div>
                <div class="mb-2">
                    <textarea name="message" class="form-control" rows="3" placeholder="Votre message" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-kufuli">Envoyer</button>
            </form>
        </div>
    </div>
</div>
@endsection
