@extends('layouts.client')
@section('title', 'Mes commandes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Mes commandes</h2>
    <a href="{{ route('client.orders.create') }}" class="btn btn-kufuli">+ Nouvelle commande</a>
</div>

<div class="table-responsive">
<table class="table table-bordered bg-white shadow-sm">
    <thead class="table-light">
        <tr>
            <th>Produit</th><th>Qté</th><th>Forfait</th><th>Livraison</th>
            <th>Montant</th><th>Paiement</th><th>Statut</th><th>Date</th>
        </tr>
    </thead>
    <tbody>
        @forelse($commandes as $cmd)
            <tr>
                <td>{{ $cmd->product->nom }}</td>
                <td>{{ $cmd->quantite }}</td>
                <td>{{ $cmd->forfait === 'achat_installation' ? 'Achat + installation' : 'Achat seul' }}</td>
                <td>
                    {{ $cmd->ville }}, {{ $cmd->quartier }}
                    @if($cmd->latitude && $cmd->longitude)
                        <br><a href="https://www.google.com/maps?q={{ $cmd->latitude }},{{ $cmd->longitude }}" target="_blank" class="small">Voir sur la carte</a>
                    @endif
                </td>
                <td>{{ number_format($cmd->montant_total, 0, ',', ' ') }} FCFA</td>
                <td>
                    <span class="badge {{ $cmd->statut_paiement === 'paye' ? 'bg-success' : 'bg-warning text-dark' }}">
                        {{ $cmd->statut_paiement === 'paye' ? 'Payé' : 'En attente' }}
                    </span>
                    @if($cmd->mode_paiement === 'en_ligne' && $cmd->statut_paiement !== 'paye')
                        <a href="{{ route('client.orders.pay', $cmd) }}" class="d-block small">Payer maintenant</a>
                    @endif
                </td>
                <td>
                    <span> {{-- class="badge badge-statut-{{ $cmd->statut }}"> --}}
                        {{ ['en_attente' => 'En attente', 'livre' => 'Livré', 'installe' => 'Installé'][$cmd->statut] }}
                    </span>
                </td>
                <td>{{ $cmd->created_at->format('d/m/Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted">Aucune commande pour le moment.</td></tr>
        @endforelse
    </tbody>
</table>
</div>
{{ $commandes->links() }}
@endsection
