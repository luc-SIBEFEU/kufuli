@extends('layouts.client')
@section('title', 'Mon profil')

@section('content')
<div class="row">
    <div class="col-md-4 text-center mb-4">
        <img src="{{ $user->avatar ? asset('storage/'.$user->avatar) : 'https://placehold.co/200x200?text=Avatar' }}"
             class="rounded-circle mb-3" style="width:150px;height:150px;object-fit:cover;">
        <h5>{{ $user->name }}</h5>
        <span class="badge {{ $user->statut === 'actif' ? 'bg-success' : 'bg-danger' }}">
            {{ $user->statut === 'actif' ? 'Compte actif' : 'Compte suspendu' }}
        </span>
    </div>
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3">Mes informations</h5>
                <form action="{{ route('client.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nom complet</label>
                        <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                        <div class="form-text">L'email ne peut pas être modifié.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Domicile</label>
                        <input type="text" name="domicile" class="form-control" value="{{ $user->domicile }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Avatar</label>
                        <input type="file" name="avatar" class="form-control">
                    </div>
                    <button class="btn btn-kufuli">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
