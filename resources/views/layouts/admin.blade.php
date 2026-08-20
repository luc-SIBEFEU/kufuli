<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Administration') — Kufuli</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --kufuli-blue: #0e3a4c;
            --kufuli-blue-deep: #082530;
            --kufuli-cyan: #29b6e8;
            --kufuli-cyan-soft: #e4f6fd;
            --kufuli-ink: #14262d;
            --radius: 16px;
        }
        * { box-sizing: border-box; }
        body { background: linear-gradient(180deg, #f4f6f9 0%, #e9f2f8 100%); font-family: 'Inter', sans-serif; color: var(--kufuli-ink); margin:0; }
        h1, h2, h3, h4, .navbar-brand { font-family: 'Space Grotesk', sans-serif; }
        .sidebar { min-height: 100vh; background: linear-gradient(180deg, var(--kufuli-blue), var(--kufuli-blue-deep)); padding-top: 1.2rem; }
        .sidebar a { color: #cfe8f3; display: flex; align-items: center; gap: .75rem; padding: .9rem 1.1rem; text-decoration: none; border-radius: 12px; margin: 0 .75rem .35rem; transition: background .2s ease, transform .2s ease; }
        .sidebar a:hover, .sidebar a.active { background: rgba(41,182,232,.18); color: #fff; transform: translateX(2px); }
        .sidebar .brand { text-align: center; margin-bottom: 1.2rem; }
        .sidebar .brand img { height: 62px; border-radius: 14px; background: #fff; padding: .35rem; }
        .sidebar .logout-btn { margin: 0 .75rem; }
        .sidebar-toggle { display: none; }
        .admin-shell { display: flex; min-height: 100vh; }
        .content-area { flex: 1; padding: 1.8rem 2rem; }
        .content-top { display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.4rem; }
        .content-top h1 { margin: 0; font-size: 1.8rem; }
        .card { border-radius: var(--radius); border: 1px solid rgba(14,58,76,.08); background: #fff; box-shadow: 0 14px 30px rgba(14,58,76,.06); }
        .card .card-body { padding: 1.5rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; }
        .stat-card { border-radius: var(--radius); background: linear-gradient(180deg, #fff, #f7fbff); border: 1px solid rgba(14,58,76,.08); padding: 1.3rem; }
        .stat-card small { color: #6b7d8a; }
        .stat-card h3 { margin: .5rem 0 0; }
        .badge-statut-en_attente { background: #ffc107; color: #1f1a0a; }
        .badge-statut-livre { background: #0dcaf0; color: #0f3b4b; }
        .badge-statut-installe { background: #198754; color: #fff; }
        .card table { border-radius: var(--radius); overflow: hidden; }
        .card table thead { background: #f8fbff; }
        .card table td,
        .card table th { vertical-align: middle; }
        .form-control, .form-select { border-radius: 12px; }
        .btn-kufuli { background: var(--kufuli-cyan); border: none; color: #fff; border-radius: 999px; padding: .65rem 1.2rem; font-weight: 700; }
        .btn-kufuli:hover { background: var(--kufuli-blue); }
        .sidebar-backdrop { display: none; }
        @media (max-width: 991px) {
            .admin-shell { flex-direction: column; }
            .sidebar { position: fixed; top: 0; left: -100%; width: 280px; max-width: 80%; height: 100vh; z-index: 1050; transition: left .25s ease; box-shadow: 0 18px 48px rgba(0,0,0,.18); }
            .sidebar.open { left: 0; }
            .sidebar-backdrop { display: block; position: fixed; inset: 0; background: rgba(8,37,48,.7); z-index: 1040; opacity: 0; pointer-events: none; transition: opacity .2s ease; }
            .sidebar-backdrop.show { opacity: 1; pointer-events: auto; }
            .content-area { padding: 1.2rem; }
            .sidebar-toggle { display: inline-flex; margin: 0 1rem 1rem; }
        }
    </style>
</head>
<body>
<div class="admin-shell">
    <div class="d-flex justify-content-between align-items-center px-3 d-md-none">
        <button id="sidebarToggle" class="btn btn-kufuli btn-sm sidebar-toggle"><i class="fa-solid fa-bars"></i> Menu</button>
        <span class="text-muted small">Administration Kufuli</span>
    </div>
    <div id="adminSidebar" class="sidebar p-0">
        <div class="brand">
            <img src="{{ asset('assets/img/logo-kufuli.jpeg') }}" alt="Kufuli">
        </div>
        <a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge"></i> Tableau de bord</a>
        <a href="{{ route('admin.products.index') }}"><i class="fa-solid fa-box"></i> Produits</a>
        <a href="{{ route('admin.events.index') }}"><i class="fa-solid fa-calendar"></i> Événements</a>
        <a href="{{ route('admin.comments.index') }}"><i class="fa-solid fa-comments"></i> Commentaires</a>
        <a href="{{ route('admin.orders.index') }}"><i class="fa-solid fa-cart-shopping"></i> Commandes</a>
        <a href="{{ route('admin.clients.index') }}"><i class="fa-solid fa-users"></i> Clients</a>
        <a href="{{ route('home') }}" target="_blank"><i class="fa-solid fa-globe"></i> Voir le site</a>
        <form action="{{ route('logout') }}" method="POST" class="px-3 mt-3 logout-btn">
            @csrf
            <button class="btn btn-kufuli btn-sm w-100">Déconnexion</button>
        </form>
    </div>
    <div id="sidebarBackdrop" class="sidebar-backdrop"></div>
    <div class="content-area">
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
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('adminSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        if (toggle && sidebar && backdrop) {
            const closeSidebar = () => {
                sidebar.classList.remove('open');
                backdrop.classList.remove('show');
            };
            toggle.addEventListener('click', function () {
                sidebar.classList.toggle('open');
                backdrop.classList.toggle('show');
            });
            backdrop.addEventListener('click', closeSidebar);
        }
    });
</script>
@stack('scripts')
</body>
</html>
