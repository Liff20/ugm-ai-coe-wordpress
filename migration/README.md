# Migrasi berita dan gambar

Script ini mengimpor arsip berita lokal (`content/ai-ugm`) ke WordPress:
54 berita, kategori, tag SDG/AI domain/Technology, gambar utama, gambar di dalam
artikel, reading time, dan halaman About.

Data yang dipakai:

- `news.json` — 54 berita, dibuat dari `app/content/ai-ugm/api/posts.json`
- `pages.json` — isi halaman About
- `import-content.php` — importer WP-CLI

Gambar **tidak** ikut di repo. Importer mengunduh gambar dari
`ai.ugm.ac.id` ke Media Library WordPress, jadi tidak perlu transfer 200 MB.
Gambar program/centres/education sudah ada di dalam theme.

## Jalankan

Dari root repo (yang berisi `docker-compose.yml`):

```bash
docker compose run --rm --entrypoint wp cli eval-file /migration/import-content.php
```

Proses ini bisa beberapa menit karena mengunduh 54 gambar utama dan gambar
inline. Log menampilkan setiap berita yang dibuat.

## Opsi

Uji dulu 3 berita:

```bash
docker compose run --rm \
  -e UGM_IMPORT_LIMIT=3 \
  --entrypoint wp cli eval-file /migration/import-content.php
```

Lewati gambar inline (lebih cepat; gambar utama tetap diimpor):

```bash
docker compose run --rm \
  -e UGM_IMPORT_INLINE=0 \
  --entrypoint wp cli eval-file /migration/import-content.php
```

Perbarui berita yang sudah ada:

```bash
docker compose run --rm \
  -e UGM_IMPORT_UPDATE=1 \
  --entrypoint wp cli eval-file /migration/import-content.php
```

## Berita UGM–KAGAMA 11 Desember 2026

Batch ini berisi 5 topik dalam versi Inggris dan Indonesia (10 post). Dua tautan
NARAGA digabung menjadi satu berita; tautan lainnya menjadi berita tersendiri.

```bash
docker compose run --rm \
  -e UGM_IMPORT_DATA=/migration/news-pr-2026-12-11.json \
  --entrypoint wp cli eval-file /migration/import-content.php
```

Thumbnail sengaja dikosongkan agar diisi lewat Media Library setelah import.
Post Indonesia memakai slug berakhiran `-id` dan meta `_ugm_content_language=id`.

## Setelah import

Cek:

```bash
curl -s -o /dev/null -w "%{http_code}\n" http://127.0.0.1:8088/news/
```

Buka `/news/` — harus ada 54 berita. Kalau masih ada “Hello world!” dari
WordPress bawaan, hapus:

```bash
docker compose run --rm --entrypoint wp cli post delete 1 --force --allow-root
```

Nomor 1 hanya contoh untuk instalasi baru. Kalau ID berbeda, cari dulu:

```bash
docker compose run --rm --entrypoint wp cli post list --post_type=post --fields=ID,post_title --allow-root
```

## Kalau gambar gagal diunduh

Server harus bisa mengakses `https://ai.ugm.ac.id`. Cek:

```bash
curl -I https://ai.ugm.ac.id/
```

Kalau server memblokir akses keluar, gambar akan dilewati dengan warning dan
artikel tetap masuk. Pada kondisi itu, gambar perlu dipindahkan manual ke
`wp-content/uploads` atau impor dilakukan dari mesin yang punya akses.
