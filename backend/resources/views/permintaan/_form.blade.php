@php
    $p = $permintaan ?? null;
    $opsiJenis = [
        'aplikasi_baru' => 'Aplikasi baru',
        'pengembangan_fitur' => 'Pengembangan fitur',
        'perbaikan_bug' => 'Perbaikan bug',
    ];
@endphp

<div class="mb-3">
    <label for="judul" class="form-label">Judul</label>
    <input type="text" id="judul" name="judul" maxlength="150 required"
           value="{{ old('judul', $p?->judul) }}"
           class="form-control @error('judul') is-invalid @enderror">
    @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="jenis" class="form-label">Jenis permintaan</label>
    <select id="jenis" name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
        <option value="">-- Pilih --</option>
        @foreach ($opsiJenis as $nilai => $label)
            <option value="{{ $nilai }}" @selected(old('jenis', $p?->jenis) === $nilai)>{{ $label }}</option>
        @endforeach
    </select>
    @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="5" required minlength="10" maxlength="5000"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $p?->deskripsi) }}</textarea>
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="target_tanggal" class="form-label">Target tanggal (opsional)</label>
    <input type="date" id="target_tanggal" name="target_tanggal"
           value="{{ old('target_tanggal', $p?->target_tanggal?->format('Y-m-d')) }}"
           class="form-control @error('target_tanggal') is-invalid @enderror">
    @error('target_tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label for="lampiran" class="form-label">Lampiran (PDF/JPG/PNG, maks. 2 MB per berkas, maks. 5 berkas)</label>
    <input type="file" id="lampiran" name="lampiran[]" multiple
           accept=".pdf,.jpg,.jpeg,.png" class="form-control">
    @foreach ($errors->get('lampiran') as $pesan)
        <div class="text-danger small mt-1">{{ $pesan }}</div>
    @endforeach
    @foreach ($errors->get('lampiran.*') as $daftarPesan)
        @foreach ($daftarPesan as $pesan)
            <div class="text-danger small mt-1">{{ $pesan }}</div>
        @endforeach
    @endforeach
</div>

@push('skrip')
<script>
document.getElementById('lampiran').addEventListener('change', function () {
    const bolehTipe = ['application/pdf', 'image/jpeg', 'image/png'];
    const pesan = [];

    if (this.files.length > 5) pesan.push('Maksimal 5 berkas.');

    for (const f of this.files) {
        if (!bolehTipe.includes(f.type)) pesan.push(f.name + ': hanya PDF, JPG, atau PNG.');
        if (f.size > 2 * 1024 * 1024) pesan.push(f.name + ': ukuran maksimal 2 MB.');
    }

    this.setCustomValidity(pesan.join(' '));
    this.reportValidity();
});
</script>
@endpush