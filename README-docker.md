# Docker — UGM AI CoE WordPress

Dua cara memakai Docker:

1. **Development / demo** — `docker-compose.yml`: WordPress + MariaDB, theme
   di-mount langsung dari folder ini. Cocok untuk mencoba dan mengedit theme.
2. **Production image** — `Dockerfile`: theme dibakar ke dalam image WordPress.
   Cocok untuk deploy ke server.

## 1. Jalankan lokal

```bash
cd wordpress-theme
cp .env.example .env
```

Ganti semua password di `.env`. Contoh membuat password acak:

```bash
openssl rand -base64 24
```

Lalu:

```bash
docker compose up -d
```

Yang terjadi:

- MariaDB dibuat dan ditunggu sampai sehat.
- WordPress resmi (`wordpress:php8.3-apache`) dijalankan di port `8088`.
- Container `cli` menunggu WordPress siap, lalu:
  - install WordPress jika belum ada,
  - mengaktifkan theme `ugm-ai-coe`,
  - membuat halaman Home, News, Learning & Research, Research, Programs,
    Regulation & Policy, About, Contact,
  - memasang template halaman yang sesuai,
  - membuat menu Primary,
  - mengatur permalink ke `/%postname%/`.

Buka **http://localhost:8088**. Login memakai `WP_ADMIN_USER` dan
`WP_ADMIN_PASSWORD` dari `.env`.

Halaman sudah dibuat, tetapi isi About/Programs/Regulation/Contact masih kosong;
isi lewat editor WordPress. Berita memakai Posts biasa.

Cek proses instalasi:

```bash
docker compose logs -f cli
```

`cli` selesai dengan exit 0 adalah normal; dia container sekali jalan.

## 2. Impor berita dan gambar

Setelah WordPress jalan, impor 54 berita dari arsip lokal:

```bash
docker compose run --rm --entrypoint wp cli eval-file /migration/import-content.php
```

Importer membuat post, kategori, tag SDGs/AI domain/Technology, mengunduh
gambar utama dan gambar inline dari `ai.ugm.ac.id`, serta mengisi halaman
About. Detail ada di `migration/README.md`.

## 3. Domain via Cloudflare Tunnel

Domain `dts-lab.web.id` memakai Cloudflare. Cara paling bersih: subdomain
`ugmai.dts-lab.web.id`, bukan path `/ugmai`, karena path harus diproxy oleh
server asal `dts-lab` yang tidak kita kelola.

1. Cloudflare Zero Trust → **Networks → Tunnels → Create a tunnel**.
2. Pilih **Cloudflared**, beri nama `ugm-ai-coe`.
3. Di tab **Public Hostname**, tambah:
   - Subdomain: `ugmai`
   - Domain: `dts-lab.web.id`
   - Service: `http://wordpress:80`
4. Copy token tunnel.
5. Di `.env` server:

```dotenv
WP_URL=https://ugmai.dts-lab.web.id
CLOUDFLARE_TUNNEL_TOKEN=token-dari-cloudflare
```

6. Jalankan:

```bash
docker compose --profile tunnel up -d
docker compose up -d --force-recreate wordpress
```

Cloudflare akan membuat DNS dan HTTPS otomatis; tidak perlu membuka port 8088
ke internet. Cek:

```bash
curl -I https://ugmai.dts-lab.web.id/
```

Kalau ingin tetap `dts-lab.web.id/ugmai` (path), itu bukan tugas DNS. Harus ada
reverse proxy di server yang melayani `dts-lab.web.id`:

```nginx
location /ugmai/ {
    proxy_pass http://10.14.7.237:8088/;
    proxy_set_header Host $host;
    proxy_set_header X-Real-IP $remote_addr;
    proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
    proxy_set_header X-Forwarded-Proto $scheme;
}
```

lalu set `WP_URL=https://dts-lab.web.id/ugmai` dan recreate WordPress. Ini hanya
bisa dilakukan kalau kamu punya akses konfigurasi server `dts-lab`.

## 4. Subpath `/ugmai`

Kalau `dts-lab.web.id` tetap dipakai dan kamu punya akses Nginx di server itu,
pasang `deploy/nginx-subpath.conf`, lalu set:

```dotenv
WP_URL=https://dts-lab.web.id/ugmai
```

dan recreate WordPress. Panduan lengkap ada di `deploy/README-subpath.md`.
Ini tidak bisa dilakukan hanya lewat admin WordPress atau DNS Cloudflare —
harus ada reverse proxy di origin `dts-lab.web.id`.

## 5. Mengedit theme

Theme di-mount read-only dari `./ugm-ai-coe` ke
`/var/www/html/wp-content/themes/ugm-ai-coe`. Edit file PHP/CSS di folder itu,
lalu refresh browser. Tidak perlu rebuild image.

Kalau mengubah `style.css` atau file PHP, WordPress langsung membaca perubahan.
Untuk production, jangan pakai bind mount; pakai image hasil build.

## 6. Perintah harian

```bash
docker compose ps                 # status
docker compose logs -f wordpress  # log Apache/PHP
docker compose logs -f cli        # log instalasi
docker compose stop               # stop, data tetap
docker compose down               # stop + hapus container, volume tetap
docker compose down -v            # stop + hapus database & uploads (reset total)
```

Menjalankan WP-CLI manual:

```bash
docker compose run --rm cli wp option get siteurl --allow-root
docker compose run --rm cli wp post list --allow-root
```

## 7. Build image production

```bash
docker build -t ugm-ai-coe-wp:1.0.0 .
```

Image ini berisi WordPress + theme. Upload ke registry, lalu jalankan dengan
MariaDB dan dua volume:

```bash
docker run -d --name ugm-wp \
  -p 8080:80 \
  -e WORDPRESS_DB_HOST=db:3306 \
  -e WORDPRESS_DB_NAME=wordpress \
  -e WORDPRESS_DB_USER=wordpress \
  -e WORDPRESS_DB_PASSWORD='...' \
  -e WORDPRESS_CONFIG_EXTRA="define('WP_HOME','https://ai.example.ac.id'); define('WP_SITEURL','https://ai.example.ac.id');" \
  -v ugm_wp_data:/var/www/html \
  ugm-ai-coe-wp:1.0.0
```

Praktisnya, gunakan compose production dengan image hasil build dan tanpa bind
mount theme. Pastikan `WP_HOME`/`WP_SITEURL` memakai URL publik HTTPS.

## 8. Catatan produksi

- Jangan commit `.env`; file itu sudah masuk `.gitignore`.
- Ganti `WP_ADMIN_PASSWORD` sebelum deploy.
- Di belakang Nginx/Caddy, set `WP_URL` ke URL publik, bukan `localhost`.
- Backup volume `wp_data` (core + uploads) dan `db_data` (database).
- Untuk multisite UGM, theme tetap perlu diaktifkan oleh network admin.
- Container ini tidak menyediakan HTTPS. Terminasi TLS di reverse proxy
  (Nginx, Caddy, atau Cloudflare Tunnel).

## 9. Yang sudah diuji

- `docker compose config` valid.
- `docker compose up -d` dari volume kosong: MariaDB healthy, WordPress 200,
  `cli` install + activate theme + set permalink, exit 0.
- Homepage `http://localhost:8088` menampilkan theme UGM AI CoE.
