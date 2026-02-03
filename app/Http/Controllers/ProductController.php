<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show($id)
    {
        return "Détails du produit n°$id";
    }

    public function index()
    {
        $products = [
            ['id' => 1, 'name' => 'T-shirt Laravel', 'price' => 19.99],
            ['id' => 2, 'name' => 'Casquette PHP', 'price' => 14.50],
            ['id' => 3, 'name' => 'Mug Eloquent', 'price' => 9.99],
            ['id' => 4, 'name' => 'Sac Artisan', 'price' => 24.99],
            ['id' => 5, 'name' => 'Clé USB MVC', 'price' => 12.50],
        ];

        return view('products.index', compact('products'));
    }
}
