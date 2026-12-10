<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Permintaan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PermintaanApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'status' => ['nullable', Rule::in(['diajukan', 'diverifikasi', 'ditolak', 'disetujui', 'dikerjakan', 'selesai'])],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ], [
            'status.in' => 'Status tidak valid.',
            'page.integer' => 'Parameter page harus berupa angka.',
            'page.min' => 'Parameter page minimal 1.',
            'per_page.integer' => 'Parameter per_page harus berupa angka.',
            'per_page.min' => 'Parameter per_page minimal 1.',
            'per_page.max' => 'Parameter per_page maksimal 50.',
        ]);

        $query = Permintaan::with('perangkatDaerah')
            ->dapatDilihat($request->user())
            ->latest('id');

        if (!empty($data['status'])) {
            $query->where('status', $data['status']);
        }

        $halaman = $query->paginate($data['per_page'] ?? 10);

        return response()->json([
            'success' => true,
            'message' => 'Data permintaan berhasil diambil',
            'data' => $halaman->getCollection()->map(fn ($p) => $this->ringkas($p))->values(),
            'meta' => [
                'page' => $halaman->currentPage(),
                'per_page' => $halaman->perPage(),
                'total' => $halaman->total(),
                'last_page' => $halaman->lastPage(),
            ],
        ]);
    }

    public function show(Request $request, Permintaan $permintaan): JsonResponse
    {
        abort_unless(
            $request->user()->can('view', $permintaan),
            403,
            'Anda tidak berhak mengakses permintaan ini.'
        );

        $permintaan->load(['perangkatDaerah', 'pemohon', 'developer', 'lampiran', 'riwayat.user']);

        return response()->json([
            'success' => true,
            'message' => 'Detail permintaan.',
            'data' => $this->ringkas($permintaan) + [
                'deskripsi' => $permintaan->deskripsi,
                'pemohon' => $permintaan->pemohon->name,
                'developer' => $permintaan->developer?->name,
                'lampiran' => $permintaan->lampiran->map(fn ($l) => [
                    'id' => $l->id,
                    'nama_file' => $l->nama_file,
                    'ukuran' => $l->ukuran,
                    'tipe' => $l->tipe,
                ])->values(),
                'riwayat' => $permintaan->riwayat->map(fn ($r) => [
                    'waktu' => $r->waktu->toIso8601String(),
                    'dari' => $r->status_dari,
                    'ke' => $r->status_ke,
                    'oleh' => $r->user->name,
                    'catatan' => $r->catatan,
                ])->values(),
            ],
        ]);
    }

    private function ringkas(Permintaan $p): array
    {
        return [
            'id' => $p->id,
            'nomor' => $p->nomor,
            'judul' => $p->judul,
            'jenis' => $p->jenis,
            'status' => $p->status,
            'prioritas' => $p->prioritas,
            'perangkat_daerah' => $p->perangkatDaerah?->nama,
            'dibuat_pada' => $p->created_at->toIso8601String(),
            'target_tanggal' => $p->target_tanggal?->format('Y-m-d'),
            'updated_at' => $p->updated_at->toIso8601String(),
        ];
    }
}