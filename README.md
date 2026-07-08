# PrintKita — Website UMKM Percetakan Digital

> Dibuat sebagai proyek tugas ujian mata kuliah **Internet Programming**
> Tech stack: PHP Native + PDO PostgreSQL + jQuery AJAX + Bootstrap 5

---

## ⚡ Fitur Utama

| Fitur | Keterangan |
|---|---|
| Katalog Produk | Grid produk dengan live filter kategori + search box (jQuery) |
| Keranjang Belanja | Tambah/hapus/ubah qty via AJAX, subtotal update real-time |
| Checkout | Form validasi jQuery + simpan ke PostgreSQL via PDO transaction |
| Lacak Pesanan | Cari berdasarkan kode, tampil stepper status visual |
| Admin Dashboard | Statistik dengan counter animation |
| Admin Produk | CRUD lengkap via modal AJAX (tambah, edit, hapus) |
| Admin Pesanan | Update status via dropdown AJAX, detail via modal |

---

## 🗂️ Struktur Folder

```
/SinarFC (atau /PrintKita)
├── index.php              ← Beranda
├── katalog.php            ← Katalog produk
├── keranjang.php          ← Keranjang belanja
├── checkout.php           ← Checkout & form pesanan
├── sukses.php             ← Konfirmasi pesanan berhasil
├── lacak-pesanan.php      ← Lacak status pesanan
├── config.php             ← Koneksi PDO PostgreSQL & helper functions
├── database.sql           ← Schema PostgreSQL + data dummy
├── README.md              ← Dokumentasi ini
│
├── /admin
│   ├── login.php          ← Login admin
│   ├── logout.php         ← Logout admin
│   ├── dashboard.php      ← Dashboard ringkasan
│   ├── produk.php         ← CRUD produk
│   ├── pesanan.php        ← Kelola pesanan
│   └── /ajax
│       ├── produk.php     ← AJAX endpoint CRUD produk
│       └── pesanan.php    ← AJAX endpoint status & detail pesanan
│
├── /ajax
│   ├── cart.php           ← AJAX endpoint keranjang (add/update/remove)
│   └── lacak.php          ← AJAX endpoint lacak pesanan
│
├── /assets
│   ├── /css
│   │   └── style.css      ← Custom CSS (tema merah-putih Indonesia)
│   ├── /js
│   │   └── main.js        ← Custom JS (ES6+ + jQuery)
│   └── /uploads           ← Folder gambar produk (dibuat otomatis)
│
└── /includes
    ├── header.php         ← Header public (navbar)
    ├── footer.php         ← Footer public
    ├── admin_header.php   ← Header admin (sidebar + session check)
    └── admin_footer.php   ← Footer admin
```

---

## 🚀 Cara Setup & Jalankan

### 1. Prasyarat

- **XAMPP** (PHP ≥ 8.0) dengan ekstensi **`pdo_pgsql`** aktif
- **PostgreSQL** ≥ 13 (terinstal dan berjalan di port 5432)
- Browser modern

### 2. Aktifkan Ekstensi `pdo_pgsql` di XAMPP

1. Buka **XAMPP Control Panel** → klik `Config` di baris Apache → pilih `php.ini`
2. Cari baris berikut dan **hapus titik koma** di depannya:
   ```ini
   ;extension=pdo_pgsql
   ;extension=pgsql
   ```
   Menjadi:
   ```ini
   extension=pdo_pgsql
   extension=pgsql
   ```
3. **Restart Apache** di XAMPP Control Panel

### 3. Buat Database PostgreSQL

**Cara A: via psql CLI**
```bash
# Buka Command Prompt / Terminal
psql -U postgres

# Di dalam psql:
CREATE DATABASE printkita;
\q

# Import schema + data dummy:
psql -U postgres -d printkita -f "C:\xampp\htdocs\projects\SinarFC\database.sql"
```

**Cara B: via pgAdmin**
1. Buka pgAdmin → klik kanan **Databases** → **Create** → **Database**
2. Isi nama: `printkita` → Save
3. Klik kanan database `printkita` → **Query Tool**
4. Buka/paste isi file `database.sql` → tekan **F5** (Execute)

### 4. Setting Koneksi di `config.php`

```php
// Buka file config.php dan ubah sesuai environment PostgreSQL Anda:
define('DB_HOST', '127.0.0.1');      // Host (gunakan 127.0.0.1 bukan localhost)
define('DB_PORT', '5432');           // Port PostgreSQL (default: 5432)
define('DB_NAME', 'printkita');      // Nama database
define('DB_USER', 'postgres');       // Username PostgreSQL Anda
define('DB_PASS', 'postgres');       // Password PostgreSQL Anda
```

> ⚠️ **Catatan**: Gunakan `127.0.0.1` (bukan `localhost`) karena PHP kadang mencoba koneksi socket Unix untuk `localhost` yang tidak didukung `pdo_pgsql` di Windows.

### 5. Letakkan Project di Folder XAMPP

Pastikan folder project ada di:
```
C:\xampp\htdocs\projects\SinarFC\
```
atau disesuaikan dengan nama folder project Anda.

### 6. Buat Folder Uploads

Folder untuk gambar produk dibuat otomatis saat pertama kali upload gambar. Jika diperlukan buat manual:
```
C:\xampp\htdocs\projects\SinarFC\assets\uploads\
```

---

## 🧪 Urutan Testing / Demo

| Langkah | URL | Yang Dilakukan |
|---|---|---|
| 1 | `/index.php` | Cek hero, kategori, produk unggulan |
| 2 | `/katalog.php` | Test filter kategori & search (tanpa reload) |
| 3 | `/katalog.php` | Klik "Tambah" → cek badge navbar update + toast |
| 4 | `/keranjang.php` | Ubah qty +/- → subtotal update live |
| 5 | `/checkout.php` | Isi form (test validasi jQuery dulu) → submit |
| 6 | `/sukses.php` | Cek kode pesanan tampil |
| 7 | `/lacak-pesanan.php` | Input kode → cek stepper status |
| 8 | `/admin/login.php` | Login: `admin` / `admin123` |
| 9 | `/admin/dashboard.php` | Cek counter animation, statistik |
| 10 | `/admin/produk.php` | Tambah produk baru via modal → edit → hapus |
| 11 | `/admin/pesanan.php` | Ubah status pesanan via dropdown (tanpa reload) |
| 12 | `/admin/pesanan.php` | Klik kode pesanan → lihat modal detail item |

---

## 🔐 Akun Admin Default

| Username | Password |
|---|---|
| `admin` | `admin123` |

> Password disimpan sebagai **bcrypt hash** (`password_hash()`) di kolom `password` tabel `admin`.
>
> Untuk generate hash baru, jalankan di PHP:
> ```php
> echo password_hash('passwordbaru', PASSWORD_DEFAULT);
> ```
> Lalu update di database:
> ```sql
> UPDATE admin SET password = '$2y$...' WHERE username = 'admin';
> ```

---

## 📦 Teknologi yang Digunakan

| Layer | Teknologi |
|---|---|
| Frontend | HTML5 semantik, CSS3 (Custom Properties, Grid, Flexbox, Animation) |
| UI Framework | Bootstrap 5 via CDN |
| Icons | Bootstrap Icons via CDN |
| Font | Google Fonts — Inter (body) + Outfit (heading) |
| JavaScript | Vanilla ES6+ + jQuery 3.7 via CDN |
| Backend | PHP 8 Native (Prosedural + OOP sederhana) |
| Database | **PostgreSQL** (driver `pdo_pgsql`) |
| Session | PHP Session native (keranjang + auth admin) |

---

## 🎨 Desain

- **Tema Warna**: Merah (#E4141B) + Putih (#FFFFFF) — terinspirasi bendera Indonesia
- **Navbar**: Background gelap (#1A1A1A) dengan garis bawah merah
- **Animasi**: Scroll-triggered via Intersection Observer, counter animation, hover transitions
- **Toast**: Notifikasi custom slide-in/out (tanpa `alert()` bawaan)
- **Responsif**: Mobile-first, navbar collapse di mobile

---

*Dibuat untuk tugas ujian Internet Programming — PrintKita © 2026*
