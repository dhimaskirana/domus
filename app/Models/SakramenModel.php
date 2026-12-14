<?php

namespace App\Models;

use CodeIgniter\Model;

class SakramenModel extends Model {
    protected $table            = 'sakramen';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'umat_id',
        'jenis_sakramen',
        'tanggal',
        'paroki',
        'no_buku',
        'nama_pastor',
        'keterangan'
    ];

    protected $useTimestamps = false;

    public function getSakramenByUmat(int $umatId) {
        return $this->where('umat_id', $umatId)
            ->orderBy('tanggal', 'ASC')
            ->findAll();
    }
}
