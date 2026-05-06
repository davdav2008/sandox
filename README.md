## Requirements

- Docker
- Docker Compose

## Setup

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec -T app composer install --no-interaction
docker compose exec -T app php artisan key:generate
docker compose exec -T app php artisan migrate
```

## Up

```bash
docker compose up -d
```

## App URLs

```text
http://localhost:8000
http://localhost:5173
```

## Logs

```bash
docker compose logs -f app
docker compose logs -f nginx
docker compose logs -f vite
```

## Tests

```bash
docker compose run --rm app php artisan test
```

## Down

```bash
docker compose down
```

## Stop frontend dev server

```bash
# Vite runs inside Docker as `vite` service
docker compose stop vite
```

## Down (remove volumes)

```bash
docker compose down -v
```
# sandox
# sandox
