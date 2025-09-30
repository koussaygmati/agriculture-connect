@extends('layouts.app')

@section('title','Connexion')

@section('content')
<h1>Connexion</h1>
@if(session('success')) <div class="success">{{ session('success') }}</div> @endif
<form method="POST" action="{{ route('login') }}">
    @csrf
    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}">
    @error('email') <div class="error">{{ $message }}</div> @enderror

    <input type="password" name="password" placeholder="Mot de passe">
    @error('password') <div class="error">{{ $message }}</div> @enderror

    <label><input type="checkbox" name="remember"> Se souvenir de moi</label>

    <button type="submit">Se connecter</button>
    <a href="{{ route('register') }}">Pas de compte ? Inscrivez-vous</a>
</form>
@endsection
