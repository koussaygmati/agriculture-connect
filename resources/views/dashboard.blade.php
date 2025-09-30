@extends('layouts.app')

@section('title','Dashboard')

@section('content')
<h1>Bienvenue, {{ $user->name }}</h1>
<p>Email : {{ $user->email }}</p>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Se déconnecter</button>
</form>
@endsection
