@extends('layouts.app')

@section('judul', 'Perangkat Daerah')

@section('isi')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Perangkat Daerah</h1>
    <a href="{{ route('master.perangkat.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama</th><th>Kode</th><th>Jenis</th>
                    <th class="text-end">Pengguna</th><th class="text-end">Permintaan</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($daftar as $pd)
                <tr>
                    <td>{{ $pd->nama }}</td>
                    <td>{{ $pd->kode }}</td>
                    <td>{{ ucfirst($pd->jenis) }}</td>
                    <td class="text-end">{{ $pd->users_count }}</td>
                    <td class="text-end">{{ $pd->permintaan_count }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('master.perangkat.edit', $pd) }}" class="btn btn-outline-warning btn-sm">Ubah</a>
                        <form method="POST" action="{{ route('master.perangkat.destroy', $pd) }}" class="d-inline"
                              onsubmit="return confirm('Hapus perangkat daerah ini?')">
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