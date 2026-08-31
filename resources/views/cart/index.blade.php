@extends('layouts.app')
@section('title', 'Mon panier')

@section('content')
<div class="container py-5">
    <h1 class="mb-4"><i class="fa-solid fa-cart-shopping text-kufuli"></i> Mon panier</h1>

    @if($lignes->isEmpty())
        <div class="card p-5 text-center shadow-sm">
            <p class="text-muted mb-3">Votre panier est vide pour le moment.</p>
            <a href="{{ route('products.index') }}" class="btn btn-kufuli align-self-center">Découvrir nos produits</a>
        </div>
    @else
        <div class="table-responsive">
        <table class="table align-middle bg-white shadow-sm">
            <thead class="table-light">
                <tr>
                    <th>Produit</th><th>Forfait</th><th style="width:140px;">Quantité</th>
                    <th>Sous-total</th><th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($lignes as $ligne)
                    <tr>
                        <td class="d-flex align-items-center gap-3">
                            <img src="{{ $ligne['product']->image ? asset('storage/'.$ligne['product']->image) : 'https://placehold.co/80x60?text=Kufuli' }}"
                                 width="64" height="48" style="object-fit:cover;border-radius:8px;">
                            <div>
                                <div class="fw-semibold">{{ $ligne['product']->nom }}</div>
                                <div class="small text-muted">{{ number_format($ligne['product']->prix_unitaire, 0, ',', ' ') }} FCFA / unité</div>
                            </div>
                        </td>
                        <td>
                            <form action="{{ route('cart.update', $ligne['product']) }}" method="POST" class="d-flex align-items-center gap-2">
                                @csrf @method('PATCH')
                                <input type="hidden" name="quantite" value="{{ $ligne['quantite'] }}" class="qte-hidden">
                                <div class="form-check">
                                    <input type="checkbox" name="installation" value="1" class="form-check-input"
                                           {{ $ligne['forfait'] === 'achat_installation' ? 'checked' : '' }} onchange="this.form.submit()">
                                    <label class="form-check-label small">Installation incluse</label>
                                </div>
                            </form>
                        </td>
                        <td>
                            <form action="{{ route('cart.update', $ligne['product']) }}" method="POST" class="d-flex gap-1">
                                @csrf @method('PATCH')
                                <input type="hidden" name="installation" value="{{ $ligne['forfait'] === 'achat_installation' ? 1 : 0 }}">
                                <input type="number" name="quantite" value="{{ $ligne['quantite'] }}" min="1" class="form-control form-control-sm" style="width:70px;">
                                <button class="btn btn-sm btn-outline-secondary">OK</button>
                            </form>
                        </td>
                        <td class="fw-bold">{{ number_format($ligne['sous_total'], 0, ',', ' ') }} FCFA</td>
                        <td>
                            <form action="{{ route('cart.remove', $ligne['product']) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Retirer">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">
            <form action="{{ route('cart.clear') }}" method="POST">
                @csrf @method('DELETE')
                <button class="btn btn-outline-secondary btn-sm">Vider le panier</button>
            </form>

            <div class="text-end">
                <div class="h4 mb-3">Total : <span class="text-kufuli">{{ number_format($total, 0, ',', ' ') }} FCFA</span></div>
                @auth
                    <a href="{{ route('client.orders.create') }}" class="btn btn-kufuli btn-lg">Passer la commande</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-kufuli btn-lg">Se connecter pour commander</a>
                @endauth
            </div>
        </div>
    @endif
</div>
@endsection
