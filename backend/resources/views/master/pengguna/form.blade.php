@extends('layouts.app')

@section('judul', $u ? 'Ubah Pengguna' : 'Tambah Pengguna')

@section('isi')
<h1 class="h4 mb-3">{{ $u ? 'Ubah Pengguna' : 'Tambah Pengguna' }}</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ $u ? route('master.pengguna.update', $u) : route('master.pengguna.store') }}">
            @csrf
            @if ($u) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" id="name" name="name" maxlength="100" required
                           value="{{ old('name', $u?->name) }}"
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" maxlength="50" required
                           value="{{ old('username', $u?->username) }}"
                           class="form-control @error('username') is-invalid @enderror">
                    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" maxlength="150" required
                           value="{{ old('email', $u?->email) }}"
                           class="form-control @error('email') is-invalid @enderror">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" minlength="8" autocomplete="new-password"
                           @if (!$u) required @endif
                           class="form-control @error('password') is-invalid @enderror">
                    <div class="form-text">{{ $u ? 'Kosongkan bila tidak ingin mengubah password.' : 'Minimal 8 karakter.' }}</div>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="peran" class="form-label">Peran</label>
                    <select id="peran" name="peran" required class="form-select @error('peran') is-invalid @enderror">
                        <option value="">-- Pilih --</option>
                        @foreach (['admin' => 'Admin', 'developer' => 'Developer', 'operator' => 'Operator'] as $nilai => $label)
                            <option value="{{ $nilai }}" @selected(old('peran', $u?->peran) === $nilai)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('peran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="perangkat_daerah_id" class="form-label">Perangkat daerah</label>
                    <select id="perangkat_daerah_id" name="perangkat_daerah_id"
                            class="form-select @error('perangkat_daerah_id') is-invalid @enderror">
                        <option value="">-- Tidak ada --</option>
                        @foreach ($daftarPd as $pd)
                            <option value="{{ $pd->id }}" @selected((string) old('perangkat_daerah_id', $u?->perangkat_daerah_id) === (string) $pd->id)>{{ $pd->nama }}</option>
                        @endforeach
                    </select>
                    <div class="form-text">Wajib untuk operator.</div>
                    @error('perangkat_daerah_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('master.pengguna.index') }}" class="btn btn-link">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection