<?php

return [
    // Email(s) recevant les notifications internes (nouvelle inscription, nouvelle commande).
    // Séparer plusieurs adresses par une virgule dans .env si besoin (ex: "a@x.com,b@x.com").
    'admin_notification_email' => env('ADMIN_NOTIFICATION_EMAIL', 'pialoatech@gmail.com'),

    // Clé API Google Maps (JavaScript API + Places API activées) pour la sélection
    // de localisation sur le formulaire de commande.
    'google_maps_api_key' => env('GOOGLE_MAPS_API_KEY'),
];
