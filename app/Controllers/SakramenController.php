<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SakramenModel;
use App\Models\UmatModel;

class SakramenController extends BaseController
{
    protected $sakramenModel;
    protected $umatModel;

    public function __construct()
    {
        $this->sakramenModel = new SakramenModel();
        $this->umatModel     = new UmatModel();
    }

    public function index() {
        // Paksa browser untuk tidak menyimpan cache halaman pencarian
        $this->response->noCache();

        return view('sakramen/index', [
            'title' => 'Pencarian Sakramen Umat'
        ]);
    }

    // Proses Pencarian NIK secara Strict / Exact Match
    public function search() {
        $rules = [
            'nik' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nik = trim($this->request->getPost('nik'));

        $db   = \Config\Database::connect();
        $umat = $db->table('umat')
            ->select('umat.id')
            ->where('is_deleted', 0)
            ->where('nik', $nik)
            ->get()
            ->getRowArray();

        if (!$umat) {
            return redirect()->to('/sakramen')->withInput()->with('error', 'Data Umat dengan NIK "' . esc($nik) . '" tidak ditemukan.');
        }

        return redirect()->to('/sakramen/kelola/' . $umat['id']);
    }

    public function kelola(int $umatId) {
        $umat = $this->umatModel->getFilteredUmat()->where('umat.id', $umatId)->first();

        if (!$umat) {
            return redirect()->to('/sakramen')->with('error', 'Data umat tidak ditemukan.');
        }

        $data = [
            'title'           => 'Kelola Sakramen - ' . $umat['nama'],
            'umat'            => $umat,
            'riwayatSakramen' => $this->sakramenModel->getSakramenByUmat($umatId),
        ];

        return view('sakramen/kelola', $data);
    }

    public function store() {
        $umatId = $this->request->getPost('umat_id');

        $rules = [
            'umat_id'        => 'required|numeric',
            'jenis_sakramen' => 'required|in_list[Baptis,Komuni Pertama,Krisma,Perkawinan,Imamat,Pengurapan Orang Sakit]',
            'tanggal'        => 'required|valid_date',
            'paroki'         => 'required|min_length[3]',
            'nama_pastor'    => 'permit_empty|string',
            'no_buku'        => 'permit_empty|string',
            'keterangan'     => 'permit_empty|string',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Mapping persis sesuai kolom migrasi
        $this->sakramenModel->save([
            'umat_id'        => $umatId,
            'jenis_sakramen' => $this->request->getPost('jenis_sakramen'),
            'tanggal'        => $this->request->getPost('tanggal'),
            'paroki'         => $this->request->getPost('paroki'),
            'no_buku'        => $this->request->getPost('no_buku'),
            'nama_pastor'    => $this->request->getPost('nama_pastor'),
            'keterangan'     => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/sakramen/kelola/' . $umatId)->with('success', 'Catatan sakramen berhasil ditambahkan.');
    }

    public function delete(int $id, int $umatId) {
        $this->sakramenModel->delete($id);
        return redirect()->to('/sakramen/kelola/' . $umatId)->with('success', 'Catatan sakramen berhasil dihapus.');
    }
}
