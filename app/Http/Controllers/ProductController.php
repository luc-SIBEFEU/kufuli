<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $produits = Product::where('actif', true)
            ->search($request->get('q'))
            ->ofType($request->get('type'))
            ->priceBetween($request->get('prix_min'), $request->get('prix_max'))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        // Types distincts disponibles, pour peupler le filtre
        $types = Product::where('actif', true)->whereNotNull('type')->distinct()->pluck('type');

        // Requête AJAX (recherche/filtre dynamique) : on ne renvoie que le fragment de grille
        if ($request->ajax() || $request->wantsJson()) {
            return view('products._grid', compact('produits'))->render();
        }

        return view('products.index', compact('produits', 'types'));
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
