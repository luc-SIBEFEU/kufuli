@extends('layouts.client')
@section('title', 'Détail commande')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="mb-0">Commande #{{ $order->id }}</h2>
    @if($order->isArchived())
        <form action="{{ route('client.orders.unarchive', $order) }}" method="POST">
            @csrf @method('PATCH')
            <button class="btn btn-outline-secondary btn-sm">Restaurer la commande</button>
        </form>
    @else
        <form action="{{ route('client.orders.archive', $order) }}" method="POST">
            @csrf @method('PATCH')
            <button class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-box-archive"></i> Archiver</button>
        </form>
    @endif
</div>

<div class="card shadow-sm p-4">
    <h6 class="mb-3">Articles commandés</h6>
    <div class="table-responsive mb-4">
        <table class="table table-sm">
            <thead><tr><th>Produit</th><th>Forfait</th><th>Qté</th><th>Sous-total</th></tr></thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product->nom }}</td>
                        <td>{{ $item->forfait === 'achat_installation' ? 'Achat + installation' : 'Achat seul' }}</td>
                        <td>{{ $item->quantite }}</td>
                        <td>{{ number_format($item->sous_total, 0, ',', ' ') }} FCFA</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p><strong>Livraison :</strong> {{ $order->ville }}, {{ $order->quartier }}
        @if($order->latitude && $order->longitude)
            — <a href="https://www.google.com/maps?q={{ $order->latitude }},{{ $order->longitude }}" target="_blank">Voir sur Google Maps</a>
        @endif
    </p>
    <p><strong>Montant total :</strong> {{ number_format($order->montant_total, 0, ',', ' ') }} FCFA</p>
    <p><strong>Mode de paiement :</strong> {{ $order->mode_paiement === 'en_ligne' ? 'Paiement en ligne (Aangaraa Pay)' : 'Sur place / au siège' }}</p>
    <p><strong>Statut commande :</strong> {{ $order->statut }}</p>
    @if($order->mode_paiement === 'en_ligne')
    <p><strong>Reference de la transaction :</strong>{{ $order->reference_transaction }}</p>
    @endif
    <p><strong>Statut paiement :</strong> {{ $order->statut_paiement }}</p>
    @if($order->mode_paiement === 'en_ligne' && $order->statut_paiement !== 'paye')
        <a href="{{ route('client.orders.pay', $order) }}" class="btn btn-kufuli">Payer maintenant</a>
    @endif
</div>
@endsection
