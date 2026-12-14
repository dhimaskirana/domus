<?php

namespace App\Models;

use CodeIgniter\Model;

class UmatModel extends Model {
    protected $table            = 'umat';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nik',
        'no_kk',
        'nama',
        'lingkungan_id',
        'agama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'golongan_darah',
        'hubungan_keluarga',
        'status_perkawinan',
        'alamat',
        'no_hp',
        'email',
        'pendidikan',
        'pekerjaan',
        'foto_profil',
        'is_deleted'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil data umat terfilter berdasarkan hak akses & pencarian
     */
    public function getFilteredUmat($lingkunganId = null, $keyword = null) {
        $builder = $this->select('umat.*, lingkungan.nama_lingkungan, wilayah.nama_wilayah')
            ->join('lingkungan', 'lingkungan.id = umat.lingkungan_id')
            ->join('wilayah', 'wilayah.id = lingkungan.wilayah_id')
            ->where('umat.is_deleted', 0);

        if (!empty($lingkunganId)) {
            $builder->where('umat.lingkungan_id', $lingkunganId);
        }

        if (!empty($keyword)) {
            $builder->groupStart()
                ->like('umat.nama', $keyword)
                ->orLike('umat.nik', $keyword)
                ->orLike('umat.no_kk', $keyword)
                ->groupEnd();
        }

        return $builder->orderBy('umat.id', 'DESC');
    }

    /**
     * Ambil daftar Kepala Keluarga untuk Server-side DataTables
     */
    public function getDatatablesKeluarga($lingkunganId = null, $searchValue = null, $start = 0, $length = 10) {
        $builder = $this->db->table('umat u')
            ->select('u.no_kk, u.nama AS nama_kepala, u.alamat, l.nama_lingkungan, w.nama_wilayah, COUNT(m.id) AS total_anggota')
            ->join('lingkungan l', 'l.id = u.lingkungan_id', 'left')
            ->join('wilayah w', 'w.id = l.wilayah_id', 'left')
            ->join('umat m', 'm.no_kk = u.no_kk AND m.is_deleted = 0', 'left')
            ->where('u.is_deleted', 0)
            ->where('u.no_kk IS NOT NULL')
            ->where('TRIM(u.no_kk) !=', '')
            ->groupStart()
            ->where('u.hubungan_keluarga', 'Kepala Keluarga')
            ->orWhere("LOWER(TRIM(u.hubungan_keluarga))", 'kepala keluarga')
            ->groupEnd();

        // Filter Lingkungan (jika admin lingkungan / filter dipilih)
        if (!empty($lingkunganId)) {
            $builder->where('u.lingkungan_id', $lingkunganId);
        }

        // Filter Pencarian DataTables (Search Box)
        if (!empty($searchValue)) {
            $builder->groupStart()
                ->like('u.no_kk', $searchValue)
                ->orLike('u.nama', $searchValue)
                ->orLike('u.alamat', $searchValue)
                ->orLike('l.nama_lingkungan', $searchValue)
                ->groupEnd();
        }

        $builder->groupBy('u.no_kk, u.id');

        // Hitung total records yang terfilter
        $totalFiltered = $builder->countAllResults(false);

        // Ambil data sesuai limit & offset pagination DataTables
        $data = $builder->limit($length, $start)
            ->orderBy('u.no_kk', 'ASC')
            ->get()
            ->getResultArray();

        return [
            'recordsFiltered' => $totalFiltered,
            'data'            => $data
        ];
    }

    /**
     * Hitung total seluruh KK (tanpa filter search)
     */
    public function getTotalKeluargaCount($lingkunganId = null) {
        $builder = $this->db->table('umat u')
            ->where('u.is_deleted', 0)
            ->where('u.no_kk IS NOT NULL')
            ->where('TRIM(u.no_kk) !=', '')
            ->groupStart()
            ->where('u.hubungan_keluarga', 'Kepala Keluarga')
            ->orWhere("LOWER(TRIM(u.hubungan_keluarga))", 'kepala keluarga')
            ->groupEnd();

        if (!empty($lingkunganId)) {
            $builder->where('u.lingkungan_id', $lingkunganId);
        }

        return $builder->countAllResults();
    }

    /**
     * Ambil SELURUH anggota keluarga dalam 1 Nomor KK
     */
    public function getAnggotaKeluargaByKK(string $noKk) {
        return $this->select('umat.*, lingkungan.nama_lingkungan, wilayah.nama_wilayah')
            ->join('lingkungan', 'lingkungan.id = umat.lingkungan_id', 'left')
            ->join('wilayah', 'wilayah.id = lingkungan.wilayah_id', 'left')
            ->where('umat.is_deleted', 0)
            ->where('umat.no_kk', $noKk)
            ->orderBy("FIELD(LOWER(umat.hubungan_keluarga), 'kepala keluarga', 'istri', 'anak', 'orang tua', 'famili lain')", 'ASC', false)
            ->orderBy('umat.tanggal_lahir', 'ASC')
            ->findAll();
    }
}
