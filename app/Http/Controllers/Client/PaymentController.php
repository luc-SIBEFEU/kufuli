<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Intégration Aangaraa Pay en appel HTTP direct (pas de dépendance composer),
 * pour éviter le blocage de compatibilité du package "zaz-aangaraa/pay"
 *
 * Endpoint confirmé (doc "Test API" du site aangaraa-pay.com) :
 * POST {AANGARAA_PAY_API_URL}/api/v1/no_redirect/payment
 * Auth : "app_key" envoyé DANS le body JSON (pas de header Bearer).
 *
 * Configuration : config/aangaraa-pay.php (variables AANGARAA_PAY_* dans .env).
 * ⚠️ Le nom exact du/des champ(s) renvoyés par la réponse de succès n'est pas
 * encore confirmé : à vérifier via les logs (Log::info) au premier essai réel.
 */
class PaymentController extends Controller
{
    // Affiche l'écran de paiement (récap + choix opérateur MTN/Orange)
    public function show(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        $order->load('items.product');

        return view('client.orders.pay', compact('order'));
    }

    // Initie le paiement via Aangaraa Pay et envoie un pro-forma par mail
    public function initiate(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $data = request()->validate([
            'operateur' => 'required|in:MTN_Cameroon,Orange_Cameroon',
            'telephone' => 'required|string|max:20',
        ]);

        $transactionId = 'CMD-'.$order->id.'-'.Str::random(8);

        $notifyUrl = route('client.orders.payment.callback', $order);

        //données du paiement à envoyer à Aangaraa Pay 
        $payload = [
            'phone_number' => '237'.$data['telephone'],
            'amount' => (string) $order->montant_total,
            'description' => 'Commande Kufuli #'.$order->id,
            'app_key' => config('aangaraa-pay.app_key'),
            'transaction_id' => $transactionId,
            'return_url' => $notifyUrl,
            'notify_url' => $notifyUrl,
            'operator' => $data['operateur'],
            'devise_id' => 'XAF',
        ];

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->timeout(20)
              ->post(rtrim(config('aangaraa-pay.api_url'), '/').'/api/v1/no_redirect/payment', $payload);

            if ($response->failed()) {
                Log::error('Aangaraa Pay: échec initiation', ['status' => $response->status(), 'body' => $response->body()]);

                // Raison en cas d'échec de paiement : on tente de l'extraire du message renvoyé par Aangaraa Pay.
                $raison = $response->json('data.message') ?? $response->json('message');
                if ($raison && str_contains($raison, '::')) {
                    $raison = trim(explode('::', $raison, 2)[1]);
                }

                $message = $raison
                    ? "Le paiement n'a pas pu être initié : {$raison}"
                    : "Le paiement n'a pas pu être initié. Réessayez ou contactez le support.";

                return back()->withErrors(['telephone' => $message]);
            }

            // Confirmé par les logs de test : la réponse a la forme
            // {"statusCode":201,"message":"...","data":{"payToken":"...","status":"PENDING"}}
            Log::info('Aangaraa Pay: initiation OK', ['status' => $response->status(), 'body' => $response->body()]);

            $order->update([
                'reference_transaction' => $response->json('data.payToken', $transactionId),
            ]);
        } catch (\Throwable $e) {
            Log::error('Aangaraa Pay: exception', ['message' => $e->getMessage()]);

            return back()->withErrors(['telephone' => 'Service de paiement momentanément indisponible.']);
        }

        // Envoi du pro-forma par mail au client
        try {
            Mail::to($order->user->email)->send(new \App\Mail\ProFormaMail($order->load('items.product')));
        } catch (\Throwable $e) {
            // On n'échoue pas la commande si l'email ne part pas : on log seulement.
            Log::warning('Pro-forma non envoyé', ['order_id' => $order->id, 'message' => $e->getMessage()]);
        }

        return redirect()->route('client.orders.index')
            ->with('success', 'Paiement initié. Validez la demande reçue sur votre téléphone, puis un pro-forma vous sera envoyé par email.');
    }

    // Vérification manuelle du statut d'un paiement auprès d'Aangaraa Pay
    public function checkStatus(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if (! $order->reference_transaction) {
            return back()->withErrors(['telephone' => "Aucun paiement n'a encore été initié pour cette commande."]);
        }

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->timeout(20)->post(
                rtrim(config('aangaraa-pay.api_url'), '/').'/api/v1/aangaraa_check_status',
                [
                    'payToken' => $order->reference_transaction,
                    'app_key' => config('aangaraa-pay.app_key'),
                ]
            );

            Log::info('Aangaraa Pay: check_status', ['status' => $response->status(), 'body' => $response->body()]);

            if ($response->failed()) {
                return back()->withErrors(['telephone' => 'Impossible de vérifier le statut pour le moment.']);
            }

            $statut = $response->json('status');
            $payerMessage = $response->json('payerMessage') ?? $response->json('message');

            if (in_array($statut, ['SUCCESSFUL', 'SUCCESS'], true)) {
                $order->update(['statut_paiement' => 'paye']);

                return back()->with('success', 'Paiement confirmé, merci !');
            } elseif ($statut === 'FAILED') {
                $order->update(['statut_paiement' => 'echoue']);

                return back()->withErrors(['telephone' => 'Paiement échoué'.($payerMessage ? " : {$payerMessage}" : '.')]);
            }

            return back()->with('success', "Statut du paiement : {$statut}");
        } catch (\Throwable $e) {
            Log::error('Aangaraa Pay: check_status exception', ['message' => $e->getMessage()]);

            return back()->withErrors(['telephone' => 'Service de paiement momentanément indisponible.']);
        }
    }

    // Webhook de notification Aangaraa Pay (appelé par leur serveur après confirmation)
    public function callback(Order $order)
    {
        // ⚠️ En production : vérifier une signature / secret partagé avant de faire confiance
        // à cette requête (ex. en-tête X-Aangaraa-Signature), sinon n'importe qui pourrait
        // marquer une commande comme payée.

        // On logue tout le payload reçu 
        Log::info('Aangaraa Pay: webhook reçu', ['order_id' => $order->id, 'payload' => request()->all()]);

        $statut = request()->input('status');

        if (in_array($statut, ['SUCCESSFUL', 'SUCCESS', 'success', 'paid'], true)) {
            $order->update(['statut_paiement' => 'paye']);
        } elseif (in_array($statut, ['FAILED', 'failed'], true)) {
            $order->update(['statut_paiement' => 'echoue']);
        } else {
            Log::warning('Aangaraa Pay: webhook avec statut non reconnu', ['order_id' => $order->id, 'status' => $statut]);
        }

        return response()->json(['ok' => true]);
    }
}