<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = auth()->user()->orders()->with('items.product')->latest();

        // Onglet "Archivées" / "Actives" (actives par défaut)
        $ongletArchive = $request->boolean('archive');
        $ongletArchive ? $query->archived() : $query->active();

        $commandes = $query->paginate(10)->withQueryString();

        return view('client.orders.index', compact('commandes', 'ongletArchive'));
    }

    // Étape 1 : récapitulatif du panier + formulaire de livraison/paiement avant validation
    public function create(Request $request)
    {
        if (Cart::isEmpty()) {
            return redirect()->route('cart.index')->with('success', 'Votre panier est vide. Ajoutez un produit avant de commander.');
        }

        $lignes = Cart::items();
        $total = $lignes->sum('sous_total');

        return view('client.orders.create', compact('lignes', 'total'));
    }

    // Étape 2 : création de la commande (une ou plusieurs lignes) + livraison + paiement choisi
    public function store(Request $request)
    {
        if (Cart::isEmpty()) {
            return redirect()->route('cart.index')->with('success', 'Votre panier est vide.');
        }

        $data = $request->validate([
            'ville' => 'required|string|max:255',
            'quartier' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'adresse_complete' => 'nullable|string|max:500',
            'mode_paiement' => 'required|in:sur_place,en_ligne',
        ]);

        $lignesPanier = Cart::items();
        if ($lignesPanier->isEmpty()) {
            return redirect()->route('cart.index')->with('success', 'Votre panier est vide.');
        }

        $order = DB::transaction(function () use ($data, $lignesPanier) {
            $order = auth()->user()->orders()->create([
                'ville' => $data['ville'],
                'quartier' => $data['quartier'],
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'adresse_complete' => $data['adresse_complete'] ?? null,
                'mode_paiement' => $data['mode_paiement'],
                'montant_total' => 0,
                'statut' => 'en_attente',
                'statut_paiement' => 'en_attente',
            ]);

            foreach ($lignesPanier as $ligne) {
                $product = $ligne['product'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantite' => $ligne['quantite'],
                    'forfait' => $ligne['forfait'],
                    'prix_unitaire' => $product->prix_unitaire,
                    'prix_installation' => $ligne['forfait'] === 'achat_installation' ? $product->prix_installation : 0,
                    'sous_total' => $ligne['sous_total'],
                ]);
            }

            $order->recalculerMontantTotal();

            return $order;
        });

        Cart::clear();

        // Notification admin : nouvelle commande (produits, quantités, destinataire, localisation)
        try {
            Mail::to(explode(',', config('kufuli.admin_notification_email')))
                ->send(new \App\Mail\AdminNewOrderMail($order->load(['items.product', 'user'])));
        } catch (\Throwable $e) {
            Log::warning('Notification admin (commande) non envoyée', ['order_id' => $order->id, 'message' => $e->getMessage()]);
        }

        // Achat sur place : la commande est enregistrée, paiement au retrait/siège
        if ($data['mode_paiement'] === 'sur_place') {
            return redirect()->route('client.orders.index')
                ->with('success', "Commande enregistrée. Merci de passer au siège pour finaliser l'achat.");
        }

        // Paiement en ligne : on redirige vers l'étape de paiement Aangaraa Pay
        return redirect()->route('client.orders.pay', $order);
    }

    public function show(Order $order)
    {
        $this->authorizeOwnership($order);
        $order->load('items.product');
        return view('client.orders.show', compact('order'));
    }

    // Archive une commande (masquée de la liste "Actives", conservée en historique)
    public function archive(Order $order)
    {
        $this->authorizeOwnership($order);
        $order->update(['archived_at' => now()]);

        return back()->with('success', 'Commande archivée.');
    }

    public function unarchive(Order $order)
    {
        $this->authorizeOwnership($order);
        $order->update(['archived_at' => null]);

        return back()->with('success', 'Commande restaurée.');
    }

    private function authorizeOwnership(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 403);
    }
}
