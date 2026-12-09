<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Permintaan extends Model
{
    protected $table = 'permintaan';

    protected $fillable = [
        'nomor', 'judul', 'jenis', 'deskripsi', 'target_tanggal',
        'prioritas', 'status', 'perangkat_daerah_id', 'pemohon_id', 'developer_id',
    ];

    protected $casts = [
        'target_tanggal' => 'date',
    ];

    public function perangkatDaerah(): BelongsTo
    {
        return $this->belongsTo(PerangkatDaerah::class);
    }

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemohon_id');
    }

    public function developer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'developer_id');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class)->orderBy('waktu');
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(Lampiran::class);
    }
}