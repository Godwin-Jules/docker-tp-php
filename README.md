# TP Docker - Application PHP/Apache (`docker-tp-php`)

Mini-application PHP servie par Apache, conteneurisée avec Docker et orchestrée avec Docker Compose dans le cadre de l'**Atelier - Activité n°3 (Cours DevOps)**.

## Structure du projet

- `index.php` : page d'accueil affichant la version applicative (`APP_VERSION`), le hostname du conteneur et la version PHP.
- `info.php` : page d'informations non sensibles sur l'application et le conteneur.
- `health.php` : endpoint JSON de santé (`{"status":"ok","time":"..."}`) utilisé par le `HEALTHCHECK`.
- `Dockerfile` : image basée sur `php:8.2-apache`.
- `.dockerignore` : exclut les fichiers non nécessaires du contexte de build.
- `compose.yaml` & `.env.example` : description déclarative du service web.
- `docs/` : [procédure de déploiement](docs/procedure-deploiement.md) et [retour d'expérience](docs/retour-experience.md).
- `preuves/` : captures d'écran de validation (`01` à `05`).

## Démarrage rapide

```powershell
Copy-Item .env.example .env
docker compose up -d --build
Invoke-RestMethod http://localhost:8080/health.php
```

Ouvrez ensuite `http://localhost:8080`, `http://localhost:8080/info.php` et `http://localhost:8080/health.php`.
