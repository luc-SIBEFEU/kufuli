<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'ville', 'quartier',
        'latitude', 'longitude', 'adresse_complete',
        'statut', 'mode_paiement', 'statut_paiement', 'montant_total', 'reference_transaction',
        'archived_at',
    ];

    protected $casts = [
        'montant_total' => 'decimal:2',
        'archived_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    // Commandes non archivées uniquement
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('archived_at');
    }

    // Commandes archivées uniquement
    public function scopeArchived(Builder $query): Builder
    {
        return $query->whereNotNull('archived_at');
    }

    // Calcule le montant total de la commande à partir de ses lignes (order_items)
    public function recalculerMontantTotal(): float
    {
        $total = (float) $this->items()->sum('sous_total');
        $this->update(['montant_total' => $total]);
        return $total;
    }
}
