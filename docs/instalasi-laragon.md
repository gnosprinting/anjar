# Menjalankan Portfolio CMS di Laragon

## Prasyarat

- Laragon dengan PHP 8.3+, Composer, MySQL/MariaDB, Node.js, dan npm.
- Ekstensi PHP yang dibutuhkan Laravel, termasuk `pdo_mysql` atau `pdo_sqlite` sesuai database.

## Instalasi lokal

Buka folder proyek di terminal, lalu jalankan:

```bash
composer install
npm ci
cp .env.example .env
php artisan key:generate
```

Di Windows PowerShell, ganti `cp` dengan:

```powershell
Copy-Item .env.example .env
```

Atur nilai `DB_*` di `.env` untuk database lokal. Jika memilih SQLite, buat file database `database/database.sqlite` terlebih dahulu. Jalankan migrasi dan build asset:

```bash
php artisan migrate
php artisan storage:link
npm run build
```

Jangan menaruh `.env`, kredensial, database lokal, atau file upload dalam Git.

## Admin pertama

Tidak ada akun admin bawaan. Buat akun pertama secara lokal melalui prompt terminal:

```bash
php artisan app:create-admin
```

Prompt meminta nama, email, serta kata sandi dan konfirmasinya. Kata sandi tidak dimasukkan sebagai argumen perintah. Perintah menolak pembuatan admin tambahan jika akun sudah ada.

Untuk pengembangan lokal, jalankan:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Buka `http://127.0.0.1:8000`; login admin tersedia di `/login` dan dashboard di `/admin`. Server development diikat ke loopback, bukan alamat LAN.

> Endpoint `/setup-admin` memiliki pembatasan alamat IP tertentu pada konfigurasi aplikasi saat ini. Jangan mengubah atau membuka aksesnya secara publik tanpa meninjau dan menyesuaikan kontrol akses untuk lingkungan deployment.

## Fitur

- Halaman portfolio publik responsif.
- CMS untuk proyek, pengalaman, keahlian, profil, dan pesan masuk.
- Editor WYSIWYG sederhana pada bagian Tentang Saya dengan sanitasi HTML di server.
- Foto/CV profil dan tautan WhatsApp.
- Validasi server, proteksi CSRF, throttle login/form kontak, dan honeypot form kontak.

## Verifikasi

```bash
php artisan test --compact
vendor/bin/pint --test
npm run build
```

Tes menggunakan database test terpisah. Pastikan konfigurasi test tidak menunjuk ke database produksi.

## Sebelum hosting

Gunakan database dan akun dengan hak minimum, HTTPS, `APP_ENV=production`, `APP_DEBUG=false`, serta document root pada folder `public/`. Atur akses admin dan endpoint setup sesuai deployment, gunakan `APP_KEY` unik, buat backup sebelum migrasi, dan uji pemulihan database serta `storage/app/public`.