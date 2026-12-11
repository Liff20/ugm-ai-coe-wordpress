# Deploy ke server Linux Mint (magangbtd02)

Target dari sesi sebelumnya:

- Host: `magangbtd02` / `10.14.7.237`
- OS: Linux Mint 22.3 (Ubuntu 24.04 base), x86_64
- User: `magangbtd`
- Disk: ±468 GB free
- Port terpakai: `8080` dan `8093`
- **Belum ada** PHP, MySQL, Nginx, dan Docker
- `sudo` meminta password

Karena belum ada Docker dan user tidak punya sudo, deploy belum bisa langsung
dari user ini. Salah satu dari dua hal ini harus dilakukan lebih dulu:

1. Admin memberikan akses `sudo` sementara, atau
2. Admin memasang Docker Engine + Compose plugin dan memasukkan `magangbtd`
   ke grup `docker`.

## 1. Prasyarat (oleh admin / user dengan sudo)

```bash
sudo apt update
sudo apt install -y docker.io docker-compose-v2
sudo systemctl enable --now docker
sudo usermod -aG docker magangbtd
```

Setelah itu logout/login (atau `newgrp docker`), lalu cek:

```bash
docker --version
docker compose version
docker info
```

Kalau `docker.io` dari repo Mint terlalu lama, pakai repo resmi Docker:

```bash
sudo install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /etc/apt/keyrings/docker.gpg
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/ubuntu noble stable" | sudo tee /etc/apt/sources.list.d/docker.list
sudo apt update
sudo apt install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
sudo usermod -aG docker magangbtd
```

## 2. Copy bundle ke server

Dari laptop:

```bash
scp ugm-ai-coe-server.tar.gz magangbtd@10.14.7.237:~/
```

Di server:

```bash
tar -xzf ugm-ai-coe-server.tar.gz
cd ugm-ai-coe-server
chmod +x preflight.sh deploy.sh
./preflight.sh
```

`preflight.sh` hanya mengecek, tidak mengubah apa pun.

## 3. Konfigurasi

```bash
cp .env.example .env
nano .env
```

Isi:

```dotenv
WP_PORT=8088
WP_URL=http://10.14.7.237:8088/ugmai

DB_PASSWORD=<password-acak>
DB_ROOT_PASSWORD=<password-acak>
WP_ADMIN_PASSWORD=<password-acak>
```

Gunakan `openssl rand -base64 24` untuk tiap password.

Catatan `WP_URL`:

- Untuk akses LAN kampus: `http://10.14.7.237:8088/ugmai/`
- Untuk domain publik: `https://ai-nama.ugm.ac.id` dan letakkan Nginx/Caddy
  di depan port 8088.
- Jangan memakai `localhost` kalau situs diakses dari komputer lain.

## 4. Jalankan

```bash
./deploy.sh
```

Atau manual:

```bash
docker compose up -d
docker compose logs -f cli
```

Yang terjadi otomatis:

- MariaDB dibuat
- WordPress di port `8088`
- theme `ugm-ai-coe` diaktifkan
- halaman Home, News, Learning & Research, Research, Programs, Regulation,
  About, Contact dibuat
- menu Primary dibuat
- permalink `/%postname%/`

Buka:

- Situs: `http://10.14.7.237:8088/ugmai/`
- Admin: `http://10.14.7.237:8088/ugmai/wp-admin/`

Login memakai `WP_ADMIN_USER` / `WP_ADMIN_PASSWORD` dari `.env`.

## 5. Akses dari luar jaringan kampus

`10.14.7.237` adalah alamat privat. Dari luar, pilih salah satu:

- VPN kampus, lalu akses IP tersebut.
- Reverse proxy di server yang punya IP publik.
- Cloudflare Tunnel dari server ini (tidak perlu buka port ke internet).

Jangan membuka `8088` langsung ke internet tanpa HTTPS dan proteksi admin.

## 6. Nginx di depan Docker (opsional)

Kalau server nanti punya Nginx dan domain:

```nginx
server {
    listen 80;
    server_name ai-nama.ugm.ac.id;

    location / {
        proxy_pass http://127.0.0.1:8088;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}
```

Lalu ubah `.env`:

```dotenv
WP_PORT=127.0.0.1:8088
WP_URL=https://ai-nama.ugm.ac.id
```

dan:

```bash
docker compose up -d
```

Gunakan Certbot/Let's Encrypt untuk HTTPS setelah domain mengarah ke server.

## 7. Update theme

Karena theme di-mount dari folder, cukup ganti isi `ugm-ai-coe/`, lalu refresh.
Untuk production yang memakai image, rebuild:

```bash
docker build -t ugm-ai-coe-wp:1.0.0 .
```

## 8. Backup

```bash
docker run --rm -v ugm-ai-coe-wp_wp_data:/data -v "$PWD":/backup alpine \
  tar czf /backup/wp-data-$(date +%F).tar.gz -C /data .

docker run --rm -v ugm-ai-coe-wp_db_data:/data -v "$PWD":/backup alpine \
  tar czf /backup/db-data-$(date +%F).tar.gz -C /data .
```

Simpan hasil backup di luar server.
