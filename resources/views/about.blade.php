@extends('layouts.app')
@section('title', 'À propos')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">À propos de Kufuli</h1>
    <p class="lead">KUFULI Smartlock vous propose des serrures connectées qui s'adaptent parfaitement à vos besoins. Idéales pour les TPE/PME et les particuliers.</p>
    <p>Elles conviennent à vos maisons, espaces coworking, locations saisonnières et sont contrôlées à distance grâce à votre smartphone.</p>
    <div class="row g-4 mt-4">
        <div class="col-md-4 d-flex"><span class="kufuli-bullet"><i class="fa-solid fa-truck"></i></span><div><h6 class="mb-1">Livraison gratuite</h6><p class="small text-muted mb-0">Pour tout type de serrure achetée.</p></div></div>
        <div class="col-md-4 d-flex"><span class="kufuli-bullet"><i class="fa-solid fa-bolt"></i></span><div><h6 class="mb-1">Installation rapide</h6><p class="small text-muted mb-0">2 minutes suffisent pour installer votre serrure.</p></div></div>
        <div class="col-md-4 d-flex"><span class="kufuli-bullet"><i class="fa-solid fa-mobile-screen"></i></span><div><h6 class="mb-1">Contrôle à distance</h6><p class="small text-muted mb-0">Depuis votre smartphone, où que vous soyez.</p></div></div>
        <div class="col-md-4 d-flex"><span class="kufuli-bullet"><i class="fa-solid fa-shield-halved"></i></span><div><h6 class="mb-1">Sécurité avant tout</h6><p class="small text-muted mb-0">Protégez ce qui compte vraiment.</p></div></div>
        <div class="col-md-4 d-flex"><span class="kufuli-bullet"><i class="fa-solid fa-headset"></i></span><div><h6 class="mb-1">Assistance 24/7</h6><p class="small text-muted mb-0">7 jours/7 & 24h/24.</p></div></div>
        <div class="col-md-4 d-flex"><span class="kufuli-bullet"><i class="fa-solid fa-rotate-left"></i></span><div><h6 class="mb-1">Garantie</h6><p class="small text-muted mb-0">Satisfaits ou remboursés.</p></div></div>
    </div>
    <hr class="my-5">
    <h2>Un produit de Pialoa Tech</h2>
    <img src="{{ asset('assets/img/logo-pialoatech.png') }}" height="50" class="my-3">
    <p>PIALOA TECH est une entreprise spécialisée dans le développement de solutions digitales et électroniques.</p>
</div>
@endsection
