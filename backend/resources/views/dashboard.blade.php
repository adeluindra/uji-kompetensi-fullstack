@extends('layouts.app')

@section('judul', 'Dashboard')

@section('isi')
@php
    $warna = [
        'diajukan' => 'secondary', 'diverifikasi' => 'info', 'ditolak' => 'danger',
        'disetujui' => 'primary', 'dikerjakan' => 'warning', 'selesai' => 'success',
    ];
    $peran = auth()->user()->peran;
    $judulRingkasan = match ($peran) {
        'admin' => 'Seluruh permintaan',
        'developer' => 'Tugas Anda',
        default => 'Permintaan perangkat daerah Anda',
    };
@endphp

<h1 class="h4">Selamat datang, {{ auth()->user()->name }}</h1>
<p class="text-muted">
    Peran: {{ ucfirst($peran) }}
    @if (auth()->user()->perangkatDaerah)
        | {{ auth()->user()->perangkatDaerah->nama }}
    @endif
</p>

<h2 class="h5 mt-4">{{ $judulRingkasan }}</h2>
<div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
    <div class="col">
        <div class="card shadow-sm h-100 border-start border-4 border-dark">
            <div class="card-body">
                <div class="text-muted small">Total</div>
                <div class="display-6">{{ $ringkasStatus->sum() }}</div>
            </div>
        </div>
    </div>
    @foreach ($ringkasStatus as $status => $jumlah)
        <div class="col">
            <div class="card shadow-sm h-100 border-start border-4 border-{{ $warna[$status] }}">
                <div class="card-body">
                    <div class="text-muted small">{{ ucfirst($status) }}</div>
                    <div class="display-6">{{ $jumlah }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

@if ($peran === 'admin')
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header">Permintaan per perangkat daerah</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Perangkat daerah</th><th class="text-end">Jumlah</th></tr></thead>
                    <tbody>
                    @foreach ($perPerangkat as $pd)
                        <tr>
                            <td>{{ $pd->nama }}</td>
                            <td class="text-end">{{ $pd->permintaan_count }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header">Permintaan per prioritas</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Prioritas</th><th class="text-end">Jumlah</th></tr></thead>
                    <tbody>
                    @foreach ($perPrioritas as $prioritas => $jumlah)
                        <tr>
                            <td>{{ ucfirst($prioritas) }}</td>
                            <td class="text-end">{{ $jumlah }}</td>
                        </tr>
                    @endforeach
                        <tr class="text-muted">
                            <td>Belum ditetapkan</td>
                            <td class="text-end">{{ $belumPrioritas }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif

<a href="{{ route('permintaan.index') }}" class="btn btn-primary">Lihat Daftar Permintaan</a>
@endsection