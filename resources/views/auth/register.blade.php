@extends('layouts.app')
@section('title', 'Créer un compte')

@section('content')
<div class="container py-5" style="max-width:500px;">
    <div class="text-center mb-4">
        <img src="{{ asset('assets/img/logo-kufuli.jpeg') }}" height="70">
    </div>
    <h2 class="text-center mb-4">Créer un compte client</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nom complet</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Téléphone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Domicile</label>
            <input type="text" name="domicile" class="form-control" value="{{ old('domicile') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button class="btn btn-kufuli w-100">Créer mon compte</button>
    </form>
    <p class="text-center mt-3">Déjà inscrit ? <a href="{{ route('login') }}">Connectez-vous</a></p>
</div>
@endsection
