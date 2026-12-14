<?php

namespace App\Models;

use CodeIgniter\Model;

class LingkunganModel extends Model {
    protected $table            = 'lingkungan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['wilayah_id', 'nama_lingkungan'];
    protected $useTimestamps    = false;

    /**
     * Ambil data lingkungan lengkap dengan nama wilayah (JOIN)
     */
    public function getLingkunganWithWilayah() {
        return $this->select('lingkungan.*, wilayah.nama_wilayah')
            ->join('wilayah', 'wilayah.id = lingkungan.wilayah_id')
            ->orderBy('wilayah.nama_wilayah', 'ASC')
            ->orderBy('lingkungan.nama_lingkungan', 'ASC')
            ->findAll();
    }
}
