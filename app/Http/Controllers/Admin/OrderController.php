<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product'])->latest();

        if ($request->filled('statut')) {
            $query->where('statut', $request->string('statut'));
        }

        if ($request->filled('statut_paiement')) {
            $query->where('statut_paiement', $request->string('statut_paiement'));
        }

        $commandes = $query->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('commandes'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,livre,installe',
        ]);

        $order->update(['statut' => $request->string('statut')]);

        return back()->with('success', 'Statut de la commande mis à jour.');
    }
}
