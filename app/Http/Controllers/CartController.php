<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $lignes = Cart::items();
        $total = $lignes->sum('sous_total');

        return view('cart.index', compact('lignes', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantite' => 'nullable|integer|min:1',
            'installation' => 'nullable|boolean',
        ]);

        Cart::add(
            $product->id,
            $data['quantite'] ?? 1,
            $request->boolean('installation') ? 'achat_installation' : 'achat'
        );

        return back()->with('success', "« {$product->nom} » a été ajouté au panier.");
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantite' => 'required|integer|min:1',
            'installation' => 'nullable|boolean',
        ]);

        Cart::update($product->id, $data['quantite'], $request->boolean('installation') ? 'achat_installation' : 'achat');

        return back()->with('success', 'Panier mis à jour.');
    }

    public function remove(Product $product)
    {
        Cart::remove($product->id);

        return back()->with('success', 'Produit retiré du panier.');
    }

    public function clear()
    {
        Cart::clear();

        return back()->with('success', 'Panier vidé.');
    }
}
