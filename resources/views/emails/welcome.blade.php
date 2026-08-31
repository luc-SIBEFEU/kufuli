<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bienvenue chez Kufuli</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f6f9; padding:30px; margin:0;">
    <div style="max-width:600px;margin:0 auto;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.1);">
        <div style="background:#0e3a4c;padding:20px;text-align:center;">
            <span style="color:#29b6e8;font-size:22px;font-weight:bold;">KUFULI</span>
            <span style="color:#fff;font-size:12px;display:block;letter-spacing:2px;">SMARTLOCK</span>
        </div>

        <div style="padding:30px;">
            <h2 style="color:#0e3a4c;margin-top:0;">Bienvenue, {{ $user->name }} !</h2>
            <p>Votre compte Kufuli a bien été créé. Vous pouvez dès à présent parcourir
            notre catalogue de serrures connectées et passer votre première commande.</p>

            <table style="width:100%;border-collapse:collapse;margin:20px 0;">
                <tr style="background:#f4f6f9;">
                    <td style="padding:10px;border:1px solid #e0e0e0;">Nom</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">{{ $user->name }}</td>
                </tr>
                <tr>
                    <td style="padding:10px;border:1px solid #e0e0e0;">Email</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">{{ $user->email }}</td>
                </tr>
                @if($user->phone)
                <tr style="background:#f4f6f9;">
                    <td style="padding:10px;border:1px solid #e0e0e0;">Téléphone</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">{{ $user->phone }}</td>
                </tr>
                @endif
            </table>

            <div style="text-align:center;margin:30px 0;">
                <a href="{{ route('products.index') }}"
                   style="background:#29b6e8;color:#fff;padding:12px 28px;border-radius:5px;
                          text-decoration:none;font-weight:bold;">Découvrir nos produits</a>
            </div>

            <p style="font-size:13px;color:#777;">
                Besoin d'aide ? Contactez-nous au +237 652206783 ou par email à
                pialoatech@gmail.com.
            </p>
        </div>

        <div style="background:#0e3a4c;color:#cfe8f3;padding:15px;text-align:center;font-size:12px;">
            Kufuli — Un produit Pialoa Tech · pialoatech@gmail.com · +237 652206783
        </div>
    </div>
</body>
</html>
