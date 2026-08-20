# Kufuli — Site + Boutique en ligne (Laravel)

Code source applicatif du site **Kufuli Smartlock** (produit **Pialoa Tech**) :
site vitrine, boutique de serrures connectées, espace client et back-office admin.


## 1. Installation

```bash
# 1. Créer un projet Laravel vierge
composer create-project laravel/laravel:^11.0 kufuli
cd kufuli

# 2. Copier le contenu de ce dossier par-dessus (fusionner app/, database/, routes/,
#    resources/, config/, bootstrap/app.php, .env.example, composer.json -> merger les deps)

# 3. Installer les dépendances
composer install
# NB : le package "zaz-aangaraa/pay" n'est PAS utilisé (branche dev-main incompatible
# avec Laravel 11 au moment de l'écriture). L'intégration Aangaraa Pay se fait en appel
# HTTP direct via config/aangaraa-pay.php (cf. section 3 ci-dessous).

# 4. Configuration
cp .env.example .env
php artisan key:generate
# -> renseigner DB_*, MAIL_*, AANGARAA_PAY_* dans .env

# 5. Base de données
php artisan migrate --seed
# Crée un compte admin : admin@kufulis.com / password  (à changer immédiatement)

# 6. Lien symbolique pour les fichiers uploadés (images produits/événements/avatars)
php artisan storage:link

# 7. Lancer le serveur
php artisan serve
```

## 2. Structure fonctionnelle

### Front public
- `/` Accueil, `/a-propos` À propos
- `/produits`, `/produits/{id}` — catalogue + commentaires visiteurs
- `/actualites`, `/actualites/{id}` — actualités/événements
- `/connexion`, `/inscription`

### Espace client (`/client/...`, connexion requise)
- Profil (nom, tél, domicile, avatar)
- Mes commandes + création de commande :
  - choix produit, quantité, case "inclure l'installation" (recalcul JS du total)
  - livraison : ville, quartier **+ localisation précise sur carte Google Maps**
    (recherche d'adresse, glisser-déposer du repère, géolocalisation navigateur)
  - mode : **sur place** (achat au siège) ou **en ligne** via Aangaraa Pay
    (MTN Mobile Money / Orange Money), avec envoi d'un pro-forma par email
  - **statut de paiement** (en attente / payé / échoué) et **moyen de paiement**
    affichés sur chaque commande

### Emails automatiques
- **Bienvenue** — envoyé au client à la création de son compte
  (`App\Mail\WelcomeMail`)
- **Notification admin — nouvelle inscription** — envoyé à
  `ADMIN_NOTIFICATION_EMAIL` avec les coordonnées du nouveau client
  (`App\Mail\AdminNewClientMail`)
- **Notification admin — nouvelle commande** — envoyé à
  `ADMIN_NOTIFICATION_EMAIL` avec produit, quantité, destinataire, localisation
  et forfait (`App\Mail\AdminNewOrderMail`)
- **Pro-forma** — envoyé au client après initiation d'un paiement en ligne
  (`App\Mail\ProFormaMail`, déjà en place)

Configurer `ADMIN_NOTIFICATION_EMAIL` dans `.env` (plusieurs adresses possibles,
séparées par une virgule).

### Back-office admin (`/admin/...`, rôle admin requis)
- Tableau de bord (statistiques)
- CRUD Produits (nom, description, type, fonctionnalités, prix unitaire, prix installation, image)
- CRUD Événements (nom, description, date, image)
- Modération des commentaires (afficher/masquer/supprimer)
- Gestion des commandes avec filtre par statut (en attente / livré / installé)
- Gestion des clients (suspendre / lever la suspension)

## 3. Points à finaliser côté développeur


1. **Email pro-forma** : implémenté (`app/Mail/ProFormaMail.php` + vue
   `resources/views/emails/proforma.blade.php`), envoyé automatiquement dans
   `PaymentController::initiate()` juste après l'initiation du paiement en ligne.
   Pour l'activer, configurez un vrai serveur SMTP dans `.env` :
   ```
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.gmail.com        # ou Mailtrap/SendGrid/Brevo en dev/prod
   MAIL_PORT=587
   MAIL_USERNAME=contact@pialoa-tech.com
   MAIL_PASSWORD=xxxx              # mot de passe d'application, pas le mot de passe du compte
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS="contact@pialoa-tech.com"
   MAIL_FROM_NAME="Kufuli"
   ```
3. **Assets** : les logos fournis sont dans `public/assets/img/` — à remplacer par les
   fichiers officiels haute résolution si besoin.
4. **Google Maps** : créez une clé API sur https://console.cloud.google.com
   (activer les API "Maps JavaScript API" et "Places API"), restreignez-la à votre
   domaine, puis renseignez `GOOGLE_MAPS_API_KEY` dans `.env`. Sans clé, le
   formulaire de commande reste utilisable (ville/quartier en texte libre) mais
   la carte ne s'affiche pas.
5. **Sécurité webhook** : la route de callback paiement (`/commandes/{order}/payment/callback`)
   doit être sécurisée (vérification de signature) avant mise en production.

Toute la syntaxe PHP de ce dossier a été validée (`php -l`) et les templates Blade
vérifiés (équilibrage des directives `@section/@endsection`, `@if/@endif`, etc.).

## 4. Déploiement en ligne (GitHub Actions)

Un workflow CI/CD est prêt dans [.github/workflows/deploy.yml](.github/workflows/deploy.yml).
Il automatise :
- le checkout du code
- l’installation de PHP + Node
- les dépendances Composer et npm
- le build des assets Vite
- les tests Laravel
- le déploiement sur un VPS distant via SSH + rsync
- les commandes post-déploiement : migrations, cache, storage link, redémarrage du service

### Secrets requis dans GitHub

Dans le dépôt GitHub, aller dans Settings > Secrets and variables > Actions, puis ajouter :

```bash
DEPLOY_HOST=ip_ou_domaine_du_serveur
DEPLOY_PORT=22
DEPLOY_USER=nom_utilisateur_ssh
DEPLOY_PATH=/var/www/kufuli
DEPLOY_SSH_PRIVATE_KEY="-----BEGIN OPENSSH PRIVATE KEY----- ... -----END OPENSSH PRIVATE KEY-----"
DEPLOY_KNOWN_HOSTS="ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAI..."
```

### Exemple d’ajout de la clé SSH

```bash
ssh-keygen -t ed25519 -C "github-actions@kufuli"
cat ~/.ssh/id_ed25519.pub
```

Puis ajouter la clé publique sur le serveur dans `~/.ssh/authorized_keys` et la clé privée dans `DEPLOY_SSH_PRIVATE_KEY`.

### Exemple de collecte du known_hosts

```bash
ssh-keyscan -H votre-domaine-ou-ip
```

### Déclenchement

Le workflow se lance automatiquement à chaque push sur la branche `main`.
Il est aussi possible de le lancer manuellement via l’onglet "Actions" de GitHub.

## 5. Déploiement Docker + Kubernetes

Voir **[DEPLOY.md](./DEPLOY.md)** pour :
- `docker-compose.yml` (environnement de dev local avec MySQL, phpMyAdmin, MailHog)
- `Dockerfile` (image de production PHP-FPM + Nginx + Supervisor)
- `k8s/` (manifests Kubernetes : Deployment, Service, Ingress TLS, ConfigMap/Secret,
  Job de migration, stockage persistant, autoscaling)

**[Rapport de Conception](main.pdf)**
