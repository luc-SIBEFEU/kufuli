<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

/**
 * Panier stocké en session (clé "cart" : product_id => [quantite, forfait]).
 * Permet de commander plusieurs produits en une seule commande.
 */
class Cart
{
    private const SESSION_KEY = 'cart';

    public static function raw(): array
    {
        return Session::get(self::SESSION_KEY, []);
    }

    public static function add(int $productId, int $quantite, string $forfait): void
    {
        $cart = self::raw();

        if (isset($cart[$productId])) {
            // Le produit est déjà dans le panier : on cumule la quantité et on garde le forfait le plus "complet"
            $cart[$productId]['quantite'] += $quantite;
            if ($forfait === 'achat_installation') {
                $cart[$productId]['forfait'] = 'achat_installation';
            }
        } else {
            $cart[$productId] = ['quantite' => $quantite, 'forfait' => $forfait];
        }

        Session::put(self::SESSION_KEY, $cart);
    }

    public static function update(int $productId, int $quantite, string $forfait): void
    {
        $cart = self::raw();
        if (! isset($cart[$productId])) {
            return;
        }

        if ($quantite < 1) {
            self::remove($productId);
            return;
        }

        $cart[$productId] = ['quantite' => $quantite, 'forfait' => $forfait];
        Session::put(self::SESSION_KEY, $cart);
    }

    public static function remove(int $productId): void
    {
        $cart = self::raw();
        unset($cart[$productId]);
        Session::put(self::SESSION_KEY, $cart);
    }

    public static function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public static function isEmpty(): bool
    {
        return count(self::raw()) === 0;
    }

    public static function count(): int
    {
        return collect(self::raw())->sum('quantite');
    }

    /**
     * Retourne les lignes du panier enrichies des données produit courantes,
     * avec le sous-total calculé au prix ACTUEL du produit.
     */
    public static function items(): Collection
    {
        $cart = self::raw();
        if (empty($cart)) {
            return collect();
        }

        $produits = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        return collect($cart)
            ->map(function (array $ligne, int $productId) use ($produits) {
                $product = $produits->get($productId);
                if (! $product) {
                    return null;
                }

                $sousTotal = $product->prix_unitaire * $ligne['quantite'];
                if ($ligne['forfait'] === 'achat_installation') {
                    $sousTotal += $product->prix_installation;
                }

                return [
                    'product' => $product,
                    'quantite' => $ligne['quantite'],
                    'forfait' => $ligne['forfait'],
                    'sous_total' => (float) $sousTotal,
                ];
            })
            ->filter()
            ->values();
    }

    public static function total(): float
    {
        return (float) self::items()->sum('sous_total');
    }
}
