@extends('layouts.admin')
@section('title', 'Clients')

@section('content')
<h2 class="mb-4">Gestion des clients</h2>
<table class="table table-bordered bg-white shadow-sm">
    <thead class="table-light"><tr><th>Nom</th><th>Email</th><th>Téléphone</th><th>Domicile</th><th>Statut</th><th>Action</th></tr></thead>
    <tbody>
        @forelse($clients as $c)
            <tr>
                <td>{{ $c->name }}</td>
                <td>{{ $c->email }}</td>
                <td>{{ $c->phone }}</td>
                <td>{{ $c->domicile }}</td>
                <td><span class="badge {{ $c->statut === 'actif' ? 'bg-success' : 'bg-danger' }}">{{ $c->statut }}</span></td>
                <td>
                    <form action="{{ route('admin.clients.toggleSuspend', $c) }}" method="POST" onsubmit="return confirm('Confirmer le changement de statut ?')">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm {{ $c->statut === 'actif' ? 'btn-outline-danger' : 'btn-outline-success' }}">
                            {{ $c->statut === 'actif' ? 'Suspendre' : 'Lever la suspension' }}
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Aucun client.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $clients->links() }}
@endsection
