<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle inscription</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f6f9; padding:30px; margin:0;">
    <div style="max-width:600px;margin:0 auto;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.1);">
        <div style="background:#0e3a4c;padding:20px;text-align:center;">
            <span style="color:#29b6e8;font-size:22px;font-weight:bold;">KUFULI</span>
            <span style="color:#fff;font-size:12px;display:block;letter-spacing:2px;">ADMIN — NOUVELLE INSCRIPTION</span>
        </div>

        <div style="padding:30px;">
            <h2 style="color:#0e3a4c;margin-top:0;">Nouveau client inscrit</h2>
            <p>Un nouveau compte client vient d'être créé sur la plateforme.</p>

            <table style="width:100%;border-collapse:collapse;margin:20px 0;">
                <tr style="background:#f4f6f9;">
                    <td style="padding:10px;border:1px solid #e0e0e0;font-weight:bold;">Nom</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">{{ $user->name }}</td>
                </tr>
                <tr>
                    <td style="padding:10px;border:1px solid #e0e0e0;font-weight:bold;">Email</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">{{ $user->email }}</td>
                </tr>
                <tr style="background:#f4f6f9;">
                    <td style="padding:10px;border:1px solid #e0e0e0;font-weight:bold;">Téléphone</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">{{ $user->phone ?? '—' }}</td>
                </tr>
                <tr>
                    <td style="padding:10px;border:1px solid #e0e0e0;font-weight:bold;">Domicile</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">{{ $user->domicile ?? '—' }}</td>
                </tr>
                <tr style="background:#f4f6f9;">
                    <td style="padding:10px;border:1px solid #e0e0e0;font-weight:bold;">Date d'inscription</td>
                    <td style="padding:10px;border:1px solid #e0e0e0;">{{ $user->created_at->format('d/m/Y à H:i') }}</td>
                </tr>
            </table>
        </div>

        <div style="background:#0e3a4c;color:#cfe8f3;padding:15px;text-align:center;font-size:12px;">
            Notification automatique — Back-office Kufuli
        </div>
    </div>
</body>
</html>
