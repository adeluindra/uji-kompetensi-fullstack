@extends('layouts.app')

@section('judul', 'Dashboard')

@section('isi')
<h1 class="h4">Selamat datang, {{ auth()->user()->name }}</h1>
<p class="text-muted">
    Peran: {{ auth()->user()->peran }}
    @if (auth()->user()->perangkatDaerah)
        | {{ auth()->user()->perangkatDaerah->nama }}
    @endif
</p>
<a href="{{ route('permintaan.index') }}" class="btn btn-primary">Lihat Daftar Permintaan</a>
@endsection