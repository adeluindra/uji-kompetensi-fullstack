@extends('layouts.app')

@section('judul', 'Pengguna')

@section('isi')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Pengguna</h1>
    <a href="{{ route('master.pengguna.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
                <tr><th>Nama</th><th>Username</th><th>Email</th><th>Peran</th><th>Perangkat daerah</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @foreach ($daftar as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->username }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ ucfirst($u->peran) }}</td>
                    <td>{{ $u->perangkatDaerah?->nama ?? '-' }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('master.pengguna.edit', $u) }}" class="btn btn-outline-warning btn-sm">Ubah</a>
                        <form method="POST" action="{{ route('master.pengguna.destroy', $u) }}" class="d-inline"
                              onsubmit="return confirm('Hapus pengguna ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection