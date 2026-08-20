@extends('layouts.admin')
@section('title', "Modifier l'événement")

@section('content')
<h2 class="mb-4">Modifier : {{ $event->nom }}</h2>
<form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data" class="card shadow-sm p-4" style="max-width:700px;">
    @csrf @method('PUT')
    @include('admin.events._form', ['evenement' => $event])
    <button class="btn btn-kufuli">Mettre à jour</button>
</form>
@endsection
