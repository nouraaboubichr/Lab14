# backend-cicd-lab

    git init -b main
    git add .
    git commit -m "Init structure lab 13"
    git remote add origin git@github.com:USER/backend-cicd-lab.git
    git push -u origin main

- Pull request : les trois CI (lint, tests, MySQL).
- Push sur `main` : CI, puis publication sur GHCR si les trois réussissent, puis CD Demo.
- Smoke test : définir la variable de dépôt `DEMO_URL` (Settings > Secrets and variables > Actions).

## Attention
Laravel 10 n'est plus maintenu. `block-insecure: false` dans `laravel-api/composer.json` permet de
l'installer malgré d'éventuels avis de sécurité : acceptable pour un lab, pas pour la production.
Après un premier `composer install`, versionnez `composer.lock`.
