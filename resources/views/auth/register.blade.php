@extends('layouts.app')

@section('title','Inscription')

@section('content')
<h1>Inscription</h1>
@if(session('success')) <div class="success">{{ session('success') }}</div> @endif
<form method="POST" action="{{ route('register') }}">
    @csrf
    <input type="text" name="name" placeholder="Nom complet" value="{{ old('name') }}">
    @error('name') <div class="error">{{ $message }}</div> @enderror

    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}">
    @error('email') <div class="error">{{ $message }}</div> @enderror

    <input type="password" name="password" placeholder="Mot de passe">
    @error('password') <div class="error">{{ $message }}</div> @enderror

    <input type="password" name="password_confirmation" placeholder="Confirmer mot de passe">

    <button type="submit">S'inscrire</button>
    <a href="{{ route('login') }}">Déjà un compte ? Connectez-vous</a>
</form>
@endsection
