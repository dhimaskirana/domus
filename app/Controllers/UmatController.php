<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UmatModel;
use App\Models\LingkunganModel;

class UmatController extends BaseController {
    protected $umatModel;
    protected $lingkunganModel;

    public function __construct() {
        $this->umatModel       = new UmatModel();
        $this->lingkunganModel = new LingkunganModel();
    }

    public function index() {
        $role             = session()->get('role');
        $userLingkunganId = session()->get('lingkungan_id');

        // Kunci nilai terpilih jika Admin Lingkungan
        $selectedLingkungan = ($role === 'admin_lingkungan') ? $userLingkunganId : $this->request->getGet('lingkungan_id');
        $keyword            = $this->request->getGet('keyword');

        $data = [
            'title'              => 'Data Umat',
            'umat'               => $this->umatModel->getFilteredUmat($selectedLingkungan, $keyword)->paginate(15, 'umat'),
            'pager'              => $this->umatModel->pager,
            'lingkungan'         => $this->lingkunganModel->getLingkunganWithWilayah(),
            'selectedLingkungan' => $selectedLingkungan,
            'keyword'            => $keyword,
            'role'               => $role,
        ];

        return view('umat/index', $data);
    }

    public function create() {
        $role = session()->get('role');
        if ($role === 'admin_sekretariat') {
            return redirect()->to('/umat')->with('error', 'Admin Sekretariat hanya memiliki akses lihat data.');
        }

        $lingkunganList = $this->lingkunganModel->getLingkunganWithWilayah();
        $userLingkungan = null;

        if ($role === 'admin_lingkungan') {
            $userLingkunganId = session()->get('lingkungan_id');
            foreach ($lingkunganList as $l) {
                if ($l['id'] == $userLingkunganId) {
                    $userLingkungan = $l;
                    break;
                }
            }
        }

        $data = [
            'title'          => 'Tambah Data Umat',
            'lingkungan'     => $lingkunganList,
            'role'           => $role,
            'userLingkungan' => $userLingkungan,
        ];

        return view('umat/create', $data);
    }

    public function store() {
        $role = session()->get('role');
        if ($role === 'admin_sekretariat') {
            return redirect()->to('/umat')->with('error', 'Admin Sekretariat hanya memiliki akses lihat data.');
        }

        // Tentukan lingkungan_id: otomatis dari session jika admin_lingkungan
        $lingkunganId = ($role === 'admin_lingkungan')
            ? session()->get('lingkungan_id')
            : $this->request->getPost('lingkungan_id');

        $rules = [
            'nik'               => 'required|numeric|max_length[20]|is_unique[umat.nik]',
            'no_kk'             => 'permit_empty|numeric|max_length[20]',
            'nama'              => 'required|min_length[3]|max_length[100]',
            'agama'             => 'permit_empty|max_length[20]',
            'tempat_lahir'      => 'permit_empty|max_length[50]',
            'tanggal_lahir'     => 'permit_empty|valid_date',
            'jenis_kelamin'     => 'permit_empty|max_length[15]',
            'golongan_darah'    => 'permit_empty|max_length[5]',
            'hubungan_keluarga' => 'required|max_length[30]|in_list[Kepala Keluarga,Istri,Anak,Orang Tua,Mertua,Cucu,Famili Lain]',
            'status_perkawinan' => 'permit_empty|max_length[30]',
            'no_hp'             => 'permit_empty|max_length[20]',
            'email'             => 'permit_empty|valid_email|max_length[100]',
            'pendidikan'        => 'permit_empty|max_length[50]',
            'pekerjaan'         => 'permit_empty|max_length[50]',
        ];

        if ($role !== 'admin_lingkungan') {
            $rules['lingkungan_id'] = 'required|numeric';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (empty($lingkunganId)) {
            return redirect()->back()->withInput()->with('error', 'Lingkungan asal umat belum ditentukan.');
        }

        // Simpan data & ambil ID baru yang terbuat
        $newUmatId = $this->umatModel->insert([
            'nik'               => $this->request->getPost('nik'),
            'no_kk'             => $this->request->getPost('no_kk') ?: null,
            'nama'              => $this->request->getPost('nama'),
            'lingkungan_id'     => $lingkunganId,
            'agama'             => $this->request->getPost('agama') ?: 'Katolik',
            'tempat_lahir'      => $this->request->getPost('tempat_lahir') ?: null,
            'tanggal_lahir'     => $this->request->getPost('tanggal_lahir') ?: null,
            'jenis_kelamin'     => $this->request->getPost('jenis_kelamin') ?: null,
            'golongan_darah'    => $this->request->getPost('golongan_darah') ?: null,
            'hubungan_keluarga' => $this->request->getPost('hubungan_keluarga'),
            'status_perkawinan' => $this->request->getPost('status_perkawinan') ?: null,
            'alamat'            => $this->request->getPost('alamat') ?: null,
            'no_hp'             => $this->request->getPost('no_hp') ?: null,
            'email'             => $this->request->getPost('email') ?: null,
            'pendidikan'        => $this->request->getPost('pendidikan') ?: null,
            'pekerjaan'         => $this->request->getPost('pekerjaan') ?: null,
            'is_deleted'        => 0,
        ]);

        // Redirect langsung ke halaman edit data umat yang baru dibuat
        return redirect()->to('/umat/edit/' . $newUmatId)->with('success', 'Data Umat berhasil ditambahkan.');
    }

    public function edit(int $id) {
        if (session()->get('role') === 'admin_sekretariat') {
            return redirect()->to('/umat')->with('error', 'Admin Sekretariat hanya memiliki akses lihat data.');
        }
        $umat = $this->umatModel->find($id);

        if (!$umat || $umat['is_deleted'] == 1) {
            return redirect()->to('/umat')->with('error', 'Data Umat tidak ditemukan.');
        }

        // Proteksi jika Admin Lingkungan mencoba edit umat di luar lingkungannya
        if (session()->get('role') === 'admin_lingkungan' && $umat['lingkungan_id'] != session()->get('lingkungan_id')) {
            return redirect()->to('/umat')->with('error', 'Anda tidak memiliki hak akses mengedit umat ini.');
        }

        // Lengkapi nama_lingkungan & nama_wilayah untuk tampilan info read-only
        $lingkunganList = $this->lingkunganModel->getLingkunganWithWilayah();
        foreach ($lingkunganList as $l) {
            if ($l['id'] == $umat['lingkungan_id']) {
                $umat['nama_lingkungan'] = $l['nama_lingkungan'] ?? '';
                $umat['nama_wilayah']    = $l['nama_wilayah'] ?? '';
                break;
            }
        }

        $data = [
            'title'      => 'Edit Data Umat',
            'umat'       => $umat,
            'lingkungan' => $lingkunganList,
        ];

        return view('umat/edit', $data);
    }

    public function update(int $id) {
        if (session()->get('role') === 'admin_sekretariat') {
            return redirect()->to('/umat')->with('error', 'Admin Sekretariat hanya memiliki akses lihat data.');
        }

        $umat = $this->umatModel->find($id);
        if (!$umat || $umat['is_deleted'] == 1) {
            return redirect()->to('/umat')->with('error', 'Data umat tidak ditemukan.');
        }

        if (session()->get('role') === 'admin_lingkungan' && $umat['lingkungan_id'] != session()->get('lingkungan_id')) {
            return redirect()->to('/umat')->with('error', 'Anda tidak memiliki hak akses mengedit umat dari lingkungan lain.');
        }

        $rules = [
            'nik'               => "required|numeric|max_length[20]|is_unique[umat.nik,id,{$id}]",
            'no_kk'             => 'permit_empty|numeric|max_length[20]',
            'nama'              => 'required|min_length[3]|max_length[100]',
            'agama'             => 'permit_empty|max_length[20]',
            'tempat_lahir'      => 'permit_empty|max_length[50]',
            'tanggal_lahir'     => 'permit_empty|valid_date',
            'jenis_kelamin'     => 'permit_empty|max_length[15]',
            'golongan_darah'    => 'permit_empty|max_length[5]',
            'hubungan_keluarga' => 'required|max_length[30]|in_list[Kepala Keluarga,Istri,Anak,Orang Tua,Mertua,Cucu,Famili Lain]',
            'status_perkawinan' => 'permit_empty|max_length[30]',
            'no_hp'             => 'permit_empty|max_length[20]',
            'email'             => 'permit_empty|valid_email|max_length[100]',
            'pendidikan'        => 'permit_empty|max_length[50]',
            'pekerjaan'         => 'permit_empty|max_length[50]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->umatModel->update($id, [
            'nik'               => $this->request->getPost('nik'),
            'no_kk'             => $this->request->getPost('no_kk') ?: null,
            'nama'              => $this->request->getPost('nama'),
            'agama'             => $this->request->getPost('agama') ?: 'Katolik',
            'tempat_lahir'      => $this->request->getPost('tempat_lahir') ?: null,
            'tanggal_lahir'     => $this->request->getPost('tanggal_lahir') ?: null,
            'jenis_kelamin'     => $this->request->getPost('jenis_kelamin') ?: null,
            'golongan_darah'    => $this->request->getPost('golongan_darah') ?: null,
            'hubungan_keluarga' => $this->request->getPost('hubungan_keluarga'),
            'status_perkawinan' => $this->request->getPost('status_perkawinan') ?: null,
            'alamat'            => $this->request->getPost('alamat') ?: null,
            'no_hp'             => $this->request->getPost('no_hp') ?: null,
            'email'             => $this->request->getPost('email') ?: null,
            'pendidikan'        => $this->request->getPost('pendidikan') ?: null,
            'pekerjaan'         => $this->request->getPost('pekerjaan') ?: null,
        ]);

        // Redirect kembali ke halaman edit umat ini
        return redirect()->to('/umat/edit/' . $id)->with('success', 'Data Umat berhasil diperbarui.');
    }

    public function delete(int $id) {
        $umat = $this->umatModel->find($id);
        if (!$umat || $umat['is_deleted'] == 1) {
            return redirect()->to('/umat')->with('error', 'Data tidak ditemukan.');
        }

        if (session()->get('role') === 'admin_lingkungan' && $umat['lingkungan_id'] != session()->get('lingkungan_id')) {
            return redirect()->to('/umat')->with('error', 'Anda tidak memiliki hak akses menghapus umat dari lingkungan lain.');
        }

        // Soft Delete (is_deleted = 1)
        $this->umatModel->update($id, ['is_deleted' => 1]);

        return redirect()->to('/umat')->with('success', 'Data Umat berhasil dihapus.');
    }

    /**
     * Halaman Utama Daftar KK (Server-side Pagination + Search)
     */
    public function keluargaIndex() {
        $role             = session()->get('role');
        $userLingkunganId = session()->get('lingkungan_id');

        $selectedLingkungan = ($role === 'admin_lingkungan') ? $userLingkunganId : $this->request->getGet('lingkungan_id');
        $keyword            = $this->request->getGet('keyword');

        $perPage     = 15;
        $currentPage = max(1, (int) ($this->request->getGet('page_keluarga') ?? 1));
        $offset      = ($currentPage - 1) * $perPage;

        $result = $this->umatModel->getDatatablesKeluarga($selectedLingkungan, $keyword, $offset, $perPage);
        $pager  = \Config\Services::pager();
        $pager->makeLinks($currentPage, $perPage, $result['recordsFiltered'], 'tailwind_pagination', 0, 'keluarga');

        $data = [
            'title'              => 'Daftar Kartu Keluarga (KKK)',
            'keluarga'           => $result['data'],
            'pager'              => $pager,
            'currentPage'        => $currentPage,
            'perPage'            => $perPage,
            'totalFiltered'      => $result['recordsFiltered'],
            'lingkungan'         => $this->lingkunganModel->getLingkunganWithWilayah(),
            'selectedLingkungan' => $selectedLingkungan,
            'keyword'            => $keyword,
            'role'               => $role,
        ];

        return view('umat/keluarga_index', $data);
    }

    /**
     * Detail Anggota dalam 1 Nomor KK
     */
    public function keluargaDetail(string $noKk) {
        $anggota = $this->umatModel->getAnggotaKeluargaByKK($noKk);

        if (empty($anggota)) {
            return redirect()->to('/umat/keluarga')->with('error', 'Data Kartu Keluarga tidak ditemukan.');
        }

        if (session()->get('role') === 'admin_lingkungan' && $anggota[0]['lingkungan_id'] != session()->get('lingkungan_id')) {
            return redirect()->to('/umat/keluarga')->with('error', 'Akses ditolak untuk KK lingkungan lain.');
        }

        $sakramenModel = new \App\Models\SakramenModel();
        foreach ($anggota as &$u) {
            $u['sakramen'] = $sakramenModel->getSakramenByUmat($u['id']);
        }

        $data = [
            'title'   => 'Detail KK No. ' . esc($noKk),
            'no_kk'   => $noKk,
            'anggota' => $anggota,
        ];

        return view('umat/keluarga_detail', $data);
    }

    /**
     * Cetak Dokumen KK - Menampilkan Semua Anggota Keluarga dalam 1 KK
     */
    public function keluargaCetak(string $noKk) {
        $anggota = $this->umatModel->getAnggotaKeluargaByKK($noKk);

        if (empty($anggota)) {
            return redirect()->to('/umat/keluarga')->with('error', 'Data Kartu Keluarga tidak ditemukan.');
        }

        $sakramenModel = new \App\Models\SakramenModel();
        foreach ($anggota as &$u) {
            $sakramenList = $sakramenModel->getSakramenByUmat($u['id']);
            $sMap = [];
            foreach ($sakramenList as $s) {
                $sMap[$s['jenis_sakramen']] = $s['tanggal'] ? date('d/m/Y', strtotime($s['tanggal'])) : 'Ya';
            }
            $u['sakramen_map'] = $sMap;
        }

        $data = [
            'title'   => 'Cetak Kartu Keluarga Katolik - ' . $noKk,
            'no_kk'   => $noKk,
            'anggota' => $anggota,
        ];

        return view('umat/keluarga_cetak', $data);
    }
}