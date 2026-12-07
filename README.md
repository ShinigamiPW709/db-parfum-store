# 🧴 DB Parfum Store

Sistem e-commerce reseller parfum — PHP native tanpa framework.

- **Live Demo:** [https://dbparfumestore.my.id](https://dbparfumestore.my.id)

## Persyaratan

- **XAMPP** (PHP 8.1+, MySQL/MariaDB, Apache)
- **Composer** (untuk dependency management — opsional saat ini)
- **mod_rewrite** aktif di Apache

## Cara Setup

### 1. Copy Folder

Copy/clone seluruh folder `parfum-store` ke dalam direktori htdocs XAMPP:

```
C:\xampp\htdocs\parfum-store
```

### 2. Buat Database

1. Buka **phpMyAdmin** di browser: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Buat database baru dengan nama `parfum_store`
3. Import file `parfum_store.sql`

### 3. Konfigurasi Environment

File `.env` sudah tersedia di root proyek dengan konfigurasi default untuk XAMPP:

```env
APP_ENV=local
APP_URL=http://localhost/parfum-store/public

DB_HOST=localhost
DB_PORT=3306
DB_NAME=parfum_store
DB_USER=root
DB_PASS=
```

Sesuaikan jika password MySQL Anda berbeda.

### 4. Pastikan mod_rewrite Aktif

Buka file `C:\xampp\apache\conf\httpd.conf`, pastikan baris berikut TIDAK dikomentari:

```apache
LoadModule rewrite_module modules/mod_rewrite.so
```

Dan pastikan `AllowOverride All` pada direktori htdocs:

```apache
<Directory "C:/xampp/htdocs">
    AllowOverride All
</Directory>
```

Restart Apache setelah perubahan.

### 5. Akses Aplikasi

- **Customer**: [http://localhost/parfum-store/public/](http://localhost/parfum-store/public/)
- **Admin**: [http://localhost/parfum-store/public/admin](http://localhost/parfum-store/public/admin)

> Jika mod_rewrite tidak aktif, akses via query string:
> `http://localhost/parfum-store/public/index.php?url=katalog`

## Struktur Folder

```
parfum-store/
├── public/                  # Document root
│   ├── index.php            # Front controller
│   ├── .htaccess            # URL rewriting
│   └── assets/              # CSS, JS, gambar
├── app/
│   ├── config/              # Konfigurasi (env, database, app)
│   ├── core/                # Router, Database, Controller, Session, Auth
│   ├── controllers/
│   │   ├── customer/        # Controller sisi pelanggan
│   │   └── admin/           # Controller sisi admin
│   ├── models/              # Model (1 file per tabel)
│   └── views/
│       ├── customer/        # View pelanggan + partials
│       └── admin/           # View admin + partials + sidebar
├── database/
│   ├── schema.sql           # Struktur tabel
│   └── seed.sql             # Data awal
├── vendor/                  # Composer dependencies (auto-generated)
├── .env                     # Konfigurasi environment (JANGAN commit)
├── .gitignore
├── composer.json
└── README.md
```

## Migrasi ke Hosting

1. Upload semua file kecuali `.env`
2. Buat file `.env` baru di hosting dengan konfigurasi produksi:
   ```env
   APP_ENV=production
   APP_URL=https://domainanda.com
   DB_HOST=...
   DB_NAME=...
   DB_USER=...
   DB_PASS=...
   ```
3. Set document root hosting ke folder `/public`
4. Update `RewriteBase` di `.htaccess` jika perlu (menjadi `/` jika public adalah root)
5. Import `schema.sql` dan `seed.sql` ke database hosting

## Tech Stack

- **PHP** 8.1+ (native, tanpa framework)
- **MySQL/MariaDB** via PDO
- **Tailwind CSS** (CDN)
- **Alpine.js** (CDN)
- **Composer** (untuk Midtrans SDK di task selanjutnya)
