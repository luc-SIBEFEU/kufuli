@extends('layouts.app')
@section('title', 'Connexion')

@section('content')
<div class="container py-5" style="max-width:450px;">
    <div class="text-center mb-4">
        <img src="{{ asset('assets/img/logo-kufuli.jpeg') }}" height="70">
    </div>
    <h2 class="text-center mb-4">Connexion</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" name="remember" class="form-check-input" id="remember">
            <label class="form-check-label" for="remember">Se souvenir de moi</label>
        </div>
        <button class="btn btn-kufuli w-100">Se connecter</button>
    </form>
    <p class="text-center mt-3">Pas encore de compte ? <a href="{{ route('register') }}">Inscrivez-vous</a></p>
</div>
@endsection
