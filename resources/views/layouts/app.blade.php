<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kufuli Smartlock')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --kufuli-blue: #0e3a4c;
            --kufuli-blue-deep: #082530;
            --kufuli-cyan: #29b6e8;
            --kufuli-cyan-dim: #e4f6fd;
            --kufuli-ink: #14262d;
            --kufuli-bg: #f6f9fb;
            --kufuli-surface: #ffffff;
            --radius: 18px;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', sans-serif;
            color: var(--kufuli-ink);
            background: radial-gradient(circle at top left, rgba(41,182,232,.08), transparent 28%), var(--kufuli-bg);
            min-height: 100vh;
        }
        h1, h2, h3, h4, h5, .navbar-brand, .display-5 {
            font-family: 'Space Grotesk', sans-serif;
            letter-spacing: -0.02em;
        }
        p, .lead, .card-text, .text-muted { line-height: 1.75; }

        /* ---------- Navigation ---------- */
        .navbar {
            background: rgba(255,255,255,.94);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(14,58,76,.08);
        }
        .navbar-brand img { height: 46px; }
        .nav-link { font-weight: 500; color: var(--kufuli-ink) !important; padding: .75rem 1rem; }
        .nav-link:hover { color: var(--kufuli-cyan) !important; }
        .navbar-toggler { border-color: rgba(14,58,76,.15); }

        /* ---------- Boutons ---------- */
        .btn-kufuli {
            background: var(--kufuli-cyan);
            border: none;
            color: #fff;
            border-radius: 999px;
            padding: .72rem 1.45rem;
            font-weight: 700;
            transition: transform .17s ease, background .17s ease, box-shadow .17s ease;
        }
        .btn-kufuli:hover,
        .btn-kufuli:focus { background: var(--kufuli-blue); color: #fff; transform: translateY(-1px); box-shadow: 0 18px 32px rgba(41,182,232,.16); }
        .btn-outline-dark,
        .btn-outline-secondary { border-radius: 999px; font-weight: 600; }
        .btn-outline-dark:hover,
        .btn-outline-secondary:hover { border-color: var(--kufuli-cyan); color: var(--kufuli-ink) !important; }

        .bg-kufuli { background: var(--kufuli-blue); }
        .text-kufuli { color: var(--kufuli-cyan); }

        /* ---------- Héros (motif signature) ---------- */
        .hero {
            position: relative;
            overflow: hidden;
            background: radial-gradient(circle at 15% 15%, rgba(41,182,232,.22), transparent 24%), linear-gradient(180deg, var(--kufuli-blue) 0%, var(--kufuli-blue-deep) 100%);
            color: #fff;
        }
        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.12) 1px, transparent 1px);
            background-size: 24px 24px;
            opacity: .55;
            pointer-events: none;
        }
        .hero-arc {
            position: absolute;
            right: -80px;
            top: 50%;
            transform: translateY(-50%);
            width: 460px;
            height: 460px;
            border-radius: 50%;
            border: 2px solid rgba(41,182,232,.3);
            border-top-color: var(--kufuli-cyan);
            border-right-color: rgba(41,182,232,.6);
            animation: spin 24s linear infinite;
            pointer-events: none;
        }
        @keyframes spin { to { transform: translateY(-50%) rotate(360deg); } }
        @media (prefers-reduced-motion: reduce) { .hero-arc { animation: none; } }
        .hero-content { position: relative; z-index: 1; }
        .hero .row { align-items: center; }
        .hero .display-5 { font-size: clamp(2.5rem, 4vw, 4.2rem); line-height: 1.05; }
        .hero .text-white-75 { color: rgba(255,255,255,.78) !important; }
        .hero .btn-outline-light { color: #fff; border-color: rgba(255,255,255,.55); }
        .hero .btn-outline-light:hover,
        .hero .btn-outline-light:focus { color: #082530; background: rgba(255,255,255,.92); border-color: rgba(255,255,255,.9); }
        .avatar-group { display: inline-flex; align-items: center; }
        .avatar-sm { width: 44px; height: 44px; object-fit: cover; border: 2px solid #fff; }
        .hero-image { max-width: 560px; margin: 0 auto; }
        .hero-main-image { display: block; width: 100%; height: auto; border-radius: 28px; }
        .hero-stats { position: absolute; bottom: -12px; left: 0; right: 0; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; padding: 0 1rem; }
        .hero-stat-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: rgba(255,255,255,.95);
            border-radius: 18px;
            padding: 1rem 1.15rem;
            box-shadow: 0 18px 48px rgba(0,0,0,.12);
        }
        .hero-stat-card-alt { background: rgba(14,58,76,.95); color: #fff; }
        .hero-stat-icon {
            min-width: 50px;
            min-height: 50px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            font-size: 1.2rem;
            box-shadow: 0 12px 24px rgba(14,58,76,.12);
        }
        .stat-label { font-size: .8rem; line-height: 1.4; color: inherit; opacity: .78; }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            font-size: .78rem;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: var(--kufuli-cyan);
            border: 1px solid rgba(41,182,232,.45);
            border-radius: 999px;
            padding: .35rem 1rem;
            margin-bottom: 1rem;
            background: rgba(255,255,255,.08);
        }

        /* ---------- Cartes ---------- */
        .card { border: 1px solid rgba(14,58,76,.08); border-radius: var(--radius); background: #fff; }
        .card-produit,
        .card-event,
        .card-feature { transition: transform .18s ease, box-shadow .18s ease; }
        .card-produit:hover,
        .card-event:hover,
        .card-feature:hover { transform: translateY(-3px); box-shadow: 0 18px 32px rgba(14,58,76,.08); }
        .card-produit img,
        .card-event img { height: 220px; object-fit: cover; border-radius: var(--radius) var(--radius) 0 0; }
        .card .card-body { padding: 1.5rem; }
        .card-title { margin-bottom: .8rem; }
        .card-text small { color: #607a8b; }
        .product-price { font-size: 1.25rem; font-weight: 700; }

        .section-features .feature-pill { display: inline-flex; align-items: center; gap: .75rem; background: rgba(41,182,232,.1); color: var(--kufuli-blue-deep); padding: .9rem 1rem; border-radius: 999px; font-weight: 600; margin-bottom: .75rem; }

        .footer-brand img { height: 42px; }
        footer { background: linear-gradient(180deg, var(--kufuli-blue-deep), #072028); color: #dfeaf1; }
        footer a { color: #cfe8f3; text-decoration: none; }
        footer a:hover { color: #fff; text-decoration: underline; }
        footer .footer-card { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.08); border-radius: 18px; padding: 1.8rem; }
        footer .footer-list li { margin-bottom: .85rem; }
        footer .footer-list li:last-child { margin-bottom: 0; }
        footer .footer-note { color: rgba(255,255,255,.72); }
        footer .social-pill { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,.12); color: #fff; transition: transform .2s ease, background .2s ease; }
        footer .social-pill:hover { transform: translateY(-2px); background: var(--kufuli-cyan); color: var(--kufuli-blue-deep); }

        .alert { border-radius: 14px; }
        .table { border-radius: 14px; overflow: hidden; }
        .img-fluid { border-radius: var(--radius); }

        /* ---------- Contenu formaté (descriptions produits / actualités) ---------- */
        .rich-content ul, .rich-content ol { padding-left: 1.4rem; margin-bottom: 1rem; }
        .rich-content blockquote { border-left: 3px solid var(--kufuli-cyan); padding-left: 1rem; color: #4c6572; font-style: italic; margin: 1rem 0; }
        .rich-content a { color: var(--kufuli-cyan); text-decoration: underline; }
        .rich-content h1, .rich-content h2, .rich-content h3, .rich-content h4 { margin-top: 1.2rem; }

        @media (max-width: 991px) {
            .hero { padding: 3.2rem 0; }
            .hero-content { padding: 0 1rem; }
            .navbar-nav { margin-top: 1rem; }
        }
        @media (max-width: 767px) {
            .card-produit img,
            .card-event img { height: 180px; }
            .container { padding-left: 1rem; padding-right: 1rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('assets/img/logo-kufuli.jpeg') }}" alt="Kufuli Smartlock">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">À propos</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Produits</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('events.index') }}">Actualités</a></li>
            </ul>
            <div class="d-flex gap-2 align-items-center">
                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary btn-sm position-relative">
                    <i class="fa-solid fa-cart-shopping"></i>
                    @if(\App\Support\Cart::count() > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem;">
                            {{ \App\Support\Cart::count() }}
                        </span>
                    @endif
                </a>
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('client.profile') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fa-solid fa-user"></i> {{ auth()->user()->name }}
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-kufuli btn-sm">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">Connexion</a>
                    <a href="{{ route('register') }}" class="btn btn-kufuli btn-sm">Créer un compte</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main>
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success">{{ session('success') }}</div>
        </div>
    @endif
    @yield('content')
</main>

<footer class="py-5 mt-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4">
                <div class="footer-card h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="{{ asset('assets/img/logo-kufuli.jpeg') }}" width="50" height="50" alt="Kufuli Smartlock">
                        <span class="h5 mb-0" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 700; font-size: 4rem;">Kufuli</span>
                    </div>
                    <p>Solutions de serrures connectées pour sécuriser les maisons, coworkings et locations saisonnières avec un design simple et fiable.</p>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <a href="#" class="social-pill"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-pill"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-pill"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Explorer</h5>
                <ul class="list-unstyled footer-list mt-3">
                    <li><a href="{{ route('home') }}">Accueil</a></li>
                    <li><a href="{{ route('products.index') }}">Nos produits</a></li>
                    <li><a href="{{ route('events.index') }}">Actualités</a></li>
                    <li><a href="{{ route('about') }}">À propos</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h5>Support</h5>
                <ul class="list-unstyled footer-list mt-3">
                    <li><a href="mailto:contact@pialoa-tech.com">Contactez-nous</a></li>
                    <li><a href="{{ route('login') }}">Espace client</a></li>
                    <li><a href="{{ route('register') }}">Créer un compte</a></li>
                </ul>
            </div>
            <!-- <div class="col-lg-3">
                <h5>Newsletter</h5>
                <p>Recevez les nouveautés et offres spéciales directement dans votre boîte mail.</p>
                <form class="row g-2 mt-2" action="#" method="POST">
                    <div class="col-8">
                        <input type="email" class="form-control form-control-sm rounded-pill" placeholder="Votre email">
                    </div>
                    <div class="col-4">
                        <button class="btn btn-kufuli btn-sm w-100">S'inscrire</button>
                    </div>
                </form>
            </div> -->
        </div>
        <div class="text-center border-top pt-3 mt-4 footer-note" style="border-color: rgba(255,255,255,.14) !important;">&copy; {{ date('Y') }} Kufuli — Pialoa Tech. Tous droits réservés.</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
