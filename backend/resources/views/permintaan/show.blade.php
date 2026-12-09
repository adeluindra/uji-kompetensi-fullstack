@extends('layouts.app')

@section('judul', 'Detail Permintaan')

@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h4 mb-0">{{ $permintaan->nomor }}</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('permintaan.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        @can('update', $permintaan)
            <a href="{{ route('permintaan.edit', $permintaan) }}" class="btn btn-warning btn-sm">Ubah</a>
        @endcan
        @can('delete', $permintaan)
            <form method="POST" action="{{ route('permintaan.destroy', $permintaan) }}"
                  onsubmit="return confirm('Hapus permintaan ini? Tindakan tidak dapat dibatalkan.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </form>
        @endcan
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <h2 class="h5">{{ $permintaan->judul }}</h2>
        <p class="mb-2">@include('permintaan._status', ['status' => $permintaan->status])</p>
        <dl class="row mb-0">
            <dt class="col-sm-3">Jenis</dt>
            <dd class="col-sm-9">{{ ucfirst(str_replace('_', ' ', $permintaan->jenis)) }}</dd>
            <dt class="col-sm-3">Perangkat daerah</dt>
            <dd class="col-sm-9">{{ $permintaan->perangkatDaerah->nama }}</dd>
            <dt class="col-sm-3">Pemohon</dt>
            <dd class="col-sm-9">{{ $permintaan->pemohon->name }}</dd>
            <dt class="col-sm-3">Prioritas</dt>
            <dd class="col-sm-9">{{ $permintaan->prioritas ? ucfirst($permintaan->prioritas) : '-' }}</dd>
            <dt class="col-sm-3">Developer</dt>
            <dd class="col-sm-9">{{ $permintaan->developer?->name ?? '-' }}</dd>
            <dt class="col-sm-3">Target tanggal</dt>
            <dd class="col-sm-9">{{ $permintaan->target_tanggal?->format('d/m/Y') ?? '-' }}</dd>
            <dt class="col-sm-3">Deskripsi</dt>
            <dd class="col-sm-9">{!! nl2br(e($permintaan->deskripsi)) !!}</dd>
        </dl>
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-header">Lampiran</div>
    <ul class="list-group list-group-flush">
        @forelse ($permintaan->lampiran as $l)
            <li class="list-group-item">
                <a href="{{ route('lampiran.unduh', $l) }}">{{ $l->nama_file }}</a>
                <span class="text-muted small">({{ number_format($l->ukuran / 1024, 1) }} KB)</span>
            </li>
        @empty
            <li class="list-group-item text-muted">Tidak ada lampiran.</li>
        @endforelse
    </ul>
</div>

<div class="card shadow-sm">
    <div class="card-header">Riwayat status</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>Waktu</th><th>Perubahan</th><th>Oleh</th><th>Catatan</th></tr>
            </thead>
            <tbody>
            @foreach ($permintaan->riwayat as $r)
                <tr>
                    <td>{{ $r->waktu->format('d/m/Y H:i') }}</td>
                    <td>{{ $r->status_dari ? ucfirst($r->status_dari) . ' → ' : '' }}{{ ucfirst($r->status_ke) }}</td>
                    <td>{{ $r->user->name }}</td>
                    <td>{{ $r->catatan ?? '-' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection