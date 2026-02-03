<!-- <!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Accueil {{ $shopInfo['name'] }}</title>
</head>

<body>
    <h1>Bienvenue sur {{ $shopInfo['name'] }} !</h1>
    <p>Nombre de produits disponibles : {{ $shopInfo['products_count'] }}</p>

    @if($shopInfo['open'])
    <p>La boutique est ouverte ! Venez visiter nos produits.</p>
    @else
    <p>La boutique est fermée pour le moment.</p>
    @endif
</body>

</html> -->

@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<h1>Bienvenue sur {{ $shopInfo['name'] }} !</h1>
<p>Nombre de produits : {{ $shopInfo['products_count'] }}</p>

@if($shopInfo['open'])
<p>La boutique est ouverte ! Venez visiter nos produits.</p>
@else
<p>La boutique est fermée pour le moment.</p>
@endif
@endsection