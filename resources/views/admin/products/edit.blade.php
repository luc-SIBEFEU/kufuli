@extends('layouts.admin')
@section('title', 'Modifier le produit')

@section('content')
<h2 class="mb-4">Modifier : {{ $product->nom }}</h2>
<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="card shadow-sm p-4" style="max-width:700px;">
    @csrf @method('PUT')
    @include('admin.products._form', ['produit' => $product])
    <button class="btn btn-kufuli">Mettre à jour</button>
</form>
@endsection
