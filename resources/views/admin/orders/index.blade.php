@extends('layouts.admin')
@section('title', 'Commandes')

@section('content')
<h2 class="mb-4">Gestion des commandes</h2>

<form method="GET" class="mb-3 d-flex gap-2 flex-wrap">
    <select name="statut" class="form-select" style="max-width:220px;" onchange="this.form.submit()">
        <option value="">Tous les statuts de livraison</option>
        <option value="en_attente" {{ request('statut') === 'en_attente' ? 'selected' : '' }}>En attente</option>
        <option value="livre" {{ request('statut') === 'livre' ? 'selected' : '' }}>Livré</option>
        <option value="installe" {{ request('statut') === 'installe' ? 'selected' : '' }}>Installé</option>
    </select>
    <select name="statut_paiement" class="form-select" style="max-width:220px;" onchange="this.form.submit()">
        <option value="">Tous les statuts de paiement</option>
        <option value="en_attente" {{ request('statut_paiement') === 'en_attente' ? 'selected' : '' }}>Paiement en attente</option>
        <option value="paye" {{ request('statut_paiement') === 'paye' ? 'selected' : '' }}>Payé</option>
        <option value="echoue" {{ request('statut_paiement') === 'echoue' ? 'selected' : '' }}>Échoué</option>
    </select>
</form>

<div class="table-responsive">
<table class="table table-bordered bg-white shadow-sm">
    <thead class="table-light">
        <tr>
            <th>Client</th><th>Tél</th><th>Articles</th>
            <th>Localisation</th><th>Montant</th><th>Paiement</th><th>Statut livraison</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($commandes as $cmd)
            <tr>
                <td>{{ $cmd->user->name }}<br><small class="text-muted">{{ $cmd->user->email }}</small></td>
                <td>{{ $cmd->user->phone }}</td>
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
                        <br>
                        <a href="https://www.google.com/maps?q={{ $cmd->latitude }},{{ $cmd->longitude }}" target="_blank" class="small">
                            <i class="fa-solid fa-map-location-dot"></i> Voir sur la carte
                        </a>
                    @endif
                </td>
                <td>{{ number_format($cmd->montant_total, 0, ',', ' ') }} FCFA</td>
                <td>
                    <span class="badge {{ $cmd->mode_paiement === 'en_ligne' ? 'bg-info text-dark' : 'bg-secondary' }}">
                        {{ $cmd->mode_paiement === 'en_ligne' ? 'En ligne' : 'Sur place' }}
                    </span>
                    <br>
                    <span class="badge mt-1 {{ ['en_attente' => 'bg-warning text-dark', 'paye' => 'bg-success', 'echoue' => 'bg-danger'][$cmd->statut_paiement] }}">
                        {{ ['en_attente' => 'En attente', 'paye' => 'Payé', 'echoue' => 'Échoué'][$cmd->statut_paiement] }}
                    </span>
                </td>
                <td><span class="badge badge-statut-{{ $cmd->statut }}">{{ $cmd->statut }}</span></td>
                <td>
                    <form action="{{ route('admin.orders.updateStatus', $cmd) }}" method="POST" class="d-flex gap-1">
                        @csrf @method('PATCH')
                        <select name="statut" class="form-select form-select-sm">
                            <option value="en_attente" {{ $cmd->statut === 'en_attente' ? 'selected' : '' }}>En attente</option>
                            <option value="livre" {{ $cmd->statut === 'livre' ? 'selected' : '' }}>Livré</option>
                            <option value="installe" {{ $cmd->statut === 'installe' ? 'selected' : '' }}>Installé</option>
                        </select>
                        <button class="btn btn-sm btn-kufuli">OK</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted">Aucune commande.</td></tr>
        @endforelse
    </tbody>
</table>
</div>
{{ $commandes->links() }}
@endsection
