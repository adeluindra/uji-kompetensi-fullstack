# Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah

Prototipe Uji Kompetensi Tenaga Ahli Full Stack Developer 2026, Diskominfo Kabupaten Lampung Utara.

## 1. Identitas

| Item | Keterangan |
| --- | --- |
| Peserta | Moh. Syafiq Ade Luwindra |
| Backend | Laravel 13.x (`laravel/framework ^13.17`), PHP 8.3+ (dikembangkan dan diuji di PHP 8.5) |
| Autentikasi | Sesi (web), Laravel Sanctum (API, Bearer token) |
| Frontend web | Blade, HTML5, CSS3, JavaScript, Bootstrap 5, DataTables (aset lokal di `backend/public/vendor`) |
| Database | MySQL / MariaDB |
| Mobile | React Native (Expo ~58, React Native 0.88), target Android 10+ |

## 2. Arsitektur singkat

```
Web (Blade + Bootstrap 5) ─┐
                           ├─► Laravel (MVC, Policy, Service) ─► MySQL/MariaDB
Mobile (Expo RN) ── REST API (JSON, Sanctum) ─┘
```

- Aturan perpindahan status dan hak akses ditegakkan di server: `PermintaanStatusService`, `PermintaanPolicy`, middleware `peran`, dan scope `dapatDilihat`.
- Web dan API memakai satu service yang sama untuk mengubah status, sehingga aturan tidak terduplikasi.
- Lampiran disimpan di `storage/app/private` dan hanya bisa diunduh lewat controller yang memeriksa hak akses.
- ERD ada di `docs/erd.png`.

## 3. Kebutuhan sistem dan instalasi

Kebutuhan: PHP 8.3+ (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`), Composer, MySQL 8 atau MariaDB 10.6+.

```bash
cd backend
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
```

Buat database kosong bernama `diskominfo_permintaan`, lalu cek `DB_*` di `.env` (bawaan: user `root`, password kosong). Kemudian:

```bash
php artisan migrate:fresh --seed
php artisan serve --host=0.0.0.0 --port=8000
```

Web dapat dibuka di `http://localhost:8000`. Catatan konfigurasi: `.env.example` memakai `APP_ENV=local` dan `APP_DEBUG=false`, sehingga stack trace tidak ditampilkan.

## 4. Aplikasi mobile

Pasang APK dari `release/permintaan-diskominfo.apk` di Android 10+ (izinkan instalasi dari sumber tidak dikenal).

Alamat server dapat diubah **tanpa build ulang** lewat layar login (nilai awal `http://10.0.2.2:8000/api`, khusus emulator Android). Untuk ponsel asli:

1. Jalankan server dengan `--host=0.0.0.0` (lihat bagian 3).
2. Ponsel dan laptop harus satu jaringan.
3. Isi alamat server di layar login, misalnya `http://192.168.1.10:8000/api` (ganti dengan IP laptop).

Menjalankan dari source:

```bash
cd mobile
npm install
npx expo start
```

Token disimpan di `expo-secure-store`.

## 5. Akun uji (dari seeder)

| Peran | Username | Password | Perangkat daerah |
| --- | --- | --- | --- |
| Admin Diskominfo | `admin` | `Admin#2026` | Diskominfo |
| Developer | `dev1` | `Dev#2026` | Diskominfo |
| Developer | `dev2` | `Dev#2026` | Diskominfo |
| Operator | `operator.dinas` | `Operator#2026` | Dinas Contoh A |
| Operator | `operator.kecamatan` | `Operator#2026` | Kecamatan Contoh B |

Seeder membuat 5 perangkat daerah fiktif dan 15 permintaan di semua status lengkap dengan riwayatnya. Seluruh data adalah data fiktif.

## 6. Endpoint API

Semua respons berformat `{ success, message, data, meta }`. Kode galat: 401, 403, 404, 422 (dengan `errors`), dan 500 tanpa stack trace.

| Metode | Path | Auth | Fungsi |
| --- | --- | --- | --- |
| POST | `/api/login` | Tidak | Login (username atau email), mengembalikan token |
| POST | `/api/logout` | Bearer | Mencabut token yang dipakai |
| GET | `/api/me` | Bearer | Profil pengguna aktif |
| GET | `/api/permintaan` | Bearer | Daftar sesuai hak akses; parameter `status`, `page`, `per_page` |
| GET | `/api/permintaan/{id}` | Bearer | Detail beserta riwayat status |

Contoh:

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"Admin#2026"}'

curl http://localhost:8000/api/permintaan?status=diajukan \
  -H "Accept: application/json" -H "Authorization: Bearer <TOKEN>"
```

Koleksi Postman: `docs/postman_collection.json`.

## 7. Status fitur

Selesai:

- Login/logout sesi, tiga peran dengan pembatasan di backend (middleware, policy, scope query)
- CRUD permintaan oleh operator (hanya milik sendiri dan selama berstatus Diajukan), lampiran PDF/JPG/PNG maksimal 2 MB
- Enam status dengan transisi tervalidasi di server dan riwayat otomatis
- Dashboard, tabel interaktif DataTables, ubah status via Fetch tanpa muat ulang halaman
- Data master pengguna dan perangkat daerah (admin)
- REST API lima endpoint wajib dengan token Sanctum
- Mobile: login, daftar permintaan, detail dengan riwayat, logout

Belum selesai / keterbatasan:

- [ISI DENGAN JUJUR. Contoh: endpoint tambahan untuk membuat permintaan lewat API belum dibuat. Hapus baris ini bila tidak ada.]

## 8. Library dan template pihak ketiga

Laravel, Laravel Sanctum, Laravel Tinker, Bootstrap 5, DataTables, jQuery, Expo, React Native, `expo-secure-store`, `@react-native-async-storage/async-storage`.

## 9. Penggunaan AI

Lihat `docs/pernyataan-ai.md`.

## 10. Struktur repositori

```
/backend    kode web dan API (Laravel)
/mobile     kode aplikasi mobile (Expo React Native)
/docs       ERD, koleksi Postman, pernyataan AI
/release    APK hasil build
README.md
```
