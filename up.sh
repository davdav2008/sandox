#!/usr/bin/env sh
set -eu

cp -n .env.example .env || true

set_env() {
    key="$1"
    value="$2"

    if grep -Eq "^${key}=" .env; then
        sed -i.bak "s|^${key}=.*|${key}=${value}|" .env
        rm -f .env.bak
    else
        printf '%s=%s\n' "$key" "$value" >> .env
    fi
}

# Ensure Docker services have sane defaults even on first run from .env.example (sqlite).
set_env DB_CONNECTION pgsql
set_env DB_HOST pgsql
set_env DB_PORT 5432
set_env DB_DATABASE sandox
set_env DB_USERNAME sandox
set_env DB_PASSWORD secret

docker compose up -d --build
docker compose exec -T app composer install --no-interaction
if ! grep -Eq '^APP_KEY=base64:' .env; then
    docker compose exec -T app php artisan key:generate --force
fi
docker compose exec -T app php artisan migrate --force
docker compose exec -T vite sh -lc "corepack enable && yarn install && yarn typecheck"

echo ""
echo "App is up:"
echo "- http://localhost:8000"
echo "- http://localhost:5173"
