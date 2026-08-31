#!/bin/bash
set -e

cd /var/www/html

# Génère APP_KEY si absent (utile en dev ; en prod, définissez APP_KEY via Secret k8s)
if [ -z "$APP_KEY" ]; then
    echo "[entrypoint] APP_KEY manquant, génération..."
    php artisan key:generate --force
fi

# Lien symbolique storage -> public (idempotent)
php artisan storage:link || true

# Caches (routes/config/vues) — accélère nettement les perfs en production.
# NB : les migrations ne sont volontairement PAS lancées ici : elles sont gérées
# par un Job Kubernetes dédié (k8s/migrate-job.yaml) exécuté avant/à part du rollout,
# pour éviter que plusieurs pods ne migrent en même temps lors d'un scale-up.
if [ "$APP_ENV" = "production" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan event:cache
fi

exec "$@"
