#!/usr/bin/env sh
set -eu

cp -n .env.example .env || true
docker compose up -d --build
docker compose exec -T app composer install --no-interaction
docker compose exec -T app php artisan key:generate
docker compose exec -T app php artisan migrate --force
docker compose exec -T vite sh -lc "corepack enable && yarn install && yarn typecheck"

echo ""
echo "App is up:"
echo "- http://localhost:8000"
echo "- http://localhost:5173"
