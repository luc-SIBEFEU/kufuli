<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $produits = Product::where('actif', true)->latest()->take(6)->get();
        $actualites = Event::latest('date_evenement')->take(3)->get();
        $clients = \App\Models\User::where('role', 'client')->take(5)->get();
        $all = \App\Models\User::where('role', 'client')->count();
        return view('home', compact('produits', 'actualites', 'clients', 'all'));
    }

    public function about()
    {
        return view('about');
    }
}
