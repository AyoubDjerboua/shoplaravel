<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'ShopLaravel')</title>
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
</head>
<body>
    <header>
        <nav>
            <a href="{{ route('home') }}">Accueil</a> |
            <a href="{{ route('about') }}">À propos</a> |
            <a href="{{ route('contact') }}">Contact</a> |
            <a href="{{ route('products.index') }}">Produits</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} ShopLaravel. Tous droits réservés.
    </footer>
</body>
</html>
