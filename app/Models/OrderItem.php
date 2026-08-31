<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'product_id', 'quantite', 'forfait',
        'prix_unitaire', 'prix_installation', 'sous_total',
    ];

    protected $casts = [
        'prix_unitaire' => 'decimal:2',
        'prix_installation' => 'decimal:2',
        'sous_total' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Calcule le sous-total d'une ligne à partir du prix figé du produit et du forfait choisi
    public static function calculerSousTotal(Product $product, int $quantite, string $forfait): float
    {
        $montant = $product->prix_unitaire * $quantite;
        if ($forfait === 'achat_installation') {
            $montant += $product->prix_installation;
        }
        return (float) $montant;
    }
}
