# Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah

Prototipe untuk **Uji Kompetensi Tenaga Ahli Full Stack Developer 2026**,
Dinas Komunikasi dan Informatika Kabupaten Lampung Utara.

Peserta: **[ISI NAMA LENGKAP]**

Sistem satu pintu untuk mencatat, memverifikasi, memprioritaskan, dan memantau permintaan
pengembangan aplikasi dari perangkat daerah, lewat web dan aplikasi Android.

## 1. Sistem identitas

| Komponen | Pilihan | Versi |
| --- | --- | --- |
| Backend dan REST API | Laravel (arsitektur MVC) | 13.46.0 |
| Bahasa backend | PHP | **8.4.1 atau lebih baru** (diuji di 8.5.12), lihat bagian 12 |
| Database | MySQL (diuji lewat Laragon); MariaDB 10.6+ seharusnya kompatibel | - |
| Token API | Laravel Sanctum (Bearer token) | - |
| Frontend web | HTML5, CSS3, JavaScript, Bootstrap 5.3, DataTables (jQuery) | disimpan lokal di `backend/public/vendor` |
| Mobile | React Native dengan Expo | Expo SDK [ISI dari `mobile/package.json`] |
| Penyimpanan token (mobile) | `expo-secure-store` | - |
| Alat uji API | Postman | koleksi di `docs/` |

Zona waktu aplikasi `Asia/Jakarta` (WIB), antarmuka berbahasa Indonesia.

## 2. Struktur repositori

```
backend/     Kode web dan REST API (Laravel)
mobile/      Kode aplikasi Android (Expo / React Native)
docs/        ERD, koleksi Postman, pernyataan AI, screenshots
release/     APK siap pasang
README.md    Dokumen ini
```

## 3. Persyaratan lingkungan

- PHP 8.4.1+ dengan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `tokenizer`, `xml`
- Composer 2.x
- MySQL 8.x atau MariaDB 10.6+
- Node.js 20+ dan npm (hanya untuk menjalankan mobile dari kode sumber)
- Linux (Nginx/Apache) atau Windows; Docker **tidak** disediakan

## 4. Instalasi backend (dari nol)

```bash
cd backend
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
```

Buat database kosong, lalu sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `backend/.env` bila perlu
(nilai bawaan: database `diskominfo_permintaan`, user `root`, tanpa password):

```bash
mysql -u root -e "CREATE DATABASE diskominfo_permintaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Bangun skema dan data uji, lalu jalankan:

```bash
php artisan migrate:fresh --seed
php artisan serve --host=0.0.0.0 --port=8000
```

Web: <http://127.0.0.1:8000> (otomatis ke halaman login). API: <http://127.0.0.1:8000/api>.

Di Linux, pastikan `storage/` dan `bootstrap/cache/` dapat ditulis oleh pengguna web server
(`chmod -R ug+rw storage bootstrap/cache`). Lampiran disimpan di storage **privat**
(`storage/app/private/lampiran`), bukan di folder publik.

Aset Bootstrap dan DataTables sudah disertakan di `backend/public/vendor`, jadi tidak perlu `npm install`
di backend dan tidak perlu internet saat dijalankan.

## 5. Akun uji (dari seeder)

| Peran | Username | Password |
| --- | --- | --- |
| Admin Diskominfo | `admin` | `Admin#2026` |
| Developer 1 | `dev1` | `Dev#2026` |
| Developer 2 | `dev2` | `Dev#2026` |
| Operator Dinas | `operator.dinas` | `Operator#2026` |
| Operator Kecamatan | `operator.kecamatan` | `Operator#2026` |

Seeder membuat 5 perangkat daerah fiktif, 5 akun di atas, dan 15 permintaan yang tersebar di
keenam status dan ketiga prioritas, lengkap dengan 40 baris riwayat status.
Surel akun berbentuk `<username>@contoh.test`. API juga menerima surel sebagai pengganti username.

## 6. Aplikasi mobile

APK siap pasang: `release/permintaan-diskominfo.apk` (target Android 10+).

Dari kode sumber:

```bash
cd mobile
npm install
npx expo start        # buka dengan Expo Go (ponsel dan laptop satu jaringan Wi-Fi)
```

### Mengatur ulang BASE_URL server

Alamat API **tidak ditanam permanen**. Di layar login ada kolom **Alamat server**; isi lalu tekan Masuk,
dan alamat itu tersimpan di penyimpanan perangkat (AsyncStorage). Tidak perlu kompilasi ulang.

| Situasi | Alamat yang diisi |
| --- | --- |
| Emulator Android di laptop yang sama | `http://10.0.2.2:8000/api` |
| Ponsel fisik, satu Wi-Fi dengan laptop | `http://<IP-laptop>:8000/api` (cek dengan `ipconfig` atau `ip a`) |

Nilai awal kolom itu ada di konstanta `URL_BAWAAN` dalam `mobile/src/storage.js`.
Jalankan backend dengan `--host=0.0.0.0` dan izinkan PHP pada firewall jaringan privat bila ponsel tidak bisa terhubung.

Fitur: login, daftar permintaan (sesuai hak akses), detail dengan riwayat status, logout.
Token disimpan di Secure Storage, daftar mendukung pull-to-refresh serta penanganan data kosong,
indikator muat, dan galat jaringan. Token yang kedaluwarsa atau dicabut otomatis mengembalikan ke layar login.

## 7. Alur bisnis dan hak akses

Alur: Operator mengajukan, Admin memverifikasi dan menugaskan, Developer mengerjakan lalu menyelesaikan.

| Dari | Ke | Dilakukan oleh | Syarat |
| --- | --- | --- | --- |
| (baru) | Diajukan | Operator | Formulir valid |
| Diajukan | Diverifikasi | Admin | - |
| Diajukan | Ditolak | Admin | Alasan wajib |
| Diverifikasi | Disetujui | Admin | Prioritas dan developer wajib |
| Disetujui | Dikerjakan | Developer yang ditugaskan | - |
| Dikerjakan | Selesai | Developer yang ditugaskan | Catatan wajib |

Seluruh aturan ini ditegakkan **di server** pada satu kelas, `PermintaanStatusService`, yang dipakai web dan API.
Transisi tidak sah dibalas 422 dengan pesan jelas; peran atau kepemilikan yang salah dibalas 403.
Perubahan status dan penulisan riwayat berjalan dalam satu transaksi dengan penguncian baris.

| Kemampuan | Admin | Developer | Operator |
| --- | --- | --- | --- |
| Kelola pengguna, perangkat daerah, dan penugasan | Ya | Tidak | Tidak |
| Ubah status Dikerjakan/Selesai | Tidak | Ya (tugasnya) | Tidak |
| Melihat data | Semua | Hanya tugasnya | Hanya perangkat daerahnya |
| Ubah/hapus permintaan | Tidak | Tidak | Milik sendiri, selama status Diajukan |
| Hapus riwayat status | Tidak ada | Tidak ada | Tidak ada |

Aturan "siapa boleh melihat data apa" ada di satu tempat (`Permintaan::scopeDapatDilihat` dan `PermintaanPolicy`),
dipakai oleh daftar web, dashboard, dan API, sehingga ketiganya tidak bisa berbeda.

## 8. Endpoint REST API

Basis: `/api`. Semua respons berformat JSON. Token dikirim lewat header `Authorization: Bearer <token>`.

| Metode | Rute | Autentikasi | Keterangan |
| --- | --- | --- | --- |
| POST | `/api/login` | Tidak | Body `{"username","password"}` (username atau surel). Mengembalikan `data.token` |
| POST | `/api/logout` | Bearer | Mencabut token yang sedang dipakai |
| GET | `/api/me` | Bearer | Profil pengguna aktif |
| GET | `/api/permintaan` | Bearer | Parameter opsional `status`, `page`, `per_page` (maks. 50) |
| GET | `/api/permintaan/{id}` | Bearer | Detail lengkap dengan lampiran dan riwayat |

Contoh:

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"Admin#2026"}'

curl http://127.0.0.1:8000/api/permintaan?status=selesai&per_page=3 \
  -H "Accept: application/json" -H "Authorization: Bearer <token>"
```

Bentuk respons:

```json
{
  "success": true,
  "message": "Data permintaan berhasil diambil",
  "data": [ { "id": 15, "nomor": "REQ-2026-0015", "status": "ditolak", "...": "..." } ],
  "meta": { "page": 1, "per_page": 10, "total": 15, "last_page": 2 }
}
```

| Kode | Arti |
| --- | --- |
| 200 | Berhasil |
| 401 | Login gagal, atau token tidak valid, kedaluwarsa, atau sudah dicabut |
| 403 | Tidak berhak (misalnya membuka permintaan milik perangkat daerah lain) |
| 404 | Data atau rute tidak ada |
| 405 | Metode HTTP tidak diizinkan |
| 422 | Validasi gagal, berisi objek `errors` |
| 429 | Terlalu banyak percobaan login (batas 10 per menit) |
| 500 | Galat server, pesan generik tanpa stack trace |

Koleksi uji: `docs/postman_collection.json`.

### Rute web utama

| Rute | Keterangan |
| --- | --- |
| `GET/POST /login`, `POST /logout` | Autentikasi berbasis sesi |
| `GET /dashboard` | Ringkasan per status; admin juga per perangkat daerah dan prioritas |
| `GET /permintaan` | Daftar (DataTables: cari, urut, paginasi, filter status) |
| `GET /permintaan/buat`, `POST /permintaan` | Pengajuan (operator) dengan unggah lampiran |
| `GET /permintaan/{id}` | Detail dan riwayat status |
| `GET/PUT/DELETE /permintaan/{id}...` | Ubah dan hapus (operator, status Diajukan) |
| `POST /permintaan/{id}/status` | Ubah status lewat `fetch` tanpa memuat ulang halaman |
| `GET /lampiran/{id}` | Unduh lampiran; dicek policy |
| `/master/pengguna`, `/master/perangkat-daerah` | CRUD data master, khusus admin |

## 9. Keamanan

- Kata sandi di-hash bcrypt; sesi diregenerasi setelah login; login dibatasi 10 percobaan per menit.
- Anti SQL injection lewat Eloquent dan kueri berparameter; anti XSS lewat escaping `{{ }}` dan `textContent`; CSRF lewat `@csrf` dan header `X-CSRF-TOKEN` pada `fetch`.
- Anti manipulasi ID: policy pada setiap akses detail dan lampiran, serta pembatasan data di level query.
- Mass assignment dicegah: hanya kolom yang divalidasi (`safe()->only(...)`) yang disimpan; `status`, `pemohon_id`, dan `perangkat_daerah_id` tidak pernah diterima dari formulir.
- Unggah berkas: hanya PDF/JPG/PNG, maksimal 2 MB, maksimal 5 berkas, divalidasi di server, disimpan di storage privat.
- Galat API tidak membocorkan stack trace; `.env.example` memakai `APP_DEBUG=false`; `.env` tidak ikut repositori.
- Token API berumur terbatas dan dicabut saat logout, atau saat peran/password pengguna diubah admin.

## 10. Dokumentasi pendukung

- `docs/erd.png` (dan `erd.svg`): ERD lima tabel (`perangkat_daerah`, `users`, `permintaan`, `riwayat_status`, `lampiran`)
- `docs/postman_collection.json`: koleksi uji API
- `docs/screenshots/`: tangkapan layar web dan mobile
- `docs/pernyataan-ai.md`: pernyataan penggunaan AI

## 11. Pengujian yang dilakukan

Seluruhnya manual:

- Web: alur lengkap Operator → Admin → Developer di Chrome, uji lintas peran dan lintas perangkat daerah (hasil 403), validasi unggah, lebar layar 360 px.
- API: 11 skenario di Postman (login berhasil, salah, dan kosong; paginasi dan filter; 401, 403, 404, 422; logout lalu token dipakai lagi).
- Mobile: dijalankan lewat Expo Go pada ponsel Android fisik, termasuk uji galat jaringan.

## 12. Log kejujuran

**Berfungsi:** seluruh poin bagian 7 sampai 9, termasuk dashboard, data master, dan lima endpoint API.

**Keterbatasan dan hal yang belum dikerjakan:**

- **Versi PHP.** Proyek memakai Laravel 13, dan `composer.lock` memuat Symfony 8.2 yang mensyaratkan PHP 8.4.1 atau lebih baru.
  Ini **lebih tinggi** daripada PHP 8.2+ pada spesifikasi. Pada PHP di bawah 8.4.1, `composer install` akan gagal.
  Diuji hanya di PHP 8.5.12.
- Developer hanya bisa menulis catatan saat mengubah status; belum ada catatan progres terpisah tanpa perpindahan status.
- Mobile tidak memakai pustaka navigasi atau pustaka state management: state ditangani dengan React hooks di `App.js`,
  dan belum ada lapisan model terpisah (hanya lapisan layanan API di `src/api.js`). Mobile belum bisa mengunduh lampiran atau mengubah status.
- APK mengizinkan lalu lintas HTTP biasa (`usesCleartextTraffic`) agar bisa terhubung ke server lokal; untuk produksi sebaiknya memakai HTTPS.
- Login web hanya menerima username; surel hanya diterima oleh API.
- Batas `post_max_size` bawaan PHP (8 MB) dapat menggagalkan unggah 5 berkas 2 MB sekaligus; naikkan di `php.ini` bila perlu.
- Tidak ada pengujian otomatis, Docker, maupun deployment ke server publik; seluruhnya dijalankan lokal.
- Gambar ERD dan kerangka sebagian kode dibuat dengan bantuan AI (lihat `docs/pernyataan-ai.md`).
