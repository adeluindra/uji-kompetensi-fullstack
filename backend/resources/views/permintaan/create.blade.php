@extends('layouts.app')

@section('judul', 'Ajukan Permintaan')

@section('isi')
<h1 class="h4 mb-3">Ajukan Permintaan Pengembangan Aplikasi</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('permintaan.store') }}" enctype="multipart/form-data" novalidate>
            @csrf
            @include('permintaan._form')
            <button type="submit" class="btn btn-primary">Ajukan</button>
            <a href="{{ route('permintaan.index') }}" class="btn btn-link">Batal</a>
        </form>
    </div>
</div>
@endsection