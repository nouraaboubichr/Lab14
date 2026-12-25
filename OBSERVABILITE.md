# Observabilité

    docker compose up -d --build

Grafana http://localhost:3000 (admin / admin), Prometheus http://localhost:9090/targets
APIs : Spring 8081, Express 8082, Laravel 8083. Générer du trafic avant de lire les graphiques.

LogQL : `{container_name="spring-backend"} | json | status="500"`
Traces : Grafana > Explore > Tempo (Spring et Express uniquement).
Alertes : visibles dans Prometheus > Alerts ; aucune notification n'est configurée.

Lab local uniquement : mots de passe et clé en clair, /metrics public, accès au socket Docker.
