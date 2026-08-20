<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle commande</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f6f9; padding:30px; margin:0;">
    <div style="max-width:600px;margin:0 auto;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.1);">
        <div style="background:#0e3a4c;padding:20px;text-align:center;">
            <span style="color:#29b6e8;font-size:22px;font-weight:bold;">KUFULI</span>
            <span style="color:#fff;font-size:12px;display:block;letter-spacing:2px;">ADMIN — NOUVELLE COMMANDE</span>
        </div>

        <div style="padding:30px;">
            <h2 style="color:#0e3a4c;margin-top:0;">Commande #{{ $order->id }}</h2>
            <p>Une nouvelle commande vient d'être passée sur la plateforme.</p>

            <table style="width:100%;border-collapse:collapse;margin:20px 0;">
                <tr style="background:#f4f6f9;">
                    <td style="padding:10px;border:1px solid #e0e0e0;font-weight:bold;">Produit</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">{{ $order->product->nom }}</td>
                </tr>
                <tr>
                    <td style="padding:10px;border:1px solid #e0e0e0;font-weight:bold;">Quantité</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">{{ $order->quantite }}</td>
                </tr>
                <tr style="background:#f4f6f9;">
                    <td style="padding:10px;border:1px solid #e0e0e0;font-weight:bold;">Forfait</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">
                        {{ $order->forfait === 'achat_installation' ? 'Achat + installation' : 'Achat seul' }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px;border:1px solid #e0e0e0;font-weight:bold;">Destinataire</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">
                        {{ $order->user->name }}<br>
                        <span style="color:#777;">{{ $order->user->phone ?? 'Pas de téléphone renseigné' }} · {{ $order->user->email }}</span>
                    </td>
                </tr>
                <tr style="background:#f4f6f9;">
                    <td style="padding:10px;border:1px solid #e0e0e0;font-weight:bold;">Localisation</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">
                        {{ $order->ville }}, {{ $order->quartier }}
                        @if($order->adresse_complete)
                            <br><span style="color:#777;">{{ $order->adresse_complete }}</span>
                        @endif
                        @if($order->latitude && $order->longitude)
                            <br>
                            <a href="https://www.google.com/maps?q={{ $order->latitude }},{{ $order->longitude }}"
                               style="color:#29b6e8;">Voir sur Google Maps &rarr;</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px;border:1px solid #e0e0e0;font-weight:bold;">Mode de paiement</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">
                        {{ $order->mode_paiement === 'en_ligne' ? 'Paiement en ligne (Aangaraa Pay)' : 'Sur place / au siège' }}
                    </td>
                </tr>
                <tr style="background:#f4f6f9;">
                    <td style="padding:10px;border:1px solid #e0e0e0;font-weight:bold;">Montant total</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;font-weight:bold;color:#0e3a4c;">
                        {{ number_format($order->montant_total, 0, ',', ' ') }} FCFA
                    </td>
                </tr>
            </table>

            <div style="text-align:center;margin:30px 0;">
                <a href="{{ route('admin.orders.index') }}"
                   style="background:#29b6e8;color:#fff;padding:12px 28px;border-radius:5px;
                          text-decoration:none;font-weight:bold;">Voir dans le back-office</a>
            </div>
        </div>

        <div style="background:#0e3a4c;color:#cfe8f3;padding:15px;text-align:center;font-size:12px;">
            Notification automatique — Back-office Kufuli
        </div>
    </div>
</body>
</html>
