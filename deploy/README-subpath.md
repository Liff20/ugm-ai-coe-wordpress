# Subpath `dts-lab.web.id/ugmai`

Subpath bukan pekerjaan DNS. Domain `dts-lab.web.id` harus tetap diarahkan ke
origin yang sekarang, lalu origin itu mem-proxy `/ugmai/` ke WordPress Docker
di `10.14.7.237:8088`.

## 1. WordPress

Di server Docker:

```bash
cd ~/ugm-ai-coe-wordpress-main
sed -i 's|^WP_URL=.*|WP_URL=https://dts-lab.web.id/ugmai|' .env
docker compose up -d --force-recreate wordpress
```

## 2. Nginx di server dts-lab

Tambahkan isi `deploy/nginx-subpath.conf` ke dalam `server { ... }` untuk
`dts-lab.web.id`, lalu:

```bash
sudo nginx -t
sudo systemctl reload nginx
```

Konfigurasi itu memakai `proxy_pass http://10.14.7.237:8088/;` dengan trailing
slash, sehingga `/ugmai/wp-admin/` diteruskan ke WordPress sebagai `/wp-admin/`.
WordPress tetap membentuk URL `/ugmai/...` karena `WP_HOME`/`WP_SITEURL`.

## 3. Syarat

- Server `dts-lab.web.id` harus bisa menjangkau `10.14.7.237:8088`:
  ```bash
  curl -I http://10.14.7.237:8088/
  ```
- Harus ada akses Nginx/Apache di server itu. `.htaccess` cPanel biasanya tidak
  mengizinkan `ProxyPass`.
- Kalau `dts-lab` ada di hosting eksternal tanpa rute ke `10.14.7.237`,
  subpath tidak bisa memakai proxy langsung. Pakai subdomain + Cloudflare
  Tunnel.

## 4. Uji

```bash
curl -sI https://dts-lab.web.id/ugmai/ | head
curl -sI https://dts-lab.web.id/ugmai/wp-admin/ | head
```

Yang diharapkan:

- `/ugmai/` → 200
- CSS/JS theme → 200
- `/ugmai/wp-admin/` → 302 ke `/ugmai/wp-login.php`
- Login → `/ugmai/wp-admin/` → 200

## Hasil uji lokal

Sudah diuji dengan Nginx reverse proxy di depan WordPress Docker:

- `/ugmai/` → 200
- CSS/JS theme → 200
- `/ugmai/wp-admin/` → 302 login
- Login → dashboard `/ugmai/wp-admin/` → 200
- Feed, REST, dan aset memakai prefix `/ugmai`

Filter `login_redirect` di theme mengembalikan pengguna ke
`home_url('/wp-admin/')` saat WordPress berjalan di subpath.
