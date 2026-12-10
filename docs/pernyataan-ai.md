# Pernyataan Penggunaan AI

Nama peserta: MOH. SYAFIQ ADE LUWINDRA
Alat AI yang dipakai: Claude (Anthropic), lewat antarmuka chat

| Bagian / berkas | Bentuk bantuan AI | Cara saya memverifikasi |
| --- | --- | --- |
| Pemahaman soal (`docx` dan `pdf`) | AI merangkum ketentuan soal dan mencatat bagian yang tidak konsisten (tanggal sesi praktik, cara pengumpulan) | Saya membaca ulang dokumen soal dan mencocokkan ringkasannya |
| Migration dan skema database (`backend/database/migrations`) | AI mengusulkan struktur tabel, indeks, dan foreign key; saya mengetik migration langkah demi langkah | Menjalankan `migrate:fresh --seed`, memeriksa tabel dan indeks lewat query MySQL |
| Seeder (`DatabaseSeeder.php`) | AI menulis kerangka seeder; saya menjalankannya dan memeriksa hasilnya | Query `GROUP BY status`, jumlah riwayat, dan awalan hash bcrypt |
| Model, policy, dan service perubahan status (`app/Models`, `PermintaanPolicy`, `PermintaanStatusService`) | AI menulis draf aturan transisi dan pembatasan hak akses | Menguji tiap peran dengan akun berbeda, termasuk memanggil endpoint status lewat konsol browser dengan transisi tidak sah (hasil 403 dan 422) |
| Controller dan tampilan web (Blade, DataTables, form, dashboard, data master) | AI menulis draf kode dan tampilan | Menguji alur tiap peran di browser dan lebar layar 360 px, mencoba membuka data milik instansi lain |
| REST API (`routes/api.php`, `Api/*Controller`, penanganan galat di `bootstrap/app.php`) | AI menulis draf kode dan format respons | Menguji semua skenario di Postman (koleksi di `docs/`), termasuk 401, 403, 404, dan 422 |
| Aplikasi mobile (`mobile/`, Expo React Native) | AI menulis draf layar, lapisan API, dan penyimpanan token | Menjalankan di ponsel Android lewat Expo Go dan APK, termasuk galat jaringan dan token tersimpan |
| ERD (`docs/erd.png`) | AI membuat gambar dari skema migration | Mencocokkan gambar dengan tabel dan kolom di database |
| README dan dokumentasi | AI membantu menyusun kerangka dan redaksi | Menjalankan langkah instalasi dari clone baru |

Saya tidak mengirim data pribadi, kredensial, atau data pemerintah yang asli ke layanan AI. Seluruh data adalah data uji fiktif dari seeder.

Saya menyatakan memahami seluruh kode yang saya serahkan dan
sanggup menjelaskan serta mengubahnya tanpa bantuan AI.

Tanggal: 10 Desember 2026  Tanda tangan / nama: MOH. SYAFIQ ADE LUWINDRA