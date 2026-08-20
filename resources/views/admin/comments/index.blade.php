@extends('layouts.admin')
@section('title', 'Commentaires')

@section('content')
<h2 class="mb-4">Gestion des commentaires</h2>
<table class="table table-bordered bg-white shadow-sm">
    <thead class="table-light"><tr><th>Produit</th><th>Client</th><th>Email</th><th>Message</th><th>Statut</th><th>Actions</th></tr></thead>
    <tbody>
        @forelse($comments as $c)
            <tr>
                <td>{{ $c->product->nom }}</td>
                <td>{{ $c->client }}</td>
                <td>{{ $c->email }}</td>
                <td>{{ Str::limit($c->message, 60) }}</td>
                <td><span class="badge {{ $c->valide ? 'bg-success' : 'bg-secondary' }}">{{ $c->valide ? 'Visible' : 'Masqué' }}</span></td>
                <td>
                    <form action="{{ route('admin.comments.toggle', $c) }}" method="POST" class="d-inline">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-secondary">{{ $c->valide ? 'Masquer' : 'Afficher' }}</button>
                    </form>
                    <form action="{{ route('admin.comments.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce commentaire ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Aucun commentaire.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $comments->links() }}
@endsection
