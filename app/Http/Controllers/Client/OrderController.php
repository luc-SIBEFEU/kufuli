<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function index()
    {
        $commandes = auth()->user()->orders()->with('product')->latest()->paginate(10);
        return view('client.orders.index', compact('commandes'));
    }

    public function create(Request $request)
    {
        $produits = Product::where('actif', true)->get();
        $produitSelectionne = $request->filled('product_id')
            ? Product::find($request->integer('product_id'))
            : null;

        return view('client.orders.create', compact('produits', 'produitSelectionne'));
    }

    // Étape 1 : création de la commande (choix produit / forfait / livraison + localisation)
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantite' => 'required|integer|min:1',
            'installation' => 'nullable|boolean', // case à cocher "inclure l'installation"
            'ville' => 'required|string|max:255',
            'quartier' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'adresse_complete' => 'nullable|string|max:500',
            'mode_paiement' => 'required|in:sur_place,en_ligne',
        ]);

        $product = Product::findOrFail($data['product_id']);
        $forfait = $request->boolean('installation') ? 'achat_installation' : 'achat';
        $montant = Order::calculerMontant($product, $data['quantite'], $forfait);

        $order = auth()->user()->orders()->create([
            'product_id' => $product->id,
            'quantite' => $data['quantite'],
            'forfait' => $forfait,
            'ville' => $data['ville'],
            'quartier' => $data['quartier'],
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'adresse_complete' => $data['adresse_complete'] ?? null,
            'mode_paiement' => $data['mode_paiement'],
            'montant_total' => $montant,
            'statut' => 'en_attente',
            'statut_paiement' => 'en_attente',
        ]);

        // Notification admin : nouvelle commande (produit, quantité, destinataire, localisation, forfait)
        try {
            Mail::to(explode(',', config('kufuli.admin_notification_email')))
                ->send(new \App\Mail\AdminNewOrderMail($order->load(['product', 'user'])));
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
        return view('client.orders.show', compact('order'));
    }

    private function authorizeOwnership(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 403);
    }
}
