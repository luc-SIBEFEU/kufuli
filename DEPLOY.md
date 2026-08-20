# Déploiement — Docker & Kubernetes

## 1. Développement local (Docker Compose)

```bash
cp .env.example .env
# Adapter DB_HOST=mysql, MAIL_HOST=mailhog, MAIL_PORT=1025 (déjà pré-remplis dans docker-compose.yml)

docker compose up -d --build

docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link
```

- Site : http://localhost:8080
- phpMyAdmin : http://localhost:8081
- MailHog (emails interceptés, dont le pro-forma) : http://localhost:8025

## 2. Construire et publier l'image Docker

```bash
docker build -t REGISTRY/kufuli-app:1.0.0 .
docker push REGISTRY/kufuli-app:1.0.0
```

Remplacez `REGISTRY` par votre registre (Docker Hub, GitHub Container Registry,
DigitalOcean Container Registry, ECR, GCR...). Pensez à créer un secret
`imagePullSecrets` dans le cluster si le registre est privé :

```bash
kubectl create secret docker-registry regcred \
  --namespace=kufuli \
  --docker-server=REGISTRY \
  --docker-username=USER --docker-password=TOKEN
```

Puis référencer `imagePullSecrets: [{name: regcred}]` dans les manifests Deployment/Job.

## 3. Prérequis du cluster Kubernetes

- Un **ingress-controller nginx** installé (`ingress-nginx`)
- **cert-manager** installé + un `ClusterIssuer` `letsencrypt-prod` configuré (TLS automatique)
- (Optionnel mais recommandé pour l'autoscaling) **metrics-server** installé, requis par `k8s/09-hpa.yaml`

## 4. Déploiement

```bash
# 1. Namespace + config
kubectl apply -f k8s/00-namespace.yaml
kubectl apply -f k8s/01-configmap.yaml

# 2. Secret — via kubectl (jamais le template avec de vraies valeurs commité en Git)
kubectl create secret generic kufuli-secret --namespace=kufuli \
  --from-literal=APP_KEY='base64:...' \
  --from-literal=DB_USERNAME='kufuli' \
  --from-literal=DB_PASSWORD='...' \
  --from-literal=DB_ROOT_PASSWORD='...' \
  --from-literal=MAIL_HOST='smtp.gmail.com' \
  --from-literal=MAIL_USERNAME='pialoatech@gmail.com' \
  --from-literal=MAIL_PASSWORD='...' \
  --from-literal=AANGARAA_PAY_API_URL='https://...' \
  --from-literal=AANGARAA_PAY_APP_KEY='...'

# 3. Stockage + base de données
kubectl apply -f k8s/03-storage.yaml
kubectl apply -f k8s/04-mysql.yaml
kubectl wait --for=condition=ready pod -l app=kufuli-mysql --namespace=kufuli --timeout=120s

# 4. Migrations (remplacer REGISTRY/TAG dans le fichier ou via kustomize/sed avant apply)
sed -e 's#REGISTRY/kufuli-app:TAG#REGISTRY/kufuli-app:1.0.0#' k8s/05-migrate-job.yaml | kubectl apply -f -
kubectl wait --for=condition=complete job/kufuli-migrate --namespace=kufuli --timeout=120s
kubectl delete job kufuli-migrate --namespace=kufuli

# 5. Application
sed -e 's#REGISTRY/kufuli-app:TAG#REGISTRY/kufuli-app:1.0.0#' k8s/06-deployment.yaml | kubectl apply -f -
kubectl apply -f k8s/07-service.yaml
kubectl apply -f k8s/08-ingress.yaml
kubectl apply -f k8s/09-hpa.yaml
```

Vérifications :

```bash
kubectl get pods -n kufuli
kubectl logs -f deploy/kufuli-app -n kufuli
kubectl get ingress -n kufuli   # attendre l'adresse IP + certificat TLS "Ready"
```

## 5. Mise à jour d'une nouvelle version

```bash
docker build -t REGISTRY/kufuli-app:1.0.1 .
docker push REGISTRY/kufuli-app:1.0.1
sed -e 's#REGISTRY/kufuli-app:TAG#REGISTRY/kufuli-app:1.0.1#' k8s/05-migrate-job.yaml | kubectl apply -f -
kubectl wait --for=condition=complete job/kufuli-migrate -n kufuli --timeout=120s
kubectl delete job kufuli-migrate -n kufuli
kubectl set image deployment/kufuli-app kufuli-app=REGISTRY/kufuli-app:1.0.1 -n kufuli
kubectl rollout status deployment/kufuli-app -n kufuli
```

## 6. Recommandations avant la mise en production

1. **Stockage des fichiers uploadés** : basculer `FILESYSTEM_DISK` vers `s3`
   (S3 / DigitalOcean Spaces / Cloudflare R2) plutôt que le PVC fourni — évite les
   limites de `ReadWriteOnce` et permet de scaler l'app sans souci (voir
   `k8s/06-deployment.yaml` pour le détail des 3 options).
2. **Base de données managée** plutôt que le StatefulSet MySQL fourni (voir
   `k8s/04-mysql.yaml`) — sauvegardes automatiques, haute dispo, patchs gérés.
3. **Secrets** : préférer Sealed Secrets / External Secrets Operator + un vrai
   gestionnaire de secrets à des `Secret` Kubernetes bruts en prod.
4. **Webhook Aangaraa Pay** : sécuriser `PaymentController::callback()` avec une
   vérification de signature avant mise en production (actuellement non vérifié —
   voir le commentaire dans le contrôleur).
5. **Sauvegardes** : planifier un CronJob `mysqldump` (ou snapshot du provider managé)
   si vous gardez MySQL en cluster.

pipeline => deploiement automatique (github)
code yaml
   analyse
   build
   deploiement