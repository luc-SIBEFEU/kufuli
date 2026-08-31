@extends('layouts.app')
@section('title', 'Nos Produits')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Nos serrures connectées</h1>

    <form id="filtres-produits" class="row g-2 align-items-end mb-4 bg-white p-3 rounded shadow-sm">
        <div class="col-md-4">
            <label class="form-label small mb-1">Rechercher</label>
            <input type="text" name="q" id="filtre-q" class="form-control" placeholder="Nom, description…" value="{{ request('q') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small mb-1">Type</label>
            <select name="type" id="filtre-type" class="form-select">
                <option value="">Tous les types</option>
                @foreach($types as $type)
                    <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Prix min</label>
            <input type="number" name="prix_min" id="filtre-prix-min" class="form-control" value="{{ request('prix_min') }}" min="0">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Prix max</label>
            <input type="number" name="prix_max" id="filtre-prix-max" class="form-control" value="{{ request('prix_max') }}" min="0">
        </div>
        <div class="col-md-1">
            <button type="button" id="filtre-reset" class="btn btn-outline-secondary w-100" title="Réinitialiser">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </form>

    <div id="grid-container">
        @include('products._grid')
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('filtres-produits');
    var grid = document.getElementById('grid-container');
    var baseUrl = "{{ route('products.index') }}";
    var debounceTimer = null;

    function lancerRecherche() {
        var params = new URLSearchParams(new FormData(form));
        // Nettoie les paramètres vides pour garder une URL propre
        Array.from(params.keys()).forEach(function (key) {
            if (!params.get(key)) params.delete(key);
        });

        var url = baseUrl + (params.toString() ? '?' + params.toString() : '');
        history.replaceState(null, '', url);

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (res) { return res.text(); })
            .then(function (html) {
                grid.innerHTML = html;
            })
            .catch(function () {
                // En cas d'échec réseau, on retombe sur une navigation classique
                window.location = url;
            });
    }

    function debounce() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(lancerRecherche, 350);
    }

    form.querySelectorAll('input[type="text"], input[type="number"]').forEach(function (el) {
        el.addEventListener('input', debounce);
    });
    form.querySelectorAll('select').forEach(function (el) {
        el.addEventListener('change', lancerRecherche);
    });
    form.addEventListener('submit', function (e) { e.preventDefault(); lancerRecherche(); });

    document.getElementById('filtre-reset').addEventListener('click', function () {
        form.reset();
        lancerRecherche();
    });

    // Pagination dynamique : intercepte les clics sur les liens de pagination générés par Laravel
    grid.addEventListener('click', function (e) {
        var lien = e.target.closest('.pagination a');
        if (!lien) return;
        e.preventDefault();
        fetch(lien.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (res) { return res.text(); })
            .then(function (html) {
                grid.innerHTML = html;
                history.replaceState(null, '', lien.href);
                grid.scrollIntoView({ behavior: 'smooth' });
            });
    });
})();
</script>
@endpush
