@extends('layouts.app')
@section('title', 'Actualités')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Actualités & Événements</h1>
    <div class="row g-4">
        @forelse($events as $event)
            <div class="col-md-4">
                <div class="card h-100 card-event shadow-sm">
                    <img src="{{ $event->image ? asset('storage/'.$event->image) : 'https://placehold.co/400x300?text=Kufuli+News' }}" class="card-img-top">
                    <div class="card-body">
                        <h5>{{ $event->nom }}</h5>
                        <p class="small text-muted">{{ $event->date_evenement->format('d M Y') }}</p>
                        <p class="small">{{ Str::limit(strip_tags($event->description), 90) }}</p>
                        <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-dark">Lire plus...</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Aucune actualité pour le moment.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $events->links() }}</div>
</div>
@endsection
