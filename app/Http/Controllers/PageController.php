<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Méthode home
    /* public function home()
    {
        // Génère l'URL vers le produit n°5
        $productUrl = route('products.show', ['id' => 5]);

        return "Bienvenue sur ma boutique Laravel !<br>Lien vers le produit n°5 : <a href='$productUrl'>$productUrl</a>";
    } */

    public function home()
    {
        // Tableau associatif avec des informations sur la boutique
        $shopInfo = [
            'name' => 'ShopLaravel',
            'products_count' => 67,
            'open' => true
        ];

        // Passer les données à la vue
        return view('home', ['shopInfo' => $shopInfo]);
        // ou alternativement : return view('home', compact('shopInfo'));
    }



    // Méthode about
    public function about()
    {
        return "Cette boutique propose les meilleurs produits pour vos projets !";
    }
}
