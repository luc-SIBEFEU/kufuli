<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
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

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
