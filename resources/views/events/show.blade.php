@extends('layouts.app')
@section('title', $event->nom)

@section('content')
<div class="container py-5">
    <a href="{{ route('events.index') }}" class="btn btn-sm btn-outline-secondary mb-3">&larr; Retour aux actualités</a>
    <img src="{{ $event->image ? asset('storage/'.$event->image) : 'https://placehold.co/900x400?text=Kufuli+News' }}" class="img-fluid rounded mb-4">
    <h1>{{ $event->nom }}</h1>
    <p class="text-muted">{{ $event->date_evenement->format('d F Y') }}</p>
            <p class="lead rich-content" style=" text-align: justify;">{!! $event->description !!}</p>
</div>
@endsection

