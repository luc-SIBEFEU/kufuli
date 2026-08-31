@extends('layouts.admin')
@section('title', 'Ajouter un produit')

@section('content')
<h2 class="mb-4">Ajouter un produit</h2>
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="card shadow-sm p-4" style="max-width:700px;">
    @csrf
    @include('admin.products._form')
    <button class="btn btn-kufuli">Enregistrer</button>
</form>
@endsection
