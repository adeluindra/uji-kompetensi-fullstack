<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1) Perangkat daerah fiktif (minimal 5)
        $pd = [];
        foreach ([
            ['Diskominfo', 'DKI', 'dinas'],
            ['Dinas Contoh A', 'DCA', 'dinas'],
            ['Kecamatan Contoh B', 'KCB', 'kecamatan'],
            ['Badan Contoh C', 'BCC', 'badan'],
            ['Kecamatan Contoh D', 'KCD', 'kecamatan'],
        ] as [$nama, $kode, $jenis]) {
            $pd[$kode] = DB::table('perangkat_daerah')->insertGetId([
                'nama' => $nama,
                'kode' => $kode,
                'jenis' => $jenis,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 2) Akun uji wajib
        $buatUser = fn ($nama, $username, $password, $peran, $pdId) => DB::table('users')->insertGetId([
            'name' => $nama,
            'username' => $username,
            'email' => $username . '@contoh.test',
            'password' => Hash::make($password),
            'peran' => $peran,
            'perangkat_daerah_id' => $pdId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $admin = $buatUser('Admin Diskominfo', 'admin', 'Admin#2026', 'admin', $pd['DKI']);
        $dev1  = $buatUser('Developer 1', 'dev1', 'Dev#2026', 'developer', $pd['DKI']);
        $dev2  = $buatUser('Developer 2', 'dev2', 'Dev#2026', 'developer', $pd['DKI']);
        $opA   = $buatUser('Operator Dinas', 'operator.dinas', 'Operator#2026', 'operator', $pd['DCA']);
        $opB   = $buatUser('Operator Kecamatan', 'operator.kecamatan', 'Operator#2026', 'operator', $pd['KCB']);

        // 3) 15 permintaan, tersebar di semua status, lengkap dengan riwayat
        $jalur = [
            'diajukan'     => ['diajukan'],
            'diverifikasi' => ['diajukan', 'diverifikasi'],
            'ditolak'      => ['diajukan', 'ditolak'],
            'disetujui'    => ['diajukan', 'diverifikasi', 'disetujui'],
            'dikerjakan'   => ['diajukan', 'diverifikasi', 'disetujui', 'dikerjakan'],
            'selesai'      => ['diajukan', 'diverifikasi', 'disetujui', 'dikerjakan', 'selesai'],
        ];
        $daftarStatus = array_keys($jalur);
        $daftarJenis  = ['aplikasi_baru', 'pengembangan_fitur', 'perbaikan_bug'];
        $daftarPrioritas = ['rendah', 'sedang', 'tinggi'];
        $daftarJudul = [
            'Aplikasi antrean layanan',
            'Portal data statistik',
            'Perbaikan bug absensi',
            'Fitur laporan bulanan',
            'Aplikasi pengaduan warga',
        ];

        for ($i = 0; $i < 15; $i++) {
            $status  = $daftarStatus[$i % 6];
            $pemohon = $i % 2 === 0 ? $opA : $opB;
            $pdId    = $i % 2 === 0 ? $pd['DCA'] : $pd['KCB'];
            $dev     = $i % 2 === 0 ? $dev1 : $dev2;
            $dibuat  = Carbon::now()->subDays(20 - $i);

            $sudahDiverifikasi = !in_array($status, ['diajukan', 'ditolak'], true);
            $sudahDitugaskan   = in_array($status, ['disetujui', 'dikerjakan', 'selesai'], true);

            $permintaanId = DB::table('permintaan')->insertGetId([
                'nomor' => sprintf('REQ-2026-%04d', $i + 1),
                'judul' => $daftarJudul[$i % 5] . ' #' . ($i + 1),
                'jenis' => $daftarJenis[$i % 3],
                'deskripsi' => 'Data fiktif untuk keperluan uji, kebutuhan contoh nomor ' . ($i + 1) . '.',
                'target_tanggal' => Carbon::now()->addDays(30 + $i)->toDateString(),
                'prioritas' => $sudahDiverifikasi ? $daftarPrioritas[$i % 3] : null,
                'status' => $status,
                'perangkat_daerah_id' => $pdId,
                'pemohon_id' => $pemohon,
                'developer_id' => $sudahDitugaskan ? $dev : null,
                'created_at' => $dibuat,
                'updated_at' => $dibuat->copy()->addDays(count($jalur[$status])),
            ]);

            $sebelumnya = null;
            foreach ($jalur[$status] as $urutan => $ke) {
                $pelaku = match ($ke) {
                    'diajukan' => $pemohon,
                    'dikerjakan', 'selesai' => $dev,
                    default => $admin,
                };

                DB::table('riwayat_status')->insert([
                    'permintaan_id' => $permintaanId,
                    'status_dari' => $sebelumnya,
                    'status_ke' => $ke,
                    'user_id' => $pelaku,
                    'catatan' => match ($ke) {
                        'ditolak' => 'Kebutuhan belum jelas, silakan ajukan ulang dengan rincian.',
                        'dikerjakan' => 'Mulai pengerjaan.',
                        'selesai' => 'Pekerjaan diserahkan dan sudah diuji.',
                        default => null,
                    },
                    'waktu' => $dibuat->copy()->addDays($urutan),
                ]);

                $sebelumnya = $ke;
            }
        }
    }
}