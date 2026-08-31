@extends('layouts.client')
@section('title', 'Paiement')

@section('content')
<h2 class="mb-4">Paiement de la commande #{{ $order->id }}</h2>

<div class="card shadow-sm p-4" style="max-width:550px;">
    <p><strong>Articles :</strong></p>
    <ul>
        @foreach($order->items as $item)
            <li>{{ $item->product->nom }} × {{ $item->quantite }}
                <span class="text-muted small">({{ $item->forfait === 'achat_installation' ? 'avec installation' : 'achat seul' }})</span>
            </li>
        @endforeach
    </ul>
    <p><strong>Montant à payer :</strong> <span class="fs-4 text-kufuli">{{ number_format($order->montant_total, 0, ',', ' ') }} FCFA</span></p>

    <form action="{{ route('client.orders.pay.submit', $order) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Opérateur Mobile Money</label>
            <select name="operateur" class="form-select" required>
                <option value="MTN_Cameroon">MTN Mobile Money</option>
                <option value="Orange_Cameroon">Orange Money</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Numéro de téléphone</label>
            <input type="text" name="telephone" class="form-control" placeholder="6XXXXXXXX" required>
        </div>
        <button class="btn btn-kufuli w-100">Payer via Aangaraa Pay</button>
    </form>
    <p class="small text-muted mt-3">Un pro-forma vous sera envoyé par email après confirmation.</p>
</div>
@endsection
