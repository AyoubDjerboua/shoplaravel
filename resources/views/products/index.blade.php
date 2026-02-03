<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des produits</title>
</head>
<body>
    <h1>Nos produits</h1>

    @forelse($products as $product)
        <p>{{ $loop->iteration }}. {{ $product['name'] }} - {{ $product['price'] }} €</p>
    @empty
        <p>Aucun produit disponible pour le moment.</p>
    @endforelse
</body>
</html>
