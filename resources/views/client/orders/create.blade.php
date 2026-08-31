@extends('layouts.client')
@section('title', 'Valider ma commande')

@section('content')
<h2 class="mb-4">Valider ma commande</h2>

<div class="row g-4">
    <div class="col-lg-5 order-lg-2">
        <div class="card shadow-sm p-4">
            <h5 class="mb-3">Récapitulatif</h5>
            @foreach($lignes as $ligne)
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <div>
                        <div class="fw-semibold">{{ $ligne['product']->nom }} <span class="text-muted">× {{ $ligne['quantite'] }}</span></div>
                        <div class="small text-muted">{{ $ligne['forfait'] === 'achat_installation' ? 'Achat + installation' : 'Achat seul' }}</div>
                    </div>
                    <div class="fw-semibold">{{ number_format($ligne['sous_total'], 0, ',', ' ') }} FCFA</div>
                </div>
            @endforeach
            <div class="d-flex justify-content-between h5 mt-3">
                <span>Total</span>
                <span class="text-kufuli">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
            </div>
            <a href="{{ route('cart.index') }}" class="small">&larr; Modifier le panier</a>
        </div>
    </div>

    <div class="col-lg-7 order-lg-1">
        <form action="{{ route('client.orders.store') }}" method="POST" class="card shadow-sm p-4" id="form-commande">
            @csrf
            <h6 class="mb-3"><i class="fa-solid fa-location-dot text-kufuli"></i> Adresse de livraison</h6>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Ville</label>
                    <input type="text" name="ville" id="ville" class="form-control" value="{{ old('ville') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Quartier</label>
                    <input type="text" name="quartier" id="quartier" class="form-control" value="{{ old('quartier') }}" required>
                </div>
            </div>

            <div class="mb-2">
                <label class="form-label">Adresse précise / repère</label>
                <input type="text" name="adresse_complete" id="adresse_complete" class="form-control"
                       placeholder="Ex : Immeuble bleu en face de la pharmacie…" value="{{ old('adresse_complete') }}">
            </div>

            <div class="d-flex flex-wrap gap-2 mb-2">
                <button type="button" id="btn-geoloc" class="btn btn-sm btn-outline-secondary">
                    <i class="fa-solid fa-location-crosshairs"></i> Me localiser automatiquement
                </button>
                <div class="flex-grow-1" style="min-width:220px;">
                    <input type="text" id="recherche-adresse" class="form-control form-control-sm" placeholder="Rechercher une adresse, un quartier…">
                </div>
            </div>
            <p id="geoloc-statut" class="small text-muted mb-2"></p>

            <div id="map" style="height:320px;border-radius:12px;overflow:hidden;border:1px solid #dbe4e9;" class="mb-2"></div>
            <p class="small text-muted mb-3">
                Déplacez le repère ou cliquez sur la carte pour indiquer précisément le lieu de livraison.
            </p>

            <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

            <hr class="my-3">

            <div class="mb-3">
                <label class="form-label">Mode de paiement</label>
                <select name="mode_paiement" class="form-select" required>
                    <option value="sur_place">Passer au siège / effectuer l'achat sur place</option>
                    <option value="en_ligne">Payer en ligne (Mobile Money via Aangaraa Pay)</option>
                </select>
            </div>

            <button class="btn btn-kufuli">Valider la commande</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    // Centre par défaut : Yaoundé, Cameroun — utilisé tant qu'on n'a pas mieux (géoloc navigateur ou IP)
    var CENTRE_DEFAUT = [3.8480, 11.5021];
    var ZOOM_DEFAUT = 13;

    var champLat = document.getElementById('latitude');
    var champLng = document.getElementById('longitude');
    var champVille = document.getElementById('ville');
    var champQuartier = document.getElementById('quartier');
    var champAdresse = document.getElementById('adresse_complete');
    var statutEl = document.getElementById('geoloc-statut');

    var latInit = parseFloat(champLat.value);
    var lngInit = parseFloat(champLng.value);
    var centreInitial = (!isNaN(latInit) && !isNaN(lngInit)) ? [latInit, lngInit] : CENTRE_DEFAUT;

    var map = L.map('map').setView(centreInitial, ZOOM_DEFAUT);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 19
    }).addTo(map);

    var marker = L.marker(centreInitial, { draggable: true }).addTo(map);

    function setStatut(msg, isError) {
        statutEl.textContent = msg;
        statutEl.className = 'small mb-2 ' + (isError ? 'text-danger' : 'text-success');
    }

    // Géocodage inverse (coordonnées -> adresse lisible) via Nominatim OpenStreetMap
    function geocoderInverse(lat, lng) {
        fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lng + '&addressdetails=1', {
            headers: { 'Accept-Language': 'fr' }
        })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (!data || !data.address) return;
                var a = data.address;
                var ville = a.city || a.town || a.village || a.county || '';
                var quartier = a.suburb || a.neighbourhood || a.quarter || a.city_district || '';

                if (ville && !champVille.value) champVille.value = ville;
                if (quartier && !champQuartier.value) champQuartier.value = quartier;
                if (data.display_name && !champAdresse.value) champAdresse.value = data.display_name;
            })
            .catch(function () { /* le géocodage est un confort, on ignore les échecs silencieusement */ });
    }

    function placerRepere(lat, lng, recentrer) {
        champLat.value = lat.toFixed(7);
        champLng.value = lng.toFixed(7);
        marker.setLatLng([lat, lng]);
        if (recentrer) map.setView([lat, lng], Math.max(map.getZoom(), 15));
        geocoderInverse(lat, lng);
    }

    // Déplacement manuel du repère
    marker.on('dragend', function () {
        var pos = marker.getLatLng();
        placerRepere(pos.lat, pos.lng, false);
    });

    // Clic sur la carte = déplace le repère
    map.on('click', function (e) {
        placerRepere(e.latlng.lat, e.latlng.lng, false);
    });

    // Géolocalisation précise via le navigateur, avec repli sur la géolocalisation par IP (Cameroun)
    function localiserViaIP() {
        setStatut('Localisation approximative via votre connexion internet…', false);
        fetch('https://ipapi.co/json/')
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data && data.latitude && data.longitude) {
                    placerRepere(data.latitude, data.longitude, true);
                    setStatut('Position approximative détectée (' + (data.city || 'via IP') + '). Ajustez le repère si besoin.', false);
                } else {
                    setStatut("Impossible de vous localiser automatiquement. Placez le repère manuellement.", true);
                }
            })
            .catch(function () {
                setStatut("Impossible de vous localiser automatiquement. Placez le repère manuellement.", true);
            });
    }

    document.getElementById('btn-geoloc').addEventListener('click', function () {
        if (!navigator.geolocation) {
            localiserViaIP();
            return;
        }

        setStatut('Localisation en cours…', false);
        navigator.geolocation.getCurrentPosition(
            function (position) {
                placerRepere(position.coords.latitude, position.coords.longitude, true);
                setStatut('Position précise détectée. Ajustez le repère si besoin.', false);
            },
            function () {
                // Refus ou échec de la géolocalisation précise : on retombe sur l'IP
                localiserViaIP();
            },
            { enableHighAccuracy: true, timeout: 8000 }
        );
    });

    // Recherche d'adresse (géocodage) via Nominatim
    var champRecherche = document.getElementById('recherche-adresse');
    var timerRecherche = null;
    champRecherche.addEventListener('input', function () {
        clearTimeout(timerRecherche);
        var terme = champRecherche.value.trim();
        if (terme.length < 3) return;

        timerRecherche = setTimeout(function () {
            fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=cm&q=' + encodeURIComponent(terme), {
                headers: { 'Accept-Language': 'fr' }
            })
                .then(function (res) { return res.json(); })
                .then(function (results) {
                    if (results && results[0]) {
                        placerRepere(parseFloat(results[0].lat), parseFloat(results[0].lon), true);
                    }
                });
        }, 500);
    });

    // Si aucune position déjà connue (champs hidden vides), on tente une localisation automatique à l'ouverture
    if (isNaN(latInit) || isNaN(lngInit)) {
        setTimeout(function () {
            document.getElementById('btn-geoloc').click();
        }, 400);
    }

    // Force Leaflet à recalculer la taille du conteneur (utile si la carte est dans un onglet/flex)
    setTimeout(function () { map.invalidateSize(); }, 300);
})();
</script>
@endpush
