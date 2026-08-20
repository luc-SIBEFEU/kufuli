<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'product_id', 'quantite', 'forfait', 'ville', 'quartier',
        'latitude', 'longitude', 'adresse_complete',
        'statut', 'mode_paiement', 'statut_paiement', 'montant_total', 'reference_transaction',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Calcule le montant total en fonction du forfait choisi
    public static function calculerMontant(Product $product, int $quantite, string $forfait): float
    {
        $montant = $product->prix_unitaire * $quantite;
        if ($forfait === 'achat_installation') {
            $montant += $product->prix_installation;
        }
        return (float) $montant;
    }
}
