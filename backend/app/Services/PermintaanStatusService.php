<?php

namespace App\Services;

use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Satu-satunya tempat status permintaan boleh diubah.
 * Dipanggil dari web (fetch) dan nanti juga dari API, jadi aturannya tidak terduplikasi.
 */
class PermintaanStatusService
{
    /** status_asal => [status_tujuan => peran yang berhak] */
    public const TRANSISI = [
        'diajukan'     => ['diverifikasi' => 'admin', 'ditolak' => 'admin'],
        'diverifikasi' => ['disetujui' => 'admin'],
        'disetujui'    => ['dikerjakan' => 'developer'],
        'dikerjakan'   => ['selesai' => 'developer'],
    ];

    public const LABEL = [
        'diverifikasi' => 'Verifikasi',
        'ditolak'      => 'Tolak',
        'disetujui'    => 'Setujui',
        'dikerjakan'   => 'Mulai dikerjakan',
        'selesai'      => 'Tandai selesai',
    ];

    /** Daftar status tujuan yang BOLEH dipilih user ini pada permintaan ini (untuk tampilan). */
    public function aksiTersedia(Permintaan $permintaan, User $user): array
    {
        $hasil = [];

        foreach (self::TRANSISI[$permintaan->status] ?? [] as $ke => $peran) {
            if ($user->peran !== $peran) {
                continue;
            }
            if ($peran === 'developer' && $permintaan->developer_id !== $user->id) {
                continue;
            }
            $hasil[] = $ke;
        }

        return $hasil;
    }

    public function ubah(
        Permintaan $permintaan,
        User $pelaku,
        string $ke,
        ?string $catatan = null,
        ?string $prioritas = null,
        ?int $developerId = null,
    ): Permintaan {
        return DB::transaction(function () use ($permintaan, $pelaku, $ke, $catatan, $prioritas, $developerId) {
            // Kunci baris: dua request bersamaan tidak bisa sama-sama lolos dari status lama.
            $p = Permintaan::whereKey($permintaan->id)->lockForUpdate()->firstOrFail();
            $dari = $p->status;

            // 1) Transisi harus ada di tabel -> 422
            $peranBerhak = self::TRANSISI[$dari][$ke] ?? null;
            if ($peranBerhak === null) {
                throw ValidationException::withMessages([
                    'status' => ["Perpindahan status dari '{$dari}' ke '{$ke}' tidak diizinkan."],
                ]);
            }

            // 2) Peran pelaku harus sesuai -> 403
            if ($pelaku->peran !== $peranBerhak) {
                abort(403, "Hanya {$peranBerhak} yang boleh mengubah status ke '{$ke}'.");
            }

            // 3) Developer harus yang ditugaskan -> 403
            if ($peranBerhak === 'developer' && $p->developer_id !== $pelaku->id) {
                abort(403, 'Anda bukan developer yang ditugaskan pada permintaan ini.');
            }

            // 4) Syarat khusus tiap transisi -> 422
            $catatan = $catatan !== null ? trim($catatan) : null;

            if ($ke === 'ditolak' && !$catatan) {
                throw ValidationException::withMessages(['catatan' => ['Alasan penolakan wajib diisi.']]);
            }

            if ($ke === 'selesai' && !$catatan) {
                throw ValidationException::withMessages(['catatan' => ['Catatan penyelesaian wajib diisi.']]);
            }

            if ($ke === 'disetujui') {
                $prioritas ??= $p->prioritas;
                $developerId ??= $p->developer_id;

                $galat = [];
                if (!in_array($prioritas, ['rendah', 'sedang', 'tinggi'], true)) {
                    $galat['prioritas'] = ['Prioritas wajib ditetapkan (rendah, sedang, atau tinggi).'];
                }
                if (!$developerId || !User::where('id', $developerId)->where('peran', 'developer')->exists()) {
                    $galat['developer_id'] = ['Developer wajib ditugaskan dan harus berperan developer.'];
                }
                if ($galat) {
                    throw ValidationException::withMessages($galat);
                }

                $p->prioritas = $prioritas;
                $p->developer_id = $developerId;
            }

            $p->status = $ke;
            $p->save();

            $p->riwayat()->create([
                'status_dari' => $dari,
                'status_ke'   => $ke,
                'user_id'     => $pelaku->id,
                'catatan'     => $catatan,
                'waktu'       => now(),
            ]);

            return $p;
        });
    }
}