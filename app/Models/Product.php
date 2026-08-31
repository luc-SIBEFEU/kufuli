<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'description', 'type', 'fonctionnalites',
        'prix_unitaire', 'prix_installation', 'image', 'actif',
    ];

    protected $casts = [
        'prix_unitaire' => 'decimal:2',
        'prix_installation' => 'decimal:2',
        'actif' => 'boolean',
    ];

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Recherche plein texte simple sur le nom / la description / les fonctionnalités
    public function scopeSearch(Builder $query, ?string $terme): Builder
    {
        if (! $terme) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($terme) {
            $q->where('nom', 'like', "%{$terme}%")
                ->orWhere('description', 'like', "%{$terme}%")
                ->orWhere('fonctionnalites', 'like', "%{$terme}%");
        });
    }

    // Filtre par type de produit
    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return $type ? $query->where('type', $type) : $query;
    }

    // Filtre par intervalle de prix unitaire
    public function scopePriceBetween(Builder $query, $min, $max): Builder
    {
        if ($min !== null && $min !== '') {
            $query->where('prix_unitaire', '>=', $min);
        }
        if ($max !== null && $max !== '') {
            $query->where('prix_unitaire', '<=', $max);
        }
        return $query;
    }
}
