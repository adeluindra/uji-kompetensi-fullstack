<?php

namespace App\Http\Controllers;

use App\Models\Lampiran;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LampiranController extends Controller
{
    public function unduh(Lampiran $lampiran): StreamedResponse
    {
        Gate::authorize('view', $lampiran->permintaan);

        abort_unless(Storage::exists($lampiran->path), 404, 'Berkas tidak ditemukan.');

        return Storage::download($lampiran->path, $lampiran->nama_file);
    }
}