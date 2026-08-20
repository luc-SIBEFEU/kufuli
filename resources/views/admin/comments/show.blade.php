@extends('layouts.admin')
@section('title', 'Commentaires')

@section('content')
<a href="{{ route('admin.comments.index') }}" class="btn btn-sm btn-outline-secondary">Retour</a>

<h1 style="font-weight:700; font-size:40px;">Commentaire de <span style="color:aqua;">{{ $comment->client}}</span></h1> <br>

<h2>Email : {{ ($comment->email) }}</h2> <br>
<h2>Produit : {{ $comment->product->nom }} </h2>
<h2>Message : <br> {{ $comment->message}} <br> 

@endsection