<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Pro-forma Kufuli</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f6f9; padding:30px; margin:0;">
    <div style="max-width:600px;margin:0 auto;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.1);">
        <div style="background:#0e3a4c;padding:20px;text-align:center;">
            <span style="color:#29b6e8;font-size:22px;font-weight:bold;">KUFULI</span>
            <span style="color:#fff;font-size:12px;display:block;letter-spacing:2px;">SMARTLOCK</span>
        </div>

        <div style="padding:30px;">
            <h2 style="color:#0e3a4c;margin-top:0;">Facture pro-forma</h2>
            <p>Bonjour {{ $order->user->name }},</p>
            <p>Merci pour votre commande. Voici le récapitulatif de votre facture pro-forma n°<strong>{{ $order->id }}</strong> :</p>

            <table style="width:100%;border-collapse:collapse;margin:20px 0;">
                <tr style="background:#f4f6f9;">
                    <td style="padding:10px;border:1px solid #e0e0e0;">Produit</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">{{ $order->product->nom }}</td>
                </tr>
                <tr>
                    <td style="padding:10px;border:1px solid #e0e0e0;">Quantité</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">{{ $order->quantite }}</td>
                </tr>
                <tr style="background:#f4f6f9;">
                    <td style="padding:10px;border:1px solid #e0e0e0;">Forfait</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">
                        {{ $order->forfait === 'achat_installation' ? 'Achat + installation' : 'Achat seul' }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px;border:1px solid #e0e0e0;">Livraison</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">{{ $order->ville }}, {{ $order->quartier }}</td>
                </tr>
                <tr style="background:#f4f6f9;">
                    <td style="padding:10px;border:1px solid #e0e0e0;font-weight:bold;">Montant total</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;font-weight:bold;color:#0e3a4c;">
                        {{ number_format($order->montant_total, 0, ',', ' ') }} FCFA
                    </td>
                </tr>
                @if($order->reference_transaction)
                <tr>
                    <td style="padding:10px;border:1px solid #e0e0e0;">Référence transaction</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">{{ $order->reference_transaction }}</td>
                </tr>
                @endif
            </table>

            <p style="font-size:13px;color:#777;">
                Ce document est une facture pro-forma et ne constitue pas une preuve de paiement définitive.
                Vous recevrez une confirmation dès que le paiement sera validé.
            </p>
        </div>

        <div style="background:#0e3a4c;color:#cfe8f3;padding:15px;text-align:center;font-size:12px;">
            Kufuli — Un produit Pialoa Tech · pialoatech@gmail.com · +237 652206783
        </div>
    </div>
</body>
</html>
