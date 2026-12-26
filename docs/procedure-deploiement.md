# Procédure de déploiement

## 1. Lancement (version 1.0.0)

```powershell
Copy-Item .env.example .env
docker compose config
docker build --pull -t mon-app-php:1.0.0 .
docker compose up -d
```

Vérifier les trois endpoints :

- `http://localhost:8080/`
- `http://localhost:8080/info.php`
- `http://localhost:8080/health.php`

## 2. Diagnostic

```powershell
docker compose ps
docker compose logs --tail 30 web
docker inspect --format "{{json .State.Health}}" $(docker compose ps -q web)
Invoke-RestMethod http://localhost:8080/health.php
```

## 3. Mise à jour vers 1.1.0

1. Modifier un texte visible dans `index.php`
2. Construire et déployer la version `1.1.0` :
   ```powershell
   docker build -t mon-app-php:1.1.0 .
   $env:APP_VERSION="1.1.0"
   docker compose up -d
   docker compose ps
   ```
3. Publier les deux tags sur le registre :
   ```powershell
   $DockerUser = "<utilisateur>"
   docker tag mon-app-php:1.0.0 "$DockerUser/mon-app-php:1.0.0"
   docker tag mon-app-php:1.1.0 "$DockerUser/mon-app-php:1.1.0"
   docker login --username $DockerUser
   docker push "$DockerUser/mon-app-php:1.0.0"
   docker push "$DockerUser/mon-app-php:1.1.0"
   docker logout
   ```

## 4. Rollback vers 1.0.0

```powershell
$env:APP_VERSION="1.0.0"
docker compose up -d
docker compose ps
Invoke-WebRequest http://localhost:8080 -UseBasicParsing
```

## 5. Nettoyage

```powershell
docker compose down
docker image rm mon-app-php:1.1.0 mon-app-php:1.0.0
docker image prune -f
docker system df
```
