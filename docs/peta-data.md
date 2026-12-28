# Peta Data — Personal Portfolio CMS

## Prinsip

- Konten publik berasal dari satu database; identitas pemilik sengaja berupa placeholder sampai diisi Anjar.
- Dashboard memakai satu akun administrator untuk pemilik situs. Tidak ada registrasi publik.
- Proyek dan pengalaman yang berstatus draft/tidak aktif tidak tampil di situs publik.
- Pesan pengunjung disimpan sebagai data privat dan hanya dapat dibaca administrator.
- File CV dan gambar proyek disimpan di storage publik Laravel; jangan menyimpan file biner ke database.
- WhatsApp adalah tautan langsung ke nomor yang kelak diisi pemilik, bukan integrasi pengiriman otomatis.

## Entitas

### users

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | Primary key Laravel |
| name | varchar(255) | Nama administrator |
| email | varchar(255) | Unique, dipakai untuk login |
| password | varchar(255) | Hash Laravel, jangan pernah disimpan polos |
| timestamps | datetime | Audit perubahan dasar |

### profile_settings

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | Primary key |
| full_name | varchar(120) | Default placeholder; wajib setelah profil dilengkapi |
| professional_title | varchar(160) | Jabatan/posisi profesional |
| tagline | varchar(255), nullable | Ringkasan hero |
| about | text, nullable | Deskripsi profil |
| email | varchar(255), nullable | Email kontak publik |
| phone | varchar(40), nullable | Nomor kontak |
| whatsapp_number | varchar(30), nullable | Nomor internasional digit saja untuk tautan wa.me |
| location | varchar(120), nullable | Lokasi |
| cv_path | varchar(255), nullable | Lokasi file CV pada public disk |
| avatar_path | varchar(255), nullable | Foto profil pada public disk |
| timestamps | datetime | Satu baris konfigurasi aktif |

### projects

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | Primary key |
| title | varchar(180) | Wajib |
| slug | varchar(200) | Unique, dibuat dari judul |
| summary | varchar(500) | Ringkasan kartu |
| description | longtext | Detail proyek |
| tech_stack | json | Daftar teknologi |
| cover_image | varchar(255), nullable | Gambar pada public disk |
| project_url | varchar(255), nullable | URL demo |
| source_url | varchar(255), nullable | URL repositori |
| is_featured | boolean | Tampil di bagian unggulan |
| is_published | boolean | Hanya proyek terbit yang dapat diakses publik |
| sort_order | unsigned integer | Urutan tampilan |
| timestamps | datetime | — |

### experiences

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | Primary key |
| role | varchar(160) | Jabatan/peran |
| organization | varchar(180) | Perusahaan/organisasi |
| location | varchar(120), nullable | Lokasi kerja |
| started_on | date | Awal pengalaman |
| ended_on | date, nullable | NULL berarti masih berlangsung |
| description | text, nullable | Tanggung jawab dan capaian |
| sort_order | unsigned integer | Urutan kronologis di halaman publik |
| is_visible | boolean | Sakelar tampil/sembunyi |
| timestamps | datetime | — |

### contact_messages

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | Primary key |
| name | varchar(120) | Wajib |
| email | varchar(255) | Wajib, format email |
| subject | varchar(180), nullable | Topik pesan |
| message | text | Wajib |
| read_at | datetime, nullable | NULL berarti belum dibaca |
| timestamps | datetime | — |

## Aturan bisnis

- Hanya administrator terautentikasi dapat mengelola profil, proyek, pengalaman, CV, dan pesan masuk.
- Form kontak publik divalidasi server-side dan diberi pembatasan frekuensi untuk menekan spam.
- Slug proyek harus unik; perubahan judul tidak boleh membuat slug proyek lain tertimpa.
- Proyek yang tidak dipublikasikan dan pengalaman tersembunyi tidak masuk query halaman publik.
- CV/gambar yang diganti atau dihapus dibersihkan dari storage agar tidak menumpuk file yatim.
- Nomor WhatsApp dinormalisasi ke digit internasional; tombol kontak disembunyikan jika nomor belum disetel.
- Kontak dan CV bersifat opsional saat instalasi; bagian yang datanya kosong tidak menampilkan tautan rusak.

## Alur

| Alur | Langkah |
|---|---|
| Setup admin | Jalankan perintah CLI pembuatan admin, isi nama/email/password secara interaktif; tidak ada kredensial default |
| Kelola proyek | Login → daftar proyek → tambah/edit → unggah gambar opsional → simpan sebagai draft atau terbitkan |
| Kelola pengalaman | Login → tambah/edit pengalaman → tandai masih berlangsung bila tanggal akhir kosong → atur visibilitas |
| Perbarui profil/CV | Login → edit informasi profil → unggah CV PDF/foto opsional → simpan |
| Kontak pengunjung | Isi form publik → validasi dan rate limit → simpan pesan → admin menandai sudah dibaca |
| Hubungi via WhatsApp | Klik CTA → buka wa.me dengan nomor yang dikonfigurasi pemilik |

## Yang sengaja belum dibuat

- Multi-admin, role/permission, registrasi publik, dan reset password email.
- Editor blok CMS generik, blog, komentar, analitik pihak ketiga, dan notifikasi email otomatis.
- Hosting/produksi, domain, HTTPS, queue worker, dan backup otomatis.
- Isi identitas profesional, foto/CV asli, nomor telepon, dan konten proyek nyata; semuanya menunggu data dari pemilik.
