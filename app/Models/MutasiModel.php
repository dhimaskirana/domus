<?php

namespace App\Models;

use CodeIgniter\Model;

class MutasiModel extends Model {
    protected $table            = 'mutasi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'umat_id',
        'dari_lingkungan_id',
        'ke_lingkungan_id',
        'status',
        'requested_by',
        'tanggal_mutasi',
        'keterangan',
        'created_at'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    /**
     * Ambil data mutasi lengkap dengan JOIN detail
     */
    public function getMutasiWithDetails($status = null, $lingkunganId = null, $dariLingkunganId = null) {
        $builder = $this->select('
                mutasi.*, 
                umat.nama as nama_umat, 
                umat.nik,
                l_asal.nama_lingkungan as dari_lingkungan,
                l_tujuan.nama_lingkungan as ke_lingkungan,
                users.username as pemohon
            ')
            ->join('umat', 'umat.id = mutasi.umat_id')
            ->join('lingkungan as l_asal', 'l_asal.id = mutasi.dari_lingkungan_id')
            ->join('lingkungan as l_tujuan', 'l_tujuan.id = mutasi.ke_lingkungan_id')
            ->join('users', 'users.id = mutasi.requested_by');

        if (!empty($status)) {
            $builder->where('mutasi.status', $status);
        }

        // Khusus Filter Lingkungan Asal (Approval)
        if (!empty($dariLingkunganId)) {
            $builder->where('mutasi.dari_lingkungan_id', $dariLingkunganId);
        }

        // Filter Umum (Asal ATAU Tujuan)
        if (!empty($lingkunganId)) {
            $builder->groupStart()
                ->where('mutasi.dari_lingkungan_id', $lingkunganId)
                ->orWhere('mutasi.ke_lingkungan_id', $lingkunganId)
                ->groupEnd();
        }

        return $builder->orderBy('mutasi.id', 'DESC')->findAll();
    }
}
