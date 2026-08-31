@extends('layouts.client')
@section('title', 'Mes commandes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="mb-0">Mes commandes</h2>
    <a href="{{ route('products.index') }}" class="btn btn-kufuli">+ Nouvelle commande</a>
</div>

<ul class="nav nav-pills mb-4">
    <li class="nav-item">
        <a class="nav-link {{ ! $ongletArchive ? 'active btn-kufuli text-white' : '' }}" href="{{ route('client.orders.index') }}">
            Actives
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $ongletArchive ? 'active btn-kufuli text-white' : '' }}" href="{{ route('client.orders.index', ['archive' => 1]) }}">
            <i class="fa-solid fa-box-archive"></i> Archivées
        </a>
    </li>
</ul>

<div class="table-responsive">
<table class="table table-bordered bg-white shadow-sm align-middle">
    <thead class="table-light">
        <tr>
            <th>Articles</th><th>Livraison</th>
            <th>Montant</th><th>Paiement</th><th>Statut</th><th>Date</th><th></th>
        </tr>
    </thead>
    <tbody>
        @forelse($commandes as $cmd)
            <tr>
                <td>
                    @foreach($cmd->items as $item)
                        <div class="small">{{ $item->product->nom }} × {{ $item->quantite }}
                            <span class="text-muted">({{ $item->forfait === 'achat_installation' ? 'avec installation' : 'achat seul' }})</span>
                        </div>
                    @endforeach
                </td>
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
                    <span>
                        {{ ['en_attente' => 'En attente', 'livre' => 'Livré', 'installe' => 'Installé'][$cmd->statut] }}
                    </span>
                </td>
                <td>{{ $cmd->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('client.orders.show', $cmd) }}" class="btn btn-sm btn-outline-secondary mb-1">Détail</a>
                    @if($cmd->isArchived())
                        <form action="{{ route('client.orders.unarchive', $cmd) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-secondary w-100">Restaurer</button>
                        </form>
                    @else
                        <form action="{{ route('client.orders.archive', $cmd) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-secondary w-100"><i class="fa-solid fa-box-archive"></i> Archiver</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">
                {{ $ongletArchive ? 'Aucune commande archivée.' : 'Aucune commande pour le moment.' }}
            </td></tr>
        @endforelse
    </tbody>
</table>
</div>
{{ $commandes->links() }}
@endsection
