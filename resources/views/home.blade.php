@extends('layouts.app')
@section('title', 'Accueil')

@section('content')
<div class="hero py-5">
    <div class="hero-arc"></div>
    <div class="container py-5 hero-content">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6 text-center text-lg-start">
                <span class="eyebrow">Contrôle d'accès nouvelle génération</span>
                <h1 class="display-5 fw-bold">Serrures connectées <span class="text-kufuli">KUFULI</span></h1>
                <p class="lead text-white-75 mx-auto mx-lg-0" style="max-width:560px;">Sécurisez vos maisons, coworkings et locations saisonnières, contrôlées depuis votre smartphone avec une expérience fluide et design.</p>
                <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center justify-content-lg-start gap-2 mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-kufuli btn-lg">Voir nos produits</a>
                    <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg">Contactez-nous</a>
                </div>
                <div>
                    
                    <p class="lead text-white-75 mx-auto mx-lg-0" style="max-width:560px;">Connectez vous dès maitenant et passez vos commandes </p>
                    <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center justify-content-lg-start gap-2 mt-4">
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Creer un compte</a>
                        <div class="avatar-group">
                        @forelse($clients as $user)
                            <img src="{{ $user->avatar ? asset('storage/'.$user->avatar) : 'https://placehold.co/200x200?text=Avatar' }}" alt="Client" class="avatar-sm rounded-circle shadow">
                        @empty
                        @endforelse
                        <div class="text-white-75 small">{{ $all }}+ clients satisfaits</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image position-relative mx-auto">
                    
                    <img src="{{ asset('assets/img/serrure2.gif') }}" alt="" class="img-fluid rounded-4 shadow-lg hero-main-image">
                    <!-- <img src="{{ asset('assets/img/ann.png') }}" alt="Installation de serrure connectée" class="img-fluid hero-main-image"> -->
                    <!-- <img src="{{ asset('assets/img/logo-kufuli.jpeg') }}" alt="Installation de serrure connectée" class="img-fluid rounded-4 shadow-lg hero-main-image"> -->
                    <!-- <div class="hero-stats">
                        <div class="hero-stat-card ">
                            <div class="hero-stat-icon bg-white text-kufuli"><i class="fa-solid fa-users"></i></div>
                            <div>
                                <strong>28k</strong>
                                <div class="stat-label">Clients<br>connectés</div>
                            </div>
                        </div>
                        <div class="hero-stat-card hero-stat-card-alt">
                            <div class="hero-stat-icon bg-white text-kufuli"><i class="fa-solid fa-lock"></i></div>
                            <div>
                                <strong>529+</strong>
                                <div class="stat-label">Offres<br>sécurisées</div>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row gx-4 gy-4 align-items-center">
        <div class="col-lg-6">
            <div class="card h-100 card-feature p-4">
                <h2 class="h4 mb-3">Un contrôle intelligent, simple et fiable</h2>
                <p class="text-muted">Kufuli combine une expérience fluide et un design épuré pour sécuriser vos accès sans compromis.</p>
                <div class="mt-4">
                    <div class="section-features">
                        <div class="feature-pill"><i class="fa-solid fa-bolt"></i> Installation rapide</div>
                        <div class="feature-pill"><i class="fa-solid fa-lock"></i> Sécurité renforcée</div>
                        <div class="feature-pill"><i class="fa-solid fa-mobile-screen-button"></i> Contrôle mobile</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="card h-100 card-feature p-4 text-center">
                        <i class="fa-solid fa-shield-halved fa-2x text-kufuli"></i>
                        <h3 class="h6 mt-3">Fiabilité</h3>
                        <p class="small text-muted">Des serrures fiables même dans des environnements professionnels.</p>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="card h-100 card-feature p-4 text-center">
                        <i class="fa-solid fa-clock fa-2x text-kufuli"></i>
                        <h3 class="h6 mt-3">Disponibilité</h3>
                        <p class="small text-muted">Un service client réactif pour vos commandes et installations.</p>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="card h-100 card-feature p-4 text-center">
                        <i class="fa-solid fa-handshake-angle fa-2x text-kufuli"></i>
                        <h3 class="h6 mt-3">Support local</h3>
                        <p class="small text-muted">Une équipe locale qui comprend vos besoins.</p>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="card h-100 card-feature p-4 text-center">
                        <i class="fa-solid fa-screwdriver-wrench fa-2x text-kufuli"></i>
                        <h3 class="h6 mt-3">Maintenance</h3>
                        <p class="small text-muted">Des solutions évolutives et faciles à entretenir.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <h2 class="text-center mb-4">Nos produits phares</h2>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse($produits as $produit)
            <div class="col-md-4">
                <div class="card h-100 card-produit shadow-sm">
                    <img src="{{ $produit->image ? asset('storage/'.$produit->image) : 'https://placehold.co/400x300?text=Kufuli' }}" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title">{{ $produit->nom }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit(strip_tags($produit->description), 90) }}</p>
                        <p class="fw-bold text-kufuli product-price">{{ number_format($produit->prix_unitaire, 0, ',', ' ') }} FCFA</p>
                        <a href="{{ route('products.show', $produit) }}" class="btn btn-outline-dark btn-sm">Voir le produit</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Aucun produit disponible pour le moment.</p>
        @endforelse
    </div>
</div>

<div class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-4">Dernières actualités</h2>
        <div class="row g-4">
            @forelse($actualites as $event)
                <div class="col-md-4">
                    <div class="card h-100 card-event shadow-sm">
                        <img src="{{ $event->image ? asset('storage/'.$event->image) : 'https://placehold.co/400x300?text=Kufuli+News' }}" class="card-img-top">
                        <div class="card-body">
                            <h6 class="card-title">{{ $event->nom }}</h6>
                            <p class="small text-muted">{{ $event->date_evenement->format('d M Y') }}</p>
                            <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-link ps-0">Lire plus...</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">Aucune actualité pour le moment.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
