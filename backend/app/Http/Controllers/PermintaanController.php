<?php

namespace App\Http\Controllers;

use App\Http\Requests\SimpanPermintaanRequest;
use App\Models\Permintaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Models\User;
use App\Services\PermintaanStatusService;

class PermintaanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Permintaan::with(['perangkatDaerah', 'developer'])
            ->dapatDilihat($user)
            ->latest();

        // Pembatasan data di level query, bukan di tampilan.
        if ($user->peran === 'operator') {
            $query->where('perangkat_daerah_id', $user->perangkat_daerah_id);
        } elseif ($user->peran === 'developer') {
            $query->where('developer_id', $user->id);
        }

        return view('permintaan.index', ['daftar' => $query->get()]);
    }

    public function create(): View
    {
        return view('permintaan.create');
    }

    public function store(SimpanPermintaanRequest $request): RedirectResponse
    {
        $user = $request->user();
        abort_if(!$user->perangkat_daerah_id, 403, 'Akun Anda belum terhubung ke perangkat daerah.');

        $data = $request->safe()->only(['judul', 'jenis', 'deskripsi', 'target_tanggal']);

        $permintaan = DB::transaction(function () use ($request, $user, $data) {
            $p = Permintaan::create($data + [
                'nomor' => 'TMP-' . Str::random(20),
                'status' => 'diajukan',
                'perangkat_daerah_id' => $user->perangkat_daerah_id,
                'pemohon_id' => $user->id,
            ]);

            $p->update(['nomor' => sprintf('REQ-%s-%04d', now()->format('Y'), $p->id)]);

            $p->riwayat()->create([
                'status_dari' => null,
                'status_ke' => 'diajukan',
                'user_id' => $user->id,
                'catatan' => null,
                'waktu' => now(),
            ]);

            $this->simpanLampiran($p, $request->file('lampiran', []));

            return $p;
        });

        return redirect()->route('permintaan.show', $permintaan)
            ->with('sukses', 'Permintaan berhasil diajukan dengan nomor ' . $permintaan->nomor . '.');
    }

    public function show(Request $request, Permintaan $permintaan, PermintaanStatusService $service): View
    {
        Gate::authorize('view', $permintaan);

        $permintaan->load(['perangkatDaerah', 'pemohon', 'developer', 'lampiran', 'riwayat.user']);

        $aksi = $service->aksiTersedia($permintaan, $request->user());

        $daftarDeveloper = $request->user()->peran === 'admin'
            ? User::where('peran', 'developer')->orderBy('name')->get(['id', 'name'])
            : collect();

        return view('permintaan.show', compact('permintaan', 'aksi', 'daftarDeveloper'));
    }

    public function edit(Permintaan $permintaan): View
    {
        Gate::authorize('update', $permintaan);

        return view('permintaan.edit', compact('permintaan'));
    }

    public function update(SimpanPermintaanRequest $request, Permintaan $permintaan): RedirectResponse
    {
        Gate::authorize('update', $permintaan);

        DB::transaction(function () use ($request, $permintaan) {
            $permintaan->update($request->safe()->only(['judul', 'jenis', 'deskripsi', 'target_tanggal']));
            $this->simpanLampiran($permintaan, $request->file('lampiran', []));
        });

        return redirect()->route('permintaan.show', $permintaan)
            ->with('sukses', 'Permintaan berhasil diperbarui.');
    }

    public function destroy(Permintaan $permintaan): RedirectResponse
    {
        Gate::authorize('delete', $permintaan);

        Storage::deleteDirectory('lampiran/' . $permintaan->id);
        $permintaan->delete();

        return redirect()->route('permintaan.index')
            ->with('sukses', 'Permintaan berhasil dihapus.');
    }

    private function simpanLampiran(Permintaan $permintaan, array $berkas): void
    {
        foreach ($berkas as $file) {
            $nama = $file->getClientOriginalName();
            $ukuran = $file->getSize();
            $tipe = $file->getMimeType();

            $path = $file->store('lampiran/' . $permintaan->id); // disk privat, bukan public/

            $permintaan->lampiran()->create([
                'nama_file' => $nama,
                'path' => $path,
                'ukuran' => $ukuran,
                'tipe' => $tipe,
            ]);
        }
    }
}