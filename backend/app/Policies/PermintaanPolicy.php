<?php

namespace App\Policies;

use App\Models\Permintaan;
use App\Models\User;

class PermintaanPolicy
{
    // Admin: semua. Developer: hanya tugasnya. Operator: hanya instansinya.
    public function view(User $user, Permintaan $permintaan): bool
    {
        return match ($user->peran) {
            'admin' => true,
            'developer' => $permintaan->developer_id === $user->id,
            'operator' => $permintaan->perangkat_daerah_id === $user->perangkat_daerah_id,
            default => false,
        };
    }

    // Ubah/hapus: hanya pemohon sendiri, dan hanya selama masih "diajukan".
    public function update(User $user, Permintaan $permintaan): bool
    {
        return $user->peran === 'operator'
            && $permintaan->pemohon_id === $user->id
            && $permintaan->status === 'diajukan';
    }

    public function delete(User $user, Permintaan $permintaan): bool
    {
        return $this->update($user, $permintaan);
    }
}