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
        <p class="mb-2">
            @php
                $warna = ['diajukan' => 'secondary', 'diverifikasi' => 'info', 'ditolak' => 'danger',
                          'disetujui' => 'primary', 'dikerjakan' => 'warning', 'selesai' => 'success'];
            @endphp
            <span id="lencanaStatus" class="badge text-bg-{{ $warna[$permintaan->status] ?? 'secondary' }}">{{ ucfirst($permintaan->status) }}</span>
        </p>
        <dl class="row mb-0">
            <dt class="col-sm-3">Jenis</dt>
            <dd class="col-sm-9">{{ ucfirst(str_replace('_', ' ', $permintaan->jenis)) }}</dd>
            <dt class="col-sm-3">Perangkat daerah</dt>
            <dd class="col-sm-9">{{ $permintaan->perangkatDaerah->nama }}</dd>
            <dt class="col-sm-3">Pemohon</dt>
            <dd class="col-sm-9">{{ $permintaan->pemohon->name }}</dd>
            <dt class="col-sm-3">Prioritas</dt>
            <dd class="col-sm-9" id="nilaiPrioritas">{{ $permintaan->prioritas ? ucfirst($permintaan->prioritas) : '-' }}</dd>
            <dt class="col-sm-3">Developer</dt>
            <dd class="col-sm-9" id="nilaiDeveloper">{{ $permintaan->developer?->name ?? '-' }}</dd>
            <dt class="col-sm-3">Target tanggal</dt>
            <dd class="col-sm-9">{{ $permintaan->target_tanggal?->format('d/m/Y') ?? '-' }}</dd>
            <dt class="col-sm-3">Deskripsi</dt>
            <dd class="col-sm-9">{!! nl2br(e($permintaan->deskripsi)) !!}</dd>
        </dl>
    </div>
</div>

{{-- Panel ubah status: dikirim lewat fetch, tanpa memuat ulang halaman --}}
<div class="card shadow-sm mb-3">
    <div class="card-header">Ubah status</div>
    <div class="card-body">
        <div id="pesanStatus" class="alert d-none" role="alert"></div>

        <p id="tanpaAksi" class="text-muted mb-0 {{ count($aksi) ? 'd-none' : '' }}">
            Tidak ada aksi status yang tersedia untuk Anda pada permintaan ini.
        </p>

        <form id="formStatus" class="{{ count($aksi) ? '' : 'd-none' }}" novalidate>
            <div id="panelAksi">
                <div class="mb-3">
                    <label for="statusKe" class="form-label">Ubah ke</label>
                    <select id="statusKe" class="form-select"></select>
                </div>

                <div id="bagianPenugasan" class="row g-3 mb-3 d-none">
                    <div class="col-12 col-md-6">
                        <label for="prioritas" class="form-label">Prioritas</label>
                        <select id="prioritas" class="form-select">
                            <option value="">-- Pilih --</option>
                            @foreach (['rendah', 'sedang', 'tinggi'] as $pr)
                                <option value="{{ $pr }}" @selected($permintaan->prioritas === $pr)>{{ ucfirst($pr) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="developerId" class="form-label">Developer</label>
                        <select id="developerId" class="form-select">
                            <option value="">-- Pilih --</option>
                            @foreach ($daftarDeveloper as $d)
                                <option value="{{ $d->id }}" @selected($permintaan->developer_id === $d->id)>{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="catatan" id="labelCatatan" class="form-label">Catatan (opsional)</label>
                    <textarea id="catatan" rows="3" maxlength="2000" class="form-control"></textarea>
                </div>

                <button type="submit" id="tombolStatus" class="btn btn-primary">Simpan perubahan</button>
            </div>
        </form>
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
            <tbody id="badanRiwayat">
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

@push('skrip')
<script>
(function () {
    const url = @json(route('permintaan.status', $permintaan));
    const label = @json(\App\Services\PermintaanStatusService::LABEL);
    const warna = { diajukan: 'secondary', diverifikasi: 'info', ditolak: 'danger',
                    disetujui: 'primary', dikerjakan: 'warning', selesai: 'success' };
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    let aksi = @json($aksi);

    const $ = (id) => document.getElementById(id);
    const form = $('formStatus'), pilih = $('statusKe'), pesan = $('pesanStatus'), tombol = $('tombolStatus');
    const huruf = (s) => s.charAt(0).toUpperCase() + s.slice(1);

    function tampilPesan(teks, jenis) {
        pesan.className = 'alert alert-' + jenis;
        pesan.textContent = teks;            // textContent, bukan innerHTML: aman dari XSS
    }

    function aturBagian() {
        const ke = pilih.value;
        $('bagianPenugasan').classList.toggle('d-none', ke !== 'disetujui');
        $('labelCatatan').textContent = (ke === 'ditolak' || ke === 'selesai')
            ? 'Catatan (wajib)' : 'Catatan (opsional)';
    }

    function isiPilihan() {
        pilih.innerHTML = '';
        aksi.forEach((ke) => {
            const o = document.createElement('option');
            o.value = ke;
            o.textContent = label[ke];
            pilih.appendChild(o);
        });
        form.classList.toggle('d-none', aksi.length === 0);
        $('tanpaAksi').classList.toggle('d-none', aksi.length !== 0);
        aturBagian();
    }

    function perbarui(d) {
        const b = $('lencanaStatus');
        b.className = 'badge text-bg-' + (warna[d.status] || 'secondary');
        b.textContent = huruf(d.status);
        $('nilaiPrioritas').textContent = d.prioritas ? huruf(d.prioritas) : '-';
        $('nilaiDeveloper').textContent = d.developer || '-';

        const badan = $('badanRiwayat');
        badan.innerHTML = '';
        d.riwayat.forEach((r) => {
            const tr = document.createElement('tr');
            [r.waktu, (r.dari ? huruf(r.dari) + ' → ' : '') + huruf(r.ke), r.oleh, r.catatan || '-']
                .forEach((teks) => {
                    const td = document.createElement('td');
                    td.textContent = teks;
                    tr.appendChild(td);
                });
            badan.appendChild(tr);
        });

        aksi = d.aksi;
        isiPilihan();
    }

    pilih.addEventListener('change', aturBagian);

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        tombol.disabled = true;
        pesan.className = 'alert d-none';

        const body = { status: pilih.value, catatan: $('catatan').value };
        if (pilih.value === 'disetujui') {
            body.prioritas = $('prioritas').value || null;
            body.developer_id = $('developerId').value || null;
        }

        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(body),
            });
            const json = await res.json().catch(() => ({}));

            if (res.ok) {
                perbarui(json.data);
                $('catatan').value = '';
                tampilPesan(json.message, 'success');
            } else if (res.status === 422) {
                tampilPesan(Object.values(json.errors || {}).flat().join(' '), 'danger');
            } else {
                tampilPesan(json.message || 'Terjadi kesalahan pada server.', 'danger');
            }
        } catch (err) {
            tampilPesan('Gagal menghubungi server. Periksa koneksi Anda.', 'danger');
        } finally {
            tombol.disabled = false;
        }
    });

    isiPilihan();
})();
</script>
@endpush    