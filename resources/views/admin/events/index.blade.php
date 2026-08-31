@extends('layouts.admin')
@section('title', 'Événements')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h2>Événements</h2>
    <a href="{{ route('admin.events.create') }}" class="btn btn-kufuli">+ Ajouter un événement</a>
</div>
<table class="table table-bordered bg-white shadow-sm">
    <thead class="table-light"><tr><th>Nom</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
        @forelse($events as $e)
            <tr>
                <td>{{ $e->nom }}</td>
                <td>{{ $e->date_evenement->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('admin.events.edit', $e) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                    <form action="{{ route('admin.events.destroy', $e) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cet événement ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="text-center text-muted">Aucun événement.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $events->links() }}
@endsection
