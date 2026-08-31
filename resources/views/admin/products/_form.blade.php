@php $produit = $produit ?? null; @endphp
<div class="mb-3">
    <label class="form-label">Nom</label>
    <input type="text" name="nom" class="form-control" value="{{ old('nom', $produit->nom ?? '') }}" required>
</div>
@include('partials.rich-text-editor', ['name' => 'description', 'label' => 'Description', 'value' => old('description', $produit->description ?? '')])
<div class="mb-3">
    <label class="form-label">Type</label>
    <input type="text" name="type" class="form-control" value="{{ old('type', $produit->type ?? '') }}">
</div>
<!-- <div class="mb-3">
    <label class="form-label">Fonctionnalités</label>
    <textarea name="fonctionnalites" class="form-control" rows="4">{{ old('fonctionnalites', $produit->fonctionnalites ?? '') }}</textarea>
</div> -->
@include('partials.rich-text-editor', ['name' => 'fonctionnalites', 'label' => 'Fonctionnalites', 'value' => old('fonctionnalites', $produit->fonctionnalites ?? '')])
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Prix unitaire (FCFA)</label>
        <input type="number" step="0.01" name="prix_unitaire" class="form-control" value="{{ old('prix_unitaire', $produit->prix_unitaire ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Prix installation (FCFA)</label>
        <input type="number" step="0.01" name="prix_installation" class="form-control" value="{{ old('prix_installation', $produit->prix_installation ?? 0) }}">
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Image</label>
    <input type="file" name="image" class="form-control">
    @if($produit?->image)
        <img src="{{ asset('storage/'.$produit->image) }}" height="60" class="mt-2">
    @endif
</div>
<div class="form-check mb-3">
    <input type="checkbox" name="actif" value="1" class="form-check-input" id="actif" {{ old('actif', $produit->actif ?? true) ? 'checked' : '' }}>
    <label class="form-check-label" for="actif">Produit actif (visible sur le site)</label>
</div>
