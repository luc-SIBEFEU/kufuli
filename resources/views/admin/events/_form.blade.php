@php $evenement = $evenement ?? null; @endphp
<div class="mb-3">
    <label class="form-label">Nom</label>
    <input type="text" name="nom" class="form-control" value="{{ old('nom', $evenement->nom ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="4">{{ old('description', $evenement->description ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Date de l'événement</label>
    <input type="date" name="date_evenement" class="form-control"
           value="{{ old('date_evenement', $evenement?->date_evenement?->format('Y-m-d')) }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Image</label>
    <input type="file" name="image" class="form-control">
    @if($evenement?->image)
        <img src="{{ asset('storage/'.$evenement->image) }}" height="60" class="mt-2">
    @endif
</div>
