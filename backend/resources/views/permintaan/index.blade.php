@extends('layouts.app')

@section('judul', 'Daftar Permintaan')

@push('gaya')
<link href="{{ asset('vendor/datatables/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
@endpush

@section('isi')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Daftar Permintaan</h1>
    @if (auth()->user()->peran === 'operator')
        <a href="{{ route('permintaan.create') }}" class="btn btn-primary btn-sm">+ Ajukan Permintaan</a>
    @endif
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <div class="row g-2 mb-3">
            <div class="col-12 col-md-4">
                <label for="filterStatus" class="form-label mb-1">Filter status</label>
                <select id="filterStatus" class="form-select form-select-sm">
                    <option value="">Semua status</option>
                    @foreach (['diajukan', 'diverifikasi', 'ditolak', 'disetujui', 'dikerjakan', 'selesai'] as $st)
                        <option value="{{ ucfirst($st) }}">{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <table id="tabelPermintaan" class="table table-striped table-hover align-middle w-100">
            <thead>
                <tr>
                    <th>Nomor</th>
                    <th>Judul</th>
                    <th>Jenis</th>
                    <th>Perangkat Daerah</th>
                    <th>Status</th>
                    <th>Prioritas</th>
                    <th>Diajukan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($daftar as $p)
                <tr>
                    <td>{{ $p->nomor }}</td>
                    <td>{{ $p->judul }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $p->jenis)) }}</td>
                    <td>{{ $p->perangkatDaerah->nama }}</td>
                    <td>@include('permintaan._status', ['status' => $p->status])</td>
                    <td>{{ $p->prioritas ? ucfirst($p->prioritas) : '-' }}</td>
                    <td data-order="{{ $p->created_at->timestamp }}">{{ $p->created_at->format('d/m/Y') }}</td>
                    <td><a href="{{ route('permintaan.show', $p) }}" class="btn btn-outline-primary btn-sm">Detail</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('skrip')
<script src="{{ asset('vendor/datatables/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
<script>
$(function () {
    const tabel = $('#tabelPermintaan').DataTable({
        order: [[6, 'desc']],
        columnDefs: [{ orderable: false, targets: -1 }],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            emptyTable: 'Belum ada permintaan',
            zeroRecords: 'Data tidak ditemukan',
            paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
        }
    });

    $('#filterStatus').on('change', function () {
        tabel.column(4).search(this.value).draw();
    });
});
</script>
@endpush