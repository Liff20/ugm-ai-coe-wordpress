#!/bin/sh
# Start the WordPress stack on the server.
set -eu

if [ ! -f .env ]; then
  echo "Belum ada .env."
  echo "Jalankan: cp .env.example .env lalu ganti semua password dan WP_URL."
  exit 1
fi

# Load WP_PORT/WP_URL so the status output matches the running site.
set -a
. ./.env
set +a

if grep -qE 'change-this|change-me' .env; then
  echo "Masih ada password placeholder di .env."
  echo "Ganti dulu DB_PASSWORD, DB_ROOT_PASSWORD, dan WP_ADMIN_PASSWORD."
  exit 1
fi

docker compose up -d
echo ""
echo "Menunggu WordPress siap..."
for i in $(seq 1 30); do
  code=$(curl -sL -o /dev/null -w '%{http_code}' "http://127.0.0.1:${WP_PORT:-8088}/ugmai/" || true)
  if [ "$code" = "200" ]; then
    echo "WordPress merespons 200."
    echo "Buka: ${WP_URL:-http://localhost:${WP_PORT:-8088}}"
    exit 0
  fi
  sleep 2
done

echo "Belum 200. Cek log:"
echo "  docker compose logs -f wordpress"
echo "  docker compose logs -f cli"
exit 1
