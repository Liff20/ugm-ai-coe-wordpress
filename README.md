# UGM AI CoE — WordPress theme + Docker

Theme WordPress untuk UGM AI Center of Excellence, lengkap dengan stack Docker
(WordPress + MariaDB) dan setup otomatis untuk server.

## Quick start (server Linux)

```bash
git clone https://github.com/Liff20/ugm-ai-coe-wordpress.git
cd ugm-ai-coe-wordpress
chmod +x deploy/preflight.sh deploy/deploy.sh docker/setup.sh
./deploy/preflight.sh
cp .env.example .env
nano .env                 # ganti password + WP_URL
./deploy/deploy.sh
```

Atau tanpa Git:

```bash
curl -L https://github.com/Liff20/ugm-ai-coe-wordpress/archive/refs/heads/main.tar.gz | tar xz
cd ugm-ai-coe-wordpress-main
```

Buka `http://<ip-server>:8088/ugmai/`. WordPress admin: `/ugmai/wp-admin/`.

## Impor berita

```bash
docker compose run --rm --entrypoint wp cli eval-file /migration/import-content.php
```

54 berita + gambar utama + tag + halaman About. Detail: `migration/README.md`.

## Isi repo

- `ugm-ai-coe/` — theme WordPress (front page, news, academics, research)
- `docker-compose.yml` — WordPress + MariaDB + setup otomatis
- `Dockerfile` — image production
- `docker/setup.sh` — install WP, aktifkan theme, buat halaman + menu
- `deploy/` — preflight, deploy, dan panduan server Linux Mint
- `README-docker.md` — detail Docker
- `ugm-ai-coe/README.md` — setup halaman dan template

## Keamanan

`.env` tidak disertakan di repo. Salin dari `.env.example`, lalu ganti semua
password sebelum deploy. Jangan commit `.env`.
