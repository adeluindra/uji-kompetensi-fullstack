@extends('layouts.app')

@section('judul', $pd ? 'Ubah Perangkat Daerah' : 'Tambah Perangkat Daerah')

@section('isi')
<h1 class="h4 mb-3">{{ $pd ? 'Ubah Perangkat Daerah' : 'Tambah Perangkat Daerah' }}</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ $pd ? route('master.perangkat.update', $pd) : route('master.perangkat.store') }}">
            @csrf
            @if ($pd) @method('PUT') @endif

            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" id="nama" name="nama" maxlength="150" required
                       value="{{ old('nama', $pd?->nama) }}"
                       class="form-control @error('nama') is-invalid @enderror">
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="kode" class="form-label">Kode</label>
                <input type="text" id="kode" name="kode" maxlength="20" required
                       value="{{ old('kode', $pd?->kode) }}"
                       class="form-control @error('kode') is-invalid @enderror">
                @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="jenis" class="form-label">Jenis</label>
                <select id="jenis" name="jenis" required class="form-select @error('jenis') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach (['dinas' => 'Dinas', 'badan' => 'Badan', 'kecamatan' => 'Kecamatan'] as $nilai => $label)
                        <option value="{{ $nilai }}" @selected(old('jenis', $pd?->jenis) === $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('master.perangkat.index') }}" class="btn btn-link">Batal</a>
        </form>
    </div>
</div>
@endsection