@extends('layouts.app')

@section('judul', 'Ubah Permintaan')

@section('isi')
<h1 class="h4 mb-3">Ubah Permintaan {{ $permintaan->nomor }}</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('permintaan.update', $permintaan) }}" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            @include('permintaan._form')
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('permintaan.show', $permintaan) }}" class="btn btn-link">Batal</a>
        </form>
    </div>
</div>
@endsection