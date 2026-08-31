<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Event;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'produits' => Product::count(),
            'evenements' => Event::count(),
            'commandes_en_attente' => Order::where('statut', 'en_attente')->count(),
            'commandes_total' => Order::count(),
            'commentaires' => Comment::count(),
            'clients' => User::where('role', 'client')->count(),
            'chiffre_affaires' => Order::where('statut_paiement', 'paye')->sum('montant_total'),
        ];

        $dernieres_commandes = Order::with(['user', 'items.product'])->latest()->take(5)->get();

        // Revenu quotidien des 7 derniers jours (somme des commandes payées)
        $revenue_labels = [];
        $revenue_values = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $start = $date->copy()->startOfDay();
            $end = $date->copy()->endOfDay();
            $sum = Order::where('statut_paiement', 'paye')
                ->whereBetween('created_at', [$start, $end])
                ->sum('montant_total');
            $revenue_labels[] = $date->format('d M');
            $revenue_values[] = (float) $sum;
        }

        // Répartition des commandes par statut
        $order_status_counts = Order::selectRaw('statut, count(*) as c')
            ->groupBy('statut')
            ->pluck('c', 'statut')
            ->toArray();
        $order_status_counts = array_merge(['en_attente' => 0, 'livre' => 0, 'installe' => 0], $order_status_counts);

        return view('admin.dashboard', compact('stats', 'dernieres_commandes', 'revenue_labels', 'revenue_values', 'order_status_counts'));
    }
}
