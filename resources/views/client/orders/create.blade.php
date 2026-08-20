@extends('layouts.client')
@section('title', 'Nouvelle commande')

@section('content')
<h2 class="mb-4">Passer une commande</h2>

<form action="{{ route('client.orders.store') }}" method="POST" class="card shadow-sm p-4" style="max-width:700px;">
    @csrf
    <div class="mb-3">
        <label class="form-label">Produit</label>
        <select name="product_id" id="product_id" class="form-select" required>
            <option value="">-- Choisir un produit --</option>
            @foreach($produits as $p)
                <option value="{{ $p->id }}"
                    data-prix="{{ $p->prix_unitaire }}"
                    data-installation="{{ $p->prix_installation }}"
                    {{ optional($produitSelectionne)->id === $p->id ? 'selected' : '' }}>
                    {{ $p->nom }} — {{ number_format($p->prix_unitaire, 0, ',', ' ') }} FCFA
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Quantité</label>
        <input type="number" name="quantite" id="quantite" class="form-control" value="1" min="1" required>
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="installation" id="installation" class="form-check-input" value="1">
        <label class="form-check-label" for="installation">Inclure l'installation</label>
    </div>

    <hr class="my-3">
    <h6 class="mb-3"><i class="fa-solid fa-location-dot text-kufuli"></i> Adresse de livraison</h6>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Ville</label>
            <input type="text" name="ville" id="ville" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Quartier</label>
            <input type="text" name="quartier" id="quartier" class="form-control" required>
        </div>
    </div>

    <!-- <div class="mb-2">
        <label class="form-label">Localisation précise (facultatif mais recommandé)</label>
        <input type="text" id="map-search" class="form-control mb-2"
               placeholder="Rechercher une adresse, un lieu-dit, un point de repère...">
        <div id="map" style="height:320px;border-radius:8px;border:1px solid #dee2e6;"></div>
        <button type="button" id="btn-geoloc" class="btn btn-sm btn-outline-secondary mt-2">
            <i class="fa-solid fa-crosshairs"></i> Utiliser ma position actuelle
        </button>
        <div class="form-text">Faites glisser le repère pour ajuster précisément le point de livraison.</div>
    </div>

    <input type="hidden" name="latitude" id="latitude">
    <input type="hidden" name="longitude" id="longitude">
    <input type="hidden" name="adresse_complete" id="adresse_complete"> -->

    <hr class="my-3">

    <div class="mb-3">
        <label class="form-label">Mode de paiement</label>
        <select name="mode_paiement" class="form-select" required>
            <option value="sur_place">Passer au siège / effectuer l'achat sur place</option>
            <option value="en_ligne">Payer en ligne (Mobile Money via Aangaraa Pay)</option>
        </select>
    </div>

    <div class="alert alert-info d-flex justify-content-between">
        <span>Total à payer</span>
        <strong id="total-affiche">0 FCFA</strong>
    </div>

    <button class="btn btn-kufuli">Valider la commande</button>
</form>
@endsection

@push('scripts')
<script>
function formatFcfa(n){ return new Intl.NumberFormat('fr-FR').format(n) + ' FCFA'; }
function calculerTotal(){
    const select = document.getElementById('product_id');
    const option = select.options[select.selectedIndex];
    const prix = parseFloat(option?.dataset?.prix || 0);
    const installation = parseFloat(option?.dataset?.installation || 0);
    const quantite = parseInt(document.getElementById('quantite').value || 1);
    const inclureInstallation = document.getElementById('installation').checked;
    let total = prix * quantite;
    if (inclureInstallation) total += installation;
    document.getElementById('total-affiche').innerText = formatFcfa(total);
}
document.getElementById('product_id').addEventListener('change', calculerTotal);
document.getElementById('quantite').addEventListener('input', calculerTotal);
document.getElementById('installation').addEventListener('change', calculerTotal);
document.addEventListener('DOMContentLoaded', calculerTotal);

// ===================== Localisation Google Maps =====================
// Position par défaut : Douala, Cameroun (à ajuster selon votre zone de service)
const DEFAULT_LAT = 4.0511, DEFAULT_LNG = 9.7679;
let map, marker, geocoder, autocomplete;

function remplirChampsCaches(lat, lng, adresse) {
    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;
    if (adresse) document.getElementById('adresse_complete').value = adresse;
}

function geocoderInverse(lat, lng) {
    geocoder.geocode({ location: { lat, lng } }, (results, status) => {
        if (status === 'OK' && results[0]) {
            remplirChampsCaches(lat, lng, results[0].formatted_address);
        } else {
            remplirChampsCaches(lat, lng, null);
        }
    });
}

function initMap() {
    const centre = { lat: DEFAULT_LAT, lng: DEFAULT_LNG };
    map = new google.maps.Map(document.getElementById('map'), {
        center: centre,
        zoom: 13,
    });
    geocoder = new google.maps.Geocoder();

    marker = new google.maps.Marker({
        position: centre,
        map: map,
        draggable: true,
    });

    marker.addListener('dragend', () => {
        const pos = marker.getPosition();
        geocoderInverse(pos.lat(), pos.lng());
    });

    map.addListener('click', (e) => {
        marker.setPosition(e.latLng);
        geocoderInverse(e.latLng.lat(), e.latLng.lng());
    });

    // Barre de recherche d'adresse (Places Autocomplete)
    const input = document.getElementById('map-search');
    autocomplete = new google.maps.places.Autocomplete(input, { fields: ['geometry', 'formatted_address', 'address_components'] });
    autocomplete.bindTo('bounds', map);
    autocomplete.addListener('place_changed', () => {
        const place = autocomplete.getPlace();
        if (!place.geometry) return;
        map.setCenter(place.geometry.location);
        map.setZoom(16);
        marker.setPosition(place.geometry.location);
        remplirChampsCaches(place.geometry.location.lat(), place.geometry.location.lng(), place.formatted_address);

        // Pré-remplit ville/quartier à partir des composants d'adresse si vides
        (place.address_components || []).forEach(c => {
            if (c.types.includes('locality') && !document.getElementById('ville').value) {
                document.getElementById('ville').value = c.long_name;
            }
            if ((c.types.includes('sublocality') || c.types.includes('neighborhood')) && !document.getElementById('quartier').value) {
                document.getElementById('quartier').value = c.long_name;
            }
        });
    });

    // Position initiale géocodée par défaut
    geocoderInverse(DEFAULT_LAT, DEFAULT_LNG);
}

document.getElementById('btn-geoloc').addEventListener('click', () => {
    if (!navigator.geolocation) {
        alert("La géolocalisation n'est pas supportée par votre navigateur.");
        return;
    }
    navigator.geolocation.getCurrentPosition((pos) => {
        const latlng = { lat: pos.coords.latitude, lng: pos.coords.longitude };
        map.setCenter(latlng);
        map.setZoom(16);
        marker.setPosition(latlng);
        geocoderInverse(latlng.lat, latlng.lng);
    }, () => {
        alert("Impossible de récupérer votre position. Autorisez la géolocalisation ou placez le repère manuellement.");
    });
});
</script>
@if(config('kufuli.google_maps_api_key'))
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key={{ config('kufuli.google_maps_api_key') }}&libraries=places&callback=initMap">
    </script>
@else
    <!-- <div class="container mt-2">
        <p class="text-danger small">
            ⚠️ Clé Google Maps non configurée (variable <code>GOOGLE_MAPS_API_KEY</code> dans <code>.env</code>) —
            la carte ne peut pas s'afficher. Vous pouvez tout de même valider la commande avec ville/quartier seuls.
        </p>
    </div> -->
@endif
@endpush
