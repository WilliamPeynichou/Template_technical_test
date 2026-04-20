# Symfony + Docker (MySQL + phpMyAdmin)

## Stack
- Symfony 8 dans `app/`
- PHP-FPM 8.3 (service `app`)
- Nginx (service `web`)
- MySQL 8.0 (service `db`)
- phpMyAdmin (service `phpmyadmin`)

## Démarrage
1. Lancer Docker Desktop (obligatoire).
2. Depuis la racine du projet :

```bash
docker compose up -d --build
```

## URLs
- Symfony: http://localhost:8000
- phpMyAdmin: http://localhost:8081

## Accès MySQL
- Host: `db` (depuis les conteneurs) / `127.0.0.1` (depuis la machine)
- Port: `3306`
- Database: `symfony`
- User: `symfony`
- Password: `symfony`
- Root password: `root`

## Commandes Symfony utiles (dans Docker)
```bash
docker compose exec app php bin/console about
docker compose exec app php bin/console doctrine:database:create --if-not-exists
docker compose exec app php bin/console make:entity
docker compose exec app php bin/console make:migration
docker compose exec app php bin/console doctrine:migrations:migrate -n
```
