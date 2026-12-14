<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\WilayahModel;
use App\Models\LingkunganModel;

class WilayahController extends BaseController {
    protected $wilayahModel;
    protected $lingkunganModel;

    public function __construct() {
        $this->wilayahModel    = new WilayahModel();
        $this->lingkunganModel = new LingkunganModel();
    }

    public function index() {
        $data = [
            'title'      => 'Master Wilayah & Lingkungan',
            'wilayah'    => $this->wilayahModel->findAll(),
            'lingkungan' => $this->lingkunganModel->getLingkunganWithWilayah(),
            'role'       => session()->get('role')
        ];

        return view('wilayah/index', $data);
    }

    // --- CRUD WILAYAH ---
    public function storeWilayah() {
        if (!$this->validate(['nama_wilayah' => 'required|min_length[3]|is_unique[wilayah.nama_wilayah]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->wilayahModel->insert([
            'nama_wilayah' => $this->request->getPost('nama_wilayah'),
        ]);

        return redirect()->to('/wilayah')->with('success', 'Data Wilayah berhasil ditambahkan.');
    }

    public function updateWilayah($id) {
        if (!$this->validate(['nama_wilayah' => "required|min_length[3]|is_unique[wilayah.nama_wilayah,id,{$id}]"])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->wilayahModel->update($id, [
            'nama_wilayah' => $this->request->getPost('nama_wilayah'),
        ]);

        return redirect()->to('/wilayah')->with('success', 'Data Wilayah berhasil diperbarui.');
    }

    public function deleteWilayah($id) {
        // Cek apakah wilayah masih memiliki anak lingkungan
        $countLingkungan = $this->lingkunganModel->where('wilayah_id', $id)->countAllResults();
        if ($countLingkungan > 0) {
            return redirect()->to('/wilayah')->with('error', 'Gagal menghapus! Wilayah ini masih memiliki data lingkungan terikat.');
        }

        $this->wilayahModel->delete($id);
        return redirect()->to('/wilayah')->with('success', 'Data Wilayah berhasil dihapus.');
    }

    // --- CRUD LINGKUNGAN ---
    public function storeLingkungan() {
        $rules = [
            'wilayah_id'      => 'required|numeric',
            'nama_lingkungan' => 'required|min_length[3]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->lingkunganModel->insert([
            'wilayah_id'      => $this->request->getPost('wilayah_id'),
            'nama_lingkungan' => $this->request->getPost('nama_lingkungan'),
        ]);

        return redirect()->to('/wilayah')->with('success', 'Data Lingkungan berhasil ditambahkan.');
    }

    public function updateLingkungan($id) {
        $rules = [
            'wilayah_id'      => 'required|numeric',
            'nama_lingkungan' => 'required|min_length[3]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->lingkunganModel->update($id, [
            'wilayah_id'      => $this->request->getPost('wilayah_id'),
            'nama_lingkungan' => $this->request->getPost('nama_lingkungan'),
        ]);

        return redirect()->to('/wilayah')->with('success', 'Data Lingkungan berhasil diperbarui.');
    }

    public function deleteLingkungan($id) {
        $db = \Config\Database::connect();

        // Cek apakah lingkungan masih dipakai oleh data umat
        $countUmat = $db->table('umat')->where('lingkungan_id', $id)->where('is_deleted', 0)->countAllResults();
        if ($countUmat > 0) {
            return redirect()->to('/wilayah')->with('error', 'Gagal menghapus! Lingkungan ini masih memiliki data umat terdaftar.');
        }

        $this->lingkunganModel->delete($id);
        return redirect()->to('/wilayah')->with('success', 'Data Lingkungan berhasil dihapus.');
    }
}
