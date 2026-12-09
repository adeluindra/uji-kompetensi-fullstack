<?php

namespace App\Http\Controllers;

use App\Models\Permintaan;
use App\Services\PermintaanStatusService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StatusController extends Controller
{
    public function ubah(Request $request, Permintaan $permintaan, PermintaanStatusService $service): JsonResponse
    {
        // Cegah manipulasi ID: user harus berhak MELIHAT permintaan ini dulu.
        abort_unless(
            Gate::allows('view', $permintaan),
            403,
            'Anda tidak berhak mengakses permintaan ini.'
        );

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(PermintaanStatusService::LABEL))],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'prioritas' => ['nullable', Rule::in(['rendah', 'sedang', 'tinggi'])],
            'developer_id' => ['nullable', 'integer'],
        ], [
            'status.required' => 'Status tujuan wajib dipilih.',
            'status.in' => 'Status tujuan tidak valid.',
            'catatan.max' => 'Catatan maksimal 2000 karakter.',
            'prioritas.in' => 'Prioritas tidak valid.',
            'developer_id.integer' => 'Developer tidak valid.',
        ]);

        $p = $service->ubah(
            $permintaan,
            $request->user(),
            $data['status'],
            $data['catatan'] ?? null,
            $data['prioritas'] ?? null,
            isset($data['developer_id']) ? (int) $data['developer_id'] : null,
        );

        $p->load(['developer', 'riwayat.user']);

        return response()->json([
            'success' => true,
            'message' => "Status berhasil diubah menjadi '{$p->status}'.",
            'data' => [
                'status' => $p->status,
                'prioritas' => $p->prioritas,
                'developer' => $p->developer?->name,
                'riwayat' => $p->riwayat->map(fn ($r) => [
                    'waktu' => $r->waktu->format('d/m/Y H:i'),
                    'dari' => $r->status_dari,
                    'ke' => $r->status_ke,
                    'oleh' => $r->user->name,
                    'catatan' => $r->catatan,
                ])->values(),
                'aksi' => $service->aksiTersedia($p, $request->user()),
            ],
        ]);
    }
}