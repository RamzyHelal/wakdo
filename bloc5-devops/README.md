# Bloc 5 - Docker + CI

3 conteneurs : `nginx` (reverse proxy), `combos` (back PHP-FPM), `bdd` (MySQL 8).

## Services

- `nginx` : sert la borne en statique + reverse proxy vers `combos`
- `combos` : back-office PHP en FPM (bloc 2)
- `bdd` : MySQL 8 (volume nommé pour la persistance)

Réseau interne : `combos_net`.

## Sécu

- conteneurs en user non-root quand possible
- secrets dans `.env`, **à ne pas commit**
- seul le port 80 est exposé en sortie
- headers nginx X-Frame-Options + nosniff
- volume nommé MySQL avec healthcheck

## CI (.github/workflows/ci.yml)

- `lint-php` : `php -l` sur les sources
- `build-docker` : `docker compose build`
- `deploy` : sur tag `v*` (placeholder SSH pour l'instant)

## Lancer

```bash
cp .env.example .env
docker compose up -d --build
```

URLs (via le proxy port 80) :
- `/` → la borne client
- `/api/...` → API consommée par la borne
- `/interne/...` → back-office staff (login, preparation, remise)

