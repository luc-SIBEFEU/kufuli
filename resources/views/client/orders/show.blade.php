@extends('layouts.client')
@section('title', 'Détail commande')

@section('content')
<h2 class="mb-4">Commande #{{ $order->id }}</h2>
<div class="card shadow-sm p-4">
    <p><strong>Produit :</strong> {{ $order->product->nom }}</p>
    <p><strong>Quantité :</strong> {{ $order->quantite }}</p>
    <p><strong>Forfait :</strong> {{ $order->forfait === 'achat_installation' ? 'Achat + installation' : 'Achat seul' }}</p>
    <p><strong>Livraison :</strong> {{ $order->ville }}, {{ $order->quartier }}
        @if($order->latitude && $order->longitude)
            — <a href="https://www.google.com/maps?q={{ $order->latitude }},{{ $order->longitude }}" target="_blank">Voir sur Google Maps</a>
        @endif
    </p>
    <p><strong>Montant total :</strong> {{ number_format($order->montant_total, 0, ',', ' ') }} FCFA</p>
    <p><strong>Mode de paiement :</strong> {{ $order->mode_paiement === 'en_ligne' ? 'Paiement en ligne (Aangaraa Pay)' : 'Sur place / au siège' }}</p>
    <p><strong>Statut commande :</strong> {{ $order->statut }}</p>
    <p><strong>Statut paiement :</strong> {{ $order->statut_paiement }}</p>
    @if($order->mode_paiement === 'en_ligne' && $order->statut_paiement !== 'paye')
        <a href="{{ route('client.orders.pay', $order) }}" class="btn btn-kufuli">Payer maintenant</a>
    @endif
</div>
@endsection
