# Portofolio

Aplikasi portfolio dan CMS berbasis Laravel. Konten profil, proyek, pengalaman, keahlian, dan pesan dikelola melalui dashboard admin.

## Stack

- PHP 8.3+
- Laravel 13
- MySQL atau SQLite
- Node.js dan npm untuk asset frontend

## Persiapan lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Edit `.env` untuk database yang digunakan. Untuk SQLite, buat file database jika belum tersedia:

```bash
# Linux/macOS
mkdir -p database
touch database/database.sqlite
```

```powershell
# Windows
New-Item -ItemType File -Force database/database.sqlite
```

Kemudian jalankan migrasi dan build asset:

```bash
php artisan migrate
npm ci
npm run build
php artisan serve
```

Buka URL lokal yang ditampilkan oleh Artisan. Jangan mengunggah `.env`, database lokal, kredensial, atau file upload ke Git.

## Admin

Akun admin tidak dibuat otomatis dan tidak ada kredensial default. Mekanisme setup admin pertama pada aplikasi dibatasi menurut konfigurasi deployment. Tinjau `app/Http/Controllers/Admin/AdminSetupController.php` dan atur akses deployment secara aman sebelum menggunakan fitur tersebut di server sendiri. Jangan membuka endpoint setup secara publik tanpa kontrol akses yang sesuai.

Setelah memiliki akun, masuk melalui `/login`; halaman CMS berada di `/admin`.

## Pengembangan dan tes

```bash
npm run dev
php artisan test
vendor/bin/pint --test
npm run build
```

Suite menggunakan konfigurasi database test terpisah. Untuk tes fitur, lihat konfigurasi `phpunit.xml`.

## Fitur

- Halaman portfolio publik responsif
- CMS untuk proyek, pengalaman, keahlian, profil, dan pesan masuk
- Editor WYSIWYG sederhana untuk bagian Tentang Saya dengan sanitasi HTML di server
- Tautan WhatsApp dari profil
- Setup admin pertama dengan batas akses

## Catatan kontribusi

Pastikan tes dan pemeriksaan style lulus sebelum mengirim perubahan. Jangan sertakan data pribadi, kredensial, database, atau upload runtime.
