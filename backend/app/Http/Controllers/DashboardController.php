<?php

namespace App\Http\Controllers;

use App\Models\PerangkatDaerah;
use App\Models\Permintaan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Jumlah per status, memakai scope visibilitas yang sama dengan daftar dan API.
        $hitungan = Permintaan::dapatDilihat($user)
            ->selectRaw('status, COUNT(*) AS jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $ringkasStatus = collect(['diajukan', 'diverifikasi', 'ditolak', 'disetujui', 'dikerjakan', 'selesai'])
            ->mapWithKeys(fn ($s) => [$s => (int) ($hitungan[$s] ?? 0)]);

        $perPerangkat = collect();
        $perPrioritas = collect();
        $belumPrioritas = 0;

        if ($user->peran === 'admin') {
            $perPerangkat = PerangkatDaerah::withCount('permintaan')
                ->orderByDesc('permintaan_count')
                ->orderBy('nama')
                ->get();

            $hitunganPrioritas = Permintaan::selectRaw('prioritas, COUNT(*) AS jumlah')
                ->whereNotNull('prioritas')
                ->groupBy('prioritas')
                ->pluck('jumlah', 'prioritas');

            $perPrioritas = collect(['tinggi', 'sedang', 'rendah'])
                ->mapWithKeys(fn ($p) => [$p => (int) ($hitunganPrioritas[$p] ?? 0)]);

            $belumPrioritas = Permintaan::whereNull('prioritas')->count();
        }

        return view('dashboard', compact('ringkasStatus', 'perPerangkat', 'perPrioritas', 'belumPrioritas'));
    }
}