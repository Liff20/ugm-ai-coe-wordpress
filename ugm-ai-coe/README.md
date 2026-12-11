# UGM AI CoE — WordPress theme

Tema WordPress untuk UGM AI Center of Excellence, hasil port dari desain situs
Next.js. Tema ini **berdiri sendiri** (tidak membutuhkan Elementor) dan sudah
diuji di WordPress Playground dengan PHP 8.3.

## Isi

- `front-page.php` — homepage: hero, 6 domain AI4, statistik, program,
  4 berita terbaru, galeri, proses, mitra, CTA.
- `home.php` — arsip berita jika halaman News dijadikan Posts Page.
- `page-news.php` — template **News archive** yang bisa dipasang ke halaman
  News tanpa mengubah Settings → Reading.
- `single.php` — artikel: kategori, tanggal, menit baca, gambar utama, tag
  SDGs/AI domain/Technology, berita terkait.
- `page-academics.php` — template **Learning & Research**: program studi,
  centres, research groups.
- `page-research.php` — template **Research & Expertise**: 12 area keahlian.
- `page.php` — halaman biasa (About, Contact, Programs, Regulation).
- `archive.php`, `search.php`, `404.php`, `index.php`.
- `inc/` — setup, customizer, taxonomies, meta, data editorial.
- `assets/` — CSS, JS, font Gama, gambar program/centres.
- `screenshot.png` — preview tema 1200 × 900.

## Persyaratan

- WordPress 6.4+
- PHP 8.1+
- Tidak membutuhkan plugin tambahan.
- Polylang opsional; kalau aktif, tema menyediakan penanda bahasa, tetapi
  terjemahan konten tetap diatur Polylang.

## Instalasi

1. Zip folder `ugm-ai-coe`.
2. WP admin → **Appearance → Themes → Add New → Upload Theme**.
3. Pilih ZIP, install, lalu **Activate**.
4. **Settings → Permalinks** → pilih **Post name** → Save.

## Setup halaman

Buat halaman berikut (slug harus sama):

| Judul | Slug | Template |
|---|---|---|
| Home | `home` | Default |
| News | `news` | **News archive** |
| Learning & Research | `academics` | **Learning & Research** |
| Research | `research` | **Research & Expertise** |
| About | `about` | Default |
| Contact | `contact` | Default |
| Programs | `programs` | Default |
| Regulation & Policy | `regulation` | Default |

Lalu:

- **Settings → Reading → Your homepage displays**: static page **Home**.
- **Appearance → Menus**: buat menu **Primary** dan pasang ke location
  *Primary menu*. Menu bisa memakai item Home; tema akan menampilkannya sebagai
  ikon rumah dan menyembunyikannya di homepage.
- Menu footer opsional: *Footer: About*, *Footer: Programs*, *Footer: Explore*.

Kalau menu Primary belum dibuat, tema memakai menu fallback yang sudah mengarah
ke halaman-halaman di atas.

## Berita

Berita memakai **Posts** biasa:

- Judul, isi, excerpt, kategori, featured image.
- Tag bawaan WordPress untuk topik umum.
- Tiga taxonomy tambahan:
  - **SDGs** (slug `sdg`)
  - **AI domains** (slug `ai-domain`)
  - **Technologies** (slug `technology`)
- Meta box **News metadata** di sidebar editor:
  - reading time (kosong = otomatis)
  - original source URL
  - content language (EN/ID)

Kategori berita otomatis tampil di kartu dan halaman arsip.

## Customizer

**Appearance → Customize → UGM AI CoE settings**:

- Hero: eyebrow, judul, subtitle, tombol, paragraf bawah.
- Statistik homepage: label 4 angka.
- Footer: alamat, email, daftar mitra.

Teks section lain (focus areas, programs, process) berada di
`inc/content.php` agar mudah diganti tanpa menyentuh template.

## Yang belum termasuk

- Import 54 berita dari arsip Next.js. Berita perlu diimpor sebagai WP posts
  (WXR/JSON) dan gambar dipasang sebagai featured image.
- Peta expertise interaktif dua cincin. Versi tema memakai grid 12 kartu;
  versi peta bisa ditambahkan sebagai pattern/JS terpisah.
- Switch bahasa EN/ID otomatis. Tema menyiapkan hook Polylang, tetapi plugin
  dan terjemahan konten harus disiapkan terpisah.
- Konten halaman About/Programs/Regulation masih diisi lewat editor WordPress.

## Docker

Folder induk berisi `docker-compose.yml`, `Dockerfile`, dan `README-docker.md`.
Untuk demo lokal:

```bash
cd ..
cp .env.example .env   # ganti password
docker compose up -d
```

WordPress berjalan di `http://localhost:8088/ugmai/` dengan theme ini aktif dan
halaman utama sudah dibuat otomatis. Lihat `README-docker.md` untuk detail.

## Catatan desain

CSS utama berasal dari desain situs 2026 (`assets/css/site.css`) dan memakai
font Gama Sans/Serif yang disertakan. Tema tidak bergantung pada Elementor,
sehingga bisa dipasang di multisite selama network admin mengizinkan theme
baru.
