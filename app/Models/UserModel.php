<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model tabel `users` (HOL Authentication, Tahap 3).
 * Mengatur penyimpanan data registrasi, pencarian user berdasarkan
 * email, dan timestamp created_at/updated_at otomatis.
 */
class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id_user';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Semua akun dengan role customer (dipakai dashboard dan daftar pelanggan admin).
     */
    public function customers(): array
    {
        return $this->where('role', 'customer')->orderBy('created_at', 'ASC')->findAll();
    }
}
