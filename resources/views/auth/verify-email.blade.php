@extends('layouts.app')
@section('title', 'Confirmez votre email')

@section('content')
<div class="container py-5" style="max-width:560px;">
    <div class="text-center mb-4">
        <img src="{{ asset('assets/img/logo-kufuli.jpeg') }}" height="70">
    </div>

    <div class="card shadow-sm p-4 text-center">
        <i class="fa-solid fa-envelope-circle-check text-kufuli mb-3" style="font-size:2.5rem;"></i>
        <h2 class="mb-3">Confirmez votre adresse email</h2>
        <p class="text-muted">
            Nous avons envoyé un lien de confirmation à <strong>{{ auth()->user()->email }}</strong>.
            Cliquez sur ce lien pour activer votre compte et pouvoir passer commande.
        </p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="d-flex flex-column flex-sm-row justify-content-center gap-2 mt-3">
            <form action="{{ route('verification.resend') }}" method="POST">
                @csrf
                <button class="btn btn-kufuli w-100">Renvoyer l'email de confirmation</button>
            </form>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-secondary w-100">Se déconnecter</button>
            </form>
        </div>
    </div>
</div>
@endsection
