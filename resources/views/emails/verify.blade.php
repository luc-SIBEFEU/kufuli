<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmez votre adresse email</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f6f9; padding:30px; margin:0;">
    <div style="max-width:600px;margin:0 auto;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.1);">
        <div style="background:#0e3a4c;padding:20px;text-align:center;">
            <span style="color:#29b6e8;font-size:22px;font-weight:bold;">KUFULI</span>
            <span style="color:#fff;font-size:12px;display:block;letter-spacing:2px;">SMARTLOCK</span>
        </div>

        <div style="padding:30px;">
            <h2 style="color:#0e3a4c;margin-top:0;">Bonjour {{ $user->name }},</h2>
            <p>Merci de vous être inscrit(e) sur Kufuli. Pour activer pleinement votre compte
            et pouvoir passer commande, merci de confirmer votre adresse email en cliquant sur le bouton ci-dessous.</p>

            <div style="text-align:center;margin:30px 0;">
                <a href="{{ $url }}"
                   style="background:#29b6e8;color:#fff;padding:12px 28px;border-radius:5px;
                          text-decoration:none;font-weight:bold;">Confirmer mon adresse email</a>
            </div>

            <p style="font-size:13px;color:#777;">
                Ce lien est valable 60 minutes. Si vous n'êtes pas à l'origine de cette inscription,
                vous pouvez ignorer cet email.
            </p>
            <p style="font-size:12px;color:#aaa;word-break:break-all;">
                Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur :<br>{{ $url }}
            </p>
        </div>

        <div style="background:#0e3a4c;color:#cfe8f3;padding:15px;text-align:center;font-size:12px;">
            Kufuli — Un produit Pialoa Tech · pialoatech@gmail.com · +237 652206783
        </div>
    </div>
</body>
</html>
