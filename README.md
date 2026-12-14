# Website Company Profile — Roti'O Indonesia (PT Sebastian Citra Indonesia)

Aplikasi web **Company Profile** berbasis framework **Laravel** untuk **PT Sebastian Citra Indonesia (Roti'O)** dengan halaman publik modern bertema identitas Roti'O dan **Admin Panel (CMS)** dengan kontrol hak akses **Admin** dan **Editor**.

---

## Fitur Utama

### 1. Website Publik

- **Homepage (`/`)**: Menampilkan informasi utama perusahaan, statistik gerai (`700+` gerai di `110+` kota), katalog menu interaktif, paket promo, cuplikan berita terbaru, galeri foto & video, pencari lokasi gerai, serta formulir pesan/pesanan acara.
- **Profil Perusahaan (`/profil`)**: Menampilkan Tujuan, Visi, Misi, Sejarah Singkat (sejak 23 Mei 2012), dan skala bisnis perusahaan.
- **Berita / Artikel (`/berita` & `/berita/{slug}`)**: Pencarian kata kunci, filter berdasarkan kategori, URL berbasis `slug`, serta _pagination_.
- **Galeri (`/galeri`)**: Menampilkan galeri foto dan video (termasuk pratinjau _lightbox_ foto dan pemutar video HTML5) dengan filter tipe media.
- **Kontak (`/kontak`)**: Formulir pesan pengunjung yang tersimpan ke database lengkap dengan validasi dan proteksi CSRF.
- **Media Sosial**: Tautan Instagram, TikTok, Facebook, YouTube, dan situs resmi yang dikelola dinamis dari Admin Panel.

### 2. Admin Panel (`/admin/...`)

- **Dashboard Statistik (`/admin/dashboard`)**: Ringkasan jumlah berita (_Published_ & _Draft_), kategori, galeri foto/video, pesan masuk (_Belum Dibaca_ & _Sudah Dibaca_), serta pengguna.
- **Manajemen Berita & Kategori**: CRUD kategori dan berita dengan status **Draft / Published**, _upload_ thumbnail, serta _pagination_ & pencarian.
- **Manajemen Profil Perusahaan**: Edit tujuan, visi, misi, sejarah singkat, dan informasi hero homepage.
- **Manajemen Galeri Foto & Video**: _Upload_ foto (`JPG, PNG, WEBP`, maks `4 MB`) dan video (`MP4, WEBM, MOV`, maks `50 MB`).
- **Manajemen Pesan Pengunjung**: Membaca detail pesan, menandai status baca/belum dibaca, dan menghapus pesan.
- **Pengaturan Informasi Website** _(Khusus Admin)_: Mengatur nama situs, tagline, _upload_ logo, alamat, email, nomor telepon/WhatsApp, jam operasional, pengumuman bar atas, dan tautan media sosial.
- **Manajemen Pengguna** _(Khusus Admin)_: CRUD pengguna dengan peran **Admin** dan **Editor**.

---

## Ketentuan Keamanan yang Diterapkan

- **Password Kuat**: Minimal 8 karakter, wajib mengandung huruf kapital, angka, dan simbol.
- **Password Hashing**: Seluruh password disimpan menggunakan _hashing_ Laravel (`bcrypt`).
- **Autentikasi & Middleware**: Halaman admin dilindungi middleware `auth` dan pembatasan peran `role:admin` / `role:admin,editor`.
- **Enkripsi ID pada URL Admin**: Seluruh rute admin (`edit`, `update`, `destroy`, `show`) menggunakan _encrypted route key_ berbasis `Crypt::encryptString` sehingga ID asli tidak terekspos dan tidak mudah ditebak.
- **URL Slug untuk Berita Publik**: Artikel publik diakses menggunakan `/berita/{slug}`.
- **Validasi File Upload**: Validasi tipe MIME dan ukuran maksimal untuk foto dan video.
- **Perlindungan CSRF**: Seluruh form mutasi data dilengkapi token `@csrf`.

---

## Panduan Instalasi

### Prasyarat

- PHP >= 8.3
- Composer
- MySQL / MariaDB (misal Laragon / XAMPP)
- Ekstensi PHP `pdo_mysql`, `fileinfo`, `mbstring`, `openssl`, `gd`

### Langkah-Langkah

1. **Masuk ke direktori proyek dan instal dependensi PHP:**
    ```bash
    composer install
    ```
2. **Salin dan sesuaikan file `.env`:**
   Pastikan konfigurasi database MySQL sesuai lingkungan lokal Anda:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=CompanyRotiO
    DB_USERNAME=root
    DB_PASSWORD=
    ```
3. **Buat database `CompanyRotiO` di MySQL/MariaDB.**
4. **Generate application key (jika belum ada):**
    ```bash
    php artisan key:generate
    ```
5. **Buat symbolic link storage agar file upload admin bisa diakses publik:**
    ```bash
    php artisan storage:link
    ```
6. **Jalankan migration dan seeder:**
    ```bash
    php artisan migrate --seed
    ```
7. **Jalankan server pengembangan Laravel:**
    ```bash
    php artisan serve
    ```
    Buka browser dan akses `http://127.0.0.1:8000` (atau `http://localhost:8000`).

---

## Akun Default (Hasil Seeder)

| Peran      | Email             | Password           | Hak Akses                                                    |
| :--------- | :---------------- | :----------------- | :----------------------------------------------------------- |
| **Admin**  | `admin@rotio.id`  | `AdminRotio#2026`  | Akses penuh (Konten, Pengaturan Website, Manajemen Pengguna) |
| **Editor** | `editor@rotio.id` | `EditorRotio#2026` | Kelola Konten (Berita, Kategori, Profil, Galeri, Pesan)      |

Halaman login dapat diakses melalui `/login`.

---

## Menjalankan Pengujian Otomatis (Pest)

Pastikan database pengujian (`CompanyRotiO_test` sesuai `phpunit.xml`) tersedia, lalu jalankan:

```bash
php vendor/bin/pest
```
