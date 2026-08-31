<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Mon espace') — Kufuli</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --kufuli-blue: #0e3a4c; --kufuli-cyan: #29b6e8; --kufuli-ink: #14262d; --kufuli-bg: #f6f9fb; --radius: 16px; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(180deg, #f8fbfd 0%, #eef4f8 100%); color: var(--kufuli-ink); min-height: 100vh; }
        h1, h2, h3, h4, .navbar-brand { font-family: 'Space Grotesk', sans-serif; }
        .navbar { background: #fff; border-bottom: 1px solid rgba(14,58,76,.1); }
        .navbar-brand img { height: 44px; }
        .btn-kufuli { background: var(--kufuli-cyan); border: none; color: #fff; border-radius: 999px; font-weight: 700; padding: .65rem 1.1rem; transition: transform .15s ease; }
        .btn-kufuli:hover, .btn-kufuli:focus { background: var(--kufuli-blue); transform: translateY(-1px); }
        .btn-outline-secondary { border-radius: 999px; font-weight: 600; }
        .card { border-radius: var(--radius); border: 1px solid rgba(14,58,76,.08); box-shadow: 0 12px 28px rgba(14,58,76,.06); }
        .profile-header { background: #fff; border-radius: var(--radius); box-shadow: 0 16px 36px rgba(14,58,76,.06); padding: 1.6rem; margin-bottom: 1.5rem; }
        .profile-header h2 { margin-bottom: .75rem; }
        .container { max-width: 1120px; }
        @media (max-width: 767px) {
            .navbar .btn { margin-top: .5rem; width: 100%; }
            .profile-header { padding: 1.2rem; }
            .container { padding-left: 1rem; padding-right: 1rem; }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-light bg-white shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('assets/img/logo-kufuli.jpeg') }}" height="42">
        </a>
        <div class="d-flex flex-wrap justify-content-end gap-2">
            <a href="{{ route('client.profile') }}" class="btn btn-sm btn-outline-secondary">Mon profil</a>
            <a href="{{ route('client.orders.index') }}" class="btn btn-sm btn-outline-secondary">Mes commandes</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-sm btn-kufuli">Déconnexion</button>
            </form>
        </div>
    </div>
</nav>
<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
