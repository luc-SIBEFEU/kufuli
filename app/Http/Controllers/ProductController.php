<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $produits = Product::where('actif', true)->latest()->paginate(9);
        return view('products.index', compact('produits'));
    }

    public function show(Product $product)
    {
        $product->load(['comments' => fn ($q) => $q->where('valide', true)->latest()]);
        return view('products.show', compact('product'));
    }

    // Un visiteur (connecté ou non) laisse un commentaire sur un produit
    public function storeComment(Request $request, Product $product)
    {
        $data = $request->validate([
            'client' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
        ]);

        $product->comments()->create($data);

        return back()->with('success', 'Votre commentaire a été envoyé, merci !');
    }
}
