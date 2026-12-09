@php
    $warna = [
        'diajukan' => 'secondary', 'diverifikasi' => 'info', 'ditolak' => 'danger',
        'disetujui' => 'primary', 'dikerjakan' => 'warning', 'selesai' => 'success',
    ];
@endphp
<span class="badge text-bg-{{ $warna[$status] ?? 'secondary' }}">{{ ucfirst($status) }}</span>