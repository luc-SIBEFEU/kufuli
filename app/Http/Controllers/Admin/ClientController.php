<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class ClientController extends Controller
{
    public function index()
    {
        $clients = User::where('role', 'client')->latest()->paginate(20);
        return view('admin.clients.index', compact('clients'));
    }

    // Suspend ou lève la suspension d'un client
    public function toggleSuspend(User $client)
    {
        $client->update([
            'statut' => $client->statut === 'actif' ? 'bloque' : 'actif',
        ]);

        return back()->with('success', 'Statut du client mis à jour.');
    }
}
