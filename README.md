## Requirements

- Docker
- Docker Compose

## Quick Start (one command)

Run this from the project root:

```bash
sh ./up.sh
```

This script does all required setup:

- creates `.env` from `.env.example` (if missing)
- builds and starts containers
- installs Composer dependencies
- generates app key
- runs database migrations
- installs frontend dependencies
- runs TypeScript validation (`yarn typecheck`)

## App URLs

```text
http://localhost:8000
http://localhost:5173
```

## Daily Commands

### Start services

```bash
docker compose up -d
```

### View logs

```bash
docker compose logs -f app
docker compose logs -f nginx
docker compose logs -f vite
```

### Run tests

```bash
docker compose run --rm app php artisan test
```

### Run TypeScript check

```bash
docker compose exec -T vite sh -lc "yarn typecheck"
```

### Stop services

```bash
docker compose down
```

### Stop and remove volumes

```bash
docker compose down -v
```
