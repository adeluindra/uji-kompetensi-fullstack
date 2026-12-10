<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\PerangkatDaerah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PerangkatDaerahController extends Controller
{
    public function index(): View
    {
        $daftar = PerangkatDaerah::withCount(['users', 'permintaan'])->orderBy('nama')->get();

        return view('master.perangkat.index', compact('daftar'));
    }

    public function create(): View
    {
        return view('master.perangkat.form', ['pd' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        PerangkatDaerah::create($this->validasi($request));

        return redirect()->route('master.perangkat.index')
            ->with('sukses', 'Perangkat daerah berhasil ditambahkan.');
    }

    public function edit(PerangkatDaerah $perangkatDaerah): View
    {
        return view('master.perangkat.form', ['pd' => $perangkatDaerah]);
    }

    public function update(Request $request, PerangkatDaerah $perangkatDaerah): RedirectResponse
    {
        $perangkatDaerah->update($this->validasi($request, $perangkatDaerah->id));

        return redirect()->route('master.perangkat.index')
            ->with('sukses', 'Perangkat daerah berhasil diperbarui.');
    }

    public function destroy(PerangkatDaerah $perangkatDaerah): RedirectResponse
    {
        // Foreign key bersifat RESTRICT, jadi cek dulu agar pesannya jelas, bukan galat 500.
        if ($perangkatDaerah->users()->exists() || $perangkatDaerah->permintaan()->exists()) {
            return back()->with('galat', 'Perangkat daerah tidak dapat dihapus karena masih memiliki pengguna atau permintaan.');
        }

        $perangkatDaerah->delete();

        return redirect()->route('master.perangkat.index')
            ->with('sukses', 'Perangkat daerah berhasil dihapus.');
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kode' => ['required', 'string', 'max:20', Rule::unique('perangkat_daerah', 'kode')->ignore($id)],
            'jenis' => ['required', Rule::in(['dinas', 'badan', 'kecamatan'])],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 150 karakter.',
            'kode.required' => 'Kode wajib diisi.',
            'kode.max' => 'Kode maksimal 20 karakter.',
            'kode.unique' => 'Kode sudah dipakai perangkat daerah lain.',
            'jenis.required' => 'Jenis wajib dipilih.',
            'jenis.in' => 'Jenis tidak valid.',
        ]);
    }
}