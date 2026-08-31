<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'description', 'date_evenement', 'image'];

    protected $casts = [
        'date_evenement' => 'date',
    ];
}
