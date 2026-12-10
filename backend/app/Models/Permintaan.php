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

    public function scopeDapatDilihat($query, User $user)
    {
        return match ($user->peran) {
            'admin' => $query,
            'operator' => $query->where('perangkat_daerah_id', $user->perangkat_daerah_id),
            'developer' => $query->where('developer_id', $user->id),
            default => $query->whereRaw('1 = 0'),
        };
    }
}