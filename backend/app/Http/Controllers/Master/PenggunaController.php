<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\PerangkatDaerah;
use App\Models\Permintaan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(): View
    {
        $daftar = User::with('perangkatDaerah')->orderBy('peran')->orderBy('name')->get();

        return view('master.pengguna.index', compact('daftar'));
    }

    public function create(): View
    {
        return view('master.pengguna.form', [
            'u' => null,
            'daftarPd' => PerangkatDaerah::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('master.pengguna.index')
            ->with('sukses', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $pengguna): View
    {
        return view('master.pengguna.form', [
            'u' => $pengguna,
            'daftarPd' => PerangkatDaerah::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, User $pengguna): RedirectResponse
    {
        $data = $this->validasi($request, $pengguna);

        if ($pengguna->id === $request->user()->id && $data['peran'] !== 'admin') {
            return back()->withInput()->with('galat', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        // Kalau peran atau password berubah, token API lama dicabut.
        $aksesBerubah = $data['peran'] !== $pengguna->peran || !empty($data['password']);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $pengguna->update($data);

        if ($aksesBerubah) {
            $pengguna->tokens()->delete();
        }

        return redirect()->route('master.pengguna.index')
            ->with('sukses', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $pengguna): RedirectResponse
    {
        if ($pengguna->id === $request->user()->id) {
            return back()->with('galat', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Riwayat status tidak boleh hilang, jadi pengguna yang sudah tercatat tidak dihapus.
        $terpakai = Permintaan::where('pemohon_id', $pengguna->id)
                ->orWhere('developer_id', $pengguna->id)->exists()
            || RiwayatStatus::where('user_id', $pengguna->id)->exists();

        if ($terpakai) {
            return back()->with('galat', 'Pengguna tidak dapat dihapus karena sudah tercatat pada permintaan atau riwayat status.');
        }

        $pengguna->tokens()->delete();
        $pengguna->delete();

        return redirect()->route('master.pengguna.index')
            ->with('sukses', 'Pengguna berhasil dihapus.');
    }

    private function validasi(Request $request, ?User $pengguna = null): array
    {
        $id = $pengguna?->id;

        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/',
                Rule::unique('users', 'username')->ignore($id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($id)],
            'password' => [$pengguna ? 'nullable' : 'required', 'string', 'min:8', 'max:100'],
            'peran' => ['required', Rule::in(['admin', 'developer', 'operator'])],
            'perangkat_daerah_id' => [
                Rule::requiredIf($request->input('peran') === 'operator'),
                'nullable',
                'exists:perangkat_daerah,id',
            ],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.regex' => 'Username hanya boleh huruf, angka, titik, garis bawah, dan strip.',
            'username.unique' => 'Username sudah dipakai.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'peran.required' => 'Peran wajib dipilih.',
            'peran.in' => 'Peran tidak valid.',
            'perangkat_daerah_id.required' => 'Perangkat daerah wajib dipilih untuk operator.',
            'perangkat_daerah_id.exists' => 'Perangkat daerah tidak valid.',
        ]);
    }
}