<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model {
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['username', 'email', 'password', 'role', 'lingkungan_id'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function findByUsernameOrEmail(string $login) {
        return $this->where('username', $login)
            ->orWhere('email', $login)
            ->first();
    }

    /**
     * Ambil data user lengkap dengan nama lingkungan (JOIN)
     */
    public function getUsersWithLingkungan() {
        return $this->select('users.*, lingkungan.nama_lingkungan')
            ->join('lingkungan', 'lingkungan.id = users.lingkungan_id', 'left')
            ->orderBy('users.id', 'DESC')
            ->findAll();
    }
}
