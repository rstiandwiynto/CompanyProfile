# Website Company Profile — Roti'O Indonesia (PT Sebastian Citra Indonesia)

Aplikasi web **Company Profile** berbasis framework **Laravel** untuk **PT Sebastian Citra Indonesia (Roti'O)** dengan halaman publik modern bertema identitas Roti'O dan **Admin Panel (CMS)** dengan kontrol hak akses **Admin** dan **Editor**.

---

## Fitur Utama

### 1. Website Publik

- **Homepage (`/`)**: Menampilkan hero produk unggulan (*Coffee Bun*), statistik gerai (`700+` gerai di `110+` kota), katalog menu interaktif dengan pencarian & filter kategori, ringkasan identitas perusahaan, cuplikan berita terbaru, slider video layar lebar, peta interaktif lokasi gerai (Leaflet), serta formulir pesan/pesanan acara.
- **Profil Perusahaan (`/profil`)**: Menampilkan Tujuan, Visi, Misi, Sejarah Singkat, dan skala bisnis perusahaan dalam tata letak *split editorial* modern yang serasi dengan logo Roti'O.
- **Berita / Artikel (`/berita` & `/berita/{slug}`)**: Pencarian kata kunci, filter berdasarkan kategori, URL berbasis `slug`, proporsi gambar utuh (`aspect-ratio: 4/3` & `object-fit: contain`), artikel terkait, serta _pagination_.
- **Galeri (`/galeri`)**: Menampilkan galeri foto dan video (termasuk pratinjau _lightbox_ foto dan pemutar video HTML5) dengan filter tipe media.
- **Kontak (`/kontak`)**: Informasi kantor pusat, media sosial resmi, dan formulir pesan pengunjung yang tersimpan ke database lengkap dengan validasi, _rate limiting_, serta proteksi CSRF.
- **Media Sosial**: Tautan WhatsApp, Instagram, TikTok, dan situs resmi yang dikelola dinamis dari Admin Panel.

> **Catatan Navigasi Publik:** Tombol login admin sengaja disembunyikan dari navbar publik dan tampilan homepage agar tampilan tetap bersih dan aman. Akses login admin dilakukan langsung melalui URL `/login`.

### 2. Admin Panel (`/admin/...`)

- **Dashboard Statistik (`/admin/dashboard`)**: Ringkasan jumlah berita (_Published_ & _Draft_), kategori, galeri foto/video, pesan masuk (_Belum Dibaca_ & _Sudah Dibaca_), serta pengguna.
- **Manajemen Menu (`/admin/menus`)** _(Admin & Editor)_: CRUD data menu Roti'O (nama, kategori, deskripsi, harga, gambar, badge).
- **Manajemen Berita & Kategori (`/admin/news`, `/admin/categories`)** _(Admin & Editor)_: CRUD kategori dan berita dengan status **Draft / Published**, _upload_ thumbnail, serta _pagination_ & pencarian.
- **Manajemen Galeri Foto & Video (`/admin/gallery`)** _(Admin & Editor)_: _Upload_ foto (`JPG, PNG, WEBP`, maks `4 MB`) dan video (`MP4, WEBM, MOV`, maks `50 MB`).
- **Manajemen Profil Perusahaan (`/admin/profile`)** _(Khusus Admin)_: Edit tujuan, visi, misi, sejarah singkat, statistik gerai/kota/karyawan, dan informasi hero homepage.
- **Manajemen Pesan Pengunjung (`/admin/messages`)** _(Khusus Admin)_: Membaca detail pesan, menandai status baca/belum dibaca, dan menghapus pesan.
- **Pengaturan Informasi Website (`/admin/settings`)** _(Khusus Admin)_: Mengatur nama situs, tagline, _upload_ logo, alamat, email, nomor telepon/WhatsApp, jam operasional, pengumuman bar atas, dan tautan media sosial.
- **Manajemen Pengguna (`/admin/users`)** _(Khusus Admin)_: CRUD pengguna dengan peran **Admin** dan **Editor**.

---

## Ketentuan Keamanan yang Diterapkan

- **Password Kuat**: Minimal 8 karakter, wajib mengandung huruf kapital, angka, dan simbol.
- **Password Hashing**: Seluruh password disimpan menggunakan _hashing_ Laravel (`bcrypt`).
- **Autentikasi & Middleware**: Halaman admin dilindungi middleware `auth` dan pembatasan peran `role:admin` / `role:admin,editor`.
- **Rate Limiting**: Pembatasan percobaan pada endpoint login (`throttle:login`) dan formulir kontak (`throttle:contact`).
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

### Langkah-Langkah Instalasi

1. **Masuk ke direktori proyek dan instal dependensi PHP:**
    ```bash
    composer install
    ```
2. **Salin file `.env.example` menjadi `.env`:**
    ```bash
    cp .env.example .env
    ```
   *(Di Windows Command Prompt gunakan `copy .env.example .env`)*
3. **Sesuaikan konfigurasi database di file `.env`:**
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=companyrotio
    DB_USERNAME=root
    DB_PASSWORD=
    ```
4. **Buat database `companyrotio` di MySQL/MariaDB.**
5. **Generate application key (jika belum ada):**
    ```bash
    php artisan key:generate
    ```
6. **Buat symbolic link storage agar file upload admin bisa diakses publik:**
    ```bash
    php artisan storage:link
    ```
7. **Jalankan migration dan seeder:**
    ```bash
    php artisan migrate --seed
    ```
8. **Jalankan server pengembangan Laravel:**
    ```bash
    php artisan serve
    ```
   Buka browser dan akses `http://127.0.0.1:8000` (atau `http://localhost:8000`).

> **Catatan Aset:** Aset CSS, JavaScript, gambar produk, dan video utama sudah tersedia langsung di direktori `public/assets/`, sehingga aplikasi dapat langsung dijalankan tanpa perlu build ulang frontend.

---

## Panduan Penggunaan Aplikasi

### A. Untuk Pengunjung (Halaman Publik)

1. **Menjelajahi Beranda (`/`)**
   - Klik tombol **Jelajahi Menu** untuk langsung menuju katalog menu.
   - Gunakan tab kategori (*Semua Menu*, *Signature Coffee Bun*, *Pastry & Croissant*, *Kopi'O & Minuman*, *Ice Cream & Dessert*) atau kolom pencarian untuk menemukan produk.
   - Klik **Detail Produk** pada kartu menu untuk melihat deskripsi lengkap dan informasi rasa.
   - Gunakan kontrol slider panah/titik pada bagian **Sorotan Video** untuk berpindah tayangan video.
   - Cari lokasi gerai di bagian **Temukan Gerai Roti'O Terdekat** menggunakan filter kota/nama atau tipe lokasi, lalu klik **Lihat di Peta** untuk memfokuskan pin pada peta.
2. **Melihat Profil Perusahaan (`/profil`)**
   - Baca informasi visi, tujuan, statistik jangkauan nasional, misi perusahaan, dan sejarah singkat Roti'O.
3. **Membaca Berita & Artikel (`/berita`)**
   - Pilih tab kategori atau ketik kata kunci di kotak pencarian untuk menyaring berita.
   - Klik judul atau **Baca selengkapnya** untuk membuka halaman detail artikel beserta berita terkait.
4. **Menjelajahi Galeri (`/galeri`)**
   - Saring media berdasarkan **Semua Media**, **Foto**, atau **Video**.
   - Klik foto untuk membuka pratinjau ukuran besar (*lightbox*), atau putar video langsung melalui pemutar HTML5.
5. **Mengirim Pesan / Pesanan Acara (`/kontak`)**
   - Isi formulir kontak (Nama Lengkap, Email, Nomor Telepon/WhatsApp opsional, Subjek Pesan, dan Pesan minimal 10 karakter).
   - Klik **Kirim Pesan Sekarang**. Pesan akan tersimpan ke database dan dapat dilihat oleh Admin melalui menu **Pesan**.

### B. Untuk Admin & Editor (Admin Panel)

1. **Login ke Admin Panel**
   - Buka URL `http://127.0.0.1:8000/login` di browser.
   - Masukkan email dan password sesuai peran Anda (lihat tabel **Akun Default** di bawah).
   - Setelah berhasil login, Anda akan diarahkan ke **Dashboard (`/admin/dashboard`)**.
2. **Mengelola Menu, Kategori, Berita, dan Galeri** _(Admin & Editor)_
   - **Menu (`/admin/menus`)**: Klik **Tambah Menu**, isi detail produk & unggah gambar, lalu simpan. Gunakan tombol **Edit** / **Hapus** untuk memperbarui data.
   - **Kategori (`/admin/categories`)**: Kelola kategori yang digunakan untuk mengelompokkan berita.
   - **Berita (`/admin/news`)**: Buat atau sunting artikel, unggah thumbnail (`JPG/PNG/WEBP`), dan pilih status **Draft** (belum tampil publik) atau **Published** (tampil di `/berita`).
   - **Galeri (`/admin/gallery`)**: Unggah file foto (`JPG/PNG/WEBP`, maks `4 MB`) atau video (`MP4/WEBM/MOV`, maks `50 MB`) beserta judul dan deskripsinya.
3. **Mengelola Profil, Pesan, Pengaturan & Pengguna** _(Khusus Admin)_
   - **Profil Perusahaan (`/admin/profile`)**: Perbarui nama perusahaan, tagline, teks hero, tujuan, visi, misi (satu poin per baris), sejarah singkat, serta statistik jumlah gerai/kota/karyawan.
   - **Pesan Masuk (`/admin/messages`)**: Buka detail pesan dari halaman `/kontak`, ubah status **Sudah Dibaca / Belum Dibaca**, atau hapus pesan yang tidak diperlukan.
   - **Pengaturan Website (`/admin/settings`)**: Perbarui identitas situs, logo, alamat kantor, email, telepon/WhatsApp, jam operasional, pengumuman bar atas, dan tautan media sosial.
   - **Pengguna (`/admin/users`)**: Tambah, edit, atau hapus akun **Admin** maupun **Editor** dengan aturan password kuat.
4. **Logout**
   - Klik tombol **Logout** pada menu Admin Panel untuk mengakhiri sesi dengan aman.

---

## Akun Default (Hasil Seeder)

| Peran      | Email             | Password           | Hak Akses                                                                |
| :--------- | :---------------- | :----------------- | :----------------------------------------------------------------------- |
| **Admin**  | `admin@rotio.id`  | `AdminRotio#2026`  | Akses penuh (Dashboard, Menu, Berita, Kategori, Galeri, Profil, Pesan, Pengaturan Website, Pengguna) |
| **Editor** | `editor@rotio.id` | `EditorRotio#2026` | Kelola konten (Dashboard, Menu, Berita, Kategori, Galeri)                |

Halaman login dapat diakses langsung melalui `/login`.

---

## Menjalankan Pengujian Otomatis (Pest)

Pastikan database pengujian (`CompanyRotiO_test` sesuai `phpunit.xml`) tersedia, lalu jalankan:

```bash
php vendor/bin/pest
```
