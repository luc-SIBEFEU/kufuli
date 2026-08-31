@extends('layouts.admin')
@section('title', 'Tableau de bord')

@section('content')
<h2 class="mb-4">Tableau de bord</h2>
<div class="stats-grid mb-4">
    <div class="stat-card">
        <small>Produits</small>
        <h3>{{ $stats['produits'] }}</h3>
    </div>
    <div class="stat-card">
        <small>Événements</small>
        <h3>{{ $stats['evenements'] }}</h3>
    </div>
    <div class="stat-card">
        <small>Clients</small>
        <h3>{{ $stats['clients'] }}</h3>
    </div>
    <div class="stat-card">
        <small>Commentaires</small>
        <h3>{{ $stats['commentaires'] }}</h3>
    </div>
    <div class="stat-card">
        <small>Commandes en attente</small>
        <h3>{{ $stats['commandes_en_attente'] }}</h3>
    </div>
    <div class="stat-card">
        <small>Total commandes</small>
        <h3>{{ $stats['commandes_total'] }}</h3>
    </div>
    <div class="stat-card">
        <small>Chiffre d'affaires encaissé</small>
        <h3>{{ number_format($stats['chiffre_affaires'], 0, ',', ' ') }} FCFA</h3>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div>
                    <small class="text-muted">Revenu</small>
                    <h5 class="mb-0">Revenu hebdomadaire</h5>
                </div>
                <div class="text-muted small">Derniers 7 jours</div>
            </div>
            <div style="height:300px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div>
                    <small class="text-muted">Répartition</small>
                    <h5 class="mb-0">Statut des commandes</h5>
                </div>
                <div class="text-muted small">Actuel</div>
            </div>
            <div style="height:260px;">
                <canvas id="ordersPie"></canvas>
            </div>
        </div>
    </div>
</div>

<h4>Dernières commandes</h4>
<table class="table table-bordered bg-white shadow-sm">
    <thead class="table-light"><tr><th>Client</th><th>Articles</th><th>Montant</th><th>Statut</th><th>Date</th></tr></thead>
    <tbody>
        @forelse($dernieres_commandes as $cmd)
            <tr>
                <td>{{ $cmd->user->name }}</td>
                <td>{{ $cmd->items->pluck('product.nom')->implode(', ') }}</td>
                <td>{{ number_format($cmd->montant_total, 0, ',', ' ') }} FCFA</td>
                <td><span class="badge badge-statut-{{ $cmd->statut }}">{{ $cmd->statut }}</span></td>
                <td>{{ $cmd->created_at->format('d/m/Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">Aucune commande.</td></tr>
        @endforelse
    </tbody>
</table>
@push('scripts')
<script>
    (function(){
        // Use server-provided arrays (generated in DashboardController)
        const labels = @json($revenue_labels ?? []);
        const revenue = @json($revenue_values ?? []);

        const pending = Number(@json($order_status_counts['en_attente'] ?? 0));
        const delivered = Number(@json($order_status_counts['livre'] ?? 0));
        const installed = Number(@json($order_status_counts['installe'] ?? 0));

        const ctx = document.getElementById('revenueChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Revenu (FCFA)',
                        data: revenue,
                        borderColor: 'rgba(41,182,232,0.95)',
                        backgroundColor: 'rgba(41,182,232,0.12)',
                        tension: 0.35,
                        pointRadius: 4,
                        pointBackgroundColor: 'rgba(14,58,76,0.9)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        const pieCtx = document.getElementById('ordersPie');
        if (pieCtx) {
            new Chart(pieCtx, {
                type: 'doughnut',
                data: {
                    labels: ['En attente','Livré','Installe'],
                    datasets: [{ data: [pending, delivered, installed], backgroundColor: ['#ffc107','#0dcaf0','#198754'] }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
            });
        }
    })();
</script>
@endpush
@endsection
