#!/bin/sh
# Non-root preflight for the Docker WordPress bundle.
set -eu

ok=0
fail=0

say() { printf '%s\n' "$*"; }
check() {
  if eval "$2" >/dev/null 2>&1; then
    say "OK   $1"
  else
    say "FAIL $1"
    fail=$((fail + 1))
  fi
}

say "UGM AI CoE — server preflight"
say ""

check "docker installed" "command -v docker"
check "docker daemon reachable" "docker info"
check "docker compose v2" "docker compose version"
check "curl installed" "command -v curl"

port="${WP_PORT:-8088}"
if command -v ss >/dev/null 2>&1; then
  if ss -lnt 2>/dev/null | awk '{print $4}' | grep -qE "[:.]${port}$"; then
    say "WARN port ${port} already in use"
  else
    say "OK   port ${port} free"
  fi
fi

avail_kb=$(df -Pk . | awk 'NR==2 {print $4}')
if [ "${avail_kb:-0}" -ge 2097152 ]; then
  say "OK   disk >= 2 GB free"
else
  say "WARN disk < 2 GB free (${avail_kb} KB)"
fi

say ""
if [ "$fail" -gt 0 ]; then
  say "Ada ${fail} prasyarat yang belum terpenuhi."
  say "Minta admin server memasang Docker Engine + Compose plugin,"
  say "lalu pastikan user ini masuk grup docker."
  exit 1
fi

say "Server siap. Lanjut: cp .env.example .env && edit .env"
