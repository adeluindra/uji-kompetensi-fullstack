<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanPermintaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Otorisasi dilakukan oleh middleware peran di route dan oleh policy.
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'jenis' => ['required', Rule::in(['aplikasi_baru', 'pengembangan_fitur', 'perbaikan_bug'])],
            'deskripsi' => ['required', 'string', 'min:10', 'max:5000'],
            'target_tanggal' => ['nullable', 'date'],
            'lampiran' => ['nullable', 'array', 'max:5'],
            'lampiran.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul wajib diisi.',
            'judul.max' => 'Judul maksimal 150 karakter.',
            'jenis.required' => 'Jenis permintaan wajib dipilih.',
            'jenis.in' => 'Jenis permintaan tidak valid.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'deskripsi.min' => 'Deskripsi minimal 10 karakter.',
            'deskripsi.max' => 'Deskripsi maksimal 5000 karakter.',
            'target_tanggal.date' => 'Target tanggal tidak valid.',
            'lampiran.max' => 'Lampiran maksimal 5 berkas.',
            'lampiran.*.file' => 'Lampiran harus berupa berkas.',
            'lampiran.*.uploaded' => 'Lampiran gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
            'lampiran.*.mimes' => 'Lampiran hanya boleh berformat PDF, JPG, atau PNG.',
            'lampiran.*.max' => 'Ukuran tiap lampiran maksimal 2 MB.',
        ];
    }
}