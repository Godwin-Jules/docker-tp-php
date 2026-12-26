# Retour d'expérience — Conteneurisation PHP/Apache avec Docker

Cet atelier m'a permis de mettre en pratique l'ensemble du cycle de conteneurisation et de livraison d'une application PHP/Apache sous Windows avec Docker Desktop et WSL 2. La première étape a consisté à vérifier les prérequis système, notamment l'activation de la virtualisation et de WSL 2, puis à valider le bon fonctionnement du moteur Docker et de la ligne de commande via `docker version` et `hello-world`.

La prise en main de la CLI m'a ensuite aidé à bien distinguer une image immuable d'un conteneur doté d'une couche modifiable : toute installation effectuée directement dans un conteneur disparaît à sa suppression, ce qui justifie l'utilisation d'un `Dockerfile` reproductible. La création des fichiers `index.php`, `info.php` et `health.php`, accompagnée d'un `.dockerignore` et d'un `HEALTHCHECK`, a montré comment empaqueter proprement un service web tout en contrôlant son état de santé.

La comparaison entre `COPY` et le `bind mount` a mis en évidence deux usages complémentaires : le bind mount accélère le développement local en rendant les modifications visibles immédiatement sans reconstruire l'image, tandis que `COPY` garantit une image autonome et traçable pour la livraison.

Enfin, l'utilisation de Docker Compose avec des tags explicites (`1.0.0` et `1.1.0`) et la publication sur un registre distant ont illustré la simplicité d'une mise à jour et d'un rollback maîtrisé. En revenant à l'image `1.0.0` via la variable `APP_VERSION`, j'ai constaté l'importance de ne jamais dépendre uniquement du tag `latest` et de préserver une hygiène stricte sans aucun secret exposé.
