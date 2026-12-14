<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MutasiModel;
use App\Models\UmatModel;
use App\Models\LingkunganModel;

class MutasiController extends BaseController {
    protected $mutasiModel;
    protected $umatModel;
    protected $lingkunganModel;

    public function __construct() {
        $this->mutasiModel     = new MutasiModel();
        $this->umatModel       = new UmatModel();
        $this->lingkunganModel = new LingkunganModel();
    }

    public function index() {
        $role         = session()->get('role');
        $lingkunganId = session()->get('lingkungan_id');

        // Mutasi Keluar (Pending klaim yang perlu disetujui oleh admin lingkungan asal ini)
        $pendingApproval = [];
        if ($role === 'admin_lingkungan' && $lingkunganId) {
            $pendingApproval = $this->mutasiModel->getMutasiWithDetails('pending', null, $lingkunganId); // Asal = lingkungan saat ini
        } elseif (in_array($role, ['superadmin', 'admin_sekretariat'])) {
            $pendingApproval = $this->mutasiModel->getMutasiWithDetails('pending');
        }

        // Riwayat Mutasi (Semua atau terfilter sesuai lingkungan user)
        $filterLingkungan = ($role === 'admin_lingkungan') ? $lingkunganId : null;
        $riwayatMutasi    = $this->mutasiModel->getMutasiWithDetails(null, $filterLingkungan);

        $data = [
            'title'           => 'Mutasi & Klaim Umat',
            'pendingApproval' => $pendingApproval,
            'riwayatMutasi'   => $riwayatMutasi,
            'role'            => $role,
            'userLingkungan'  => $lingkunganId
        ];

        return view('mutasi/index', $data);
    }

    /**
     * Endpoint API Pencarian NIK secara Strict (Exact Match)
     */
    public function searchNik() {
        $nik          = trim($this->request->getGet('nik'));
        $userLingkId  = session()->get('lingkungan_id');

        if (empty($nik)) {
            return $this->response->setJSON(['status' => false, 'message' => 'NIK tidak boleh kosong.']);
        }

        $umat = $this->umatModel->select('umat.*, lingkungan.nama_lingkungan, wilayah.nama_wilayah')
            ->join('lingkungan', 'lingkungan.id = umat.lingkungan_id')
            ->join('wilayah', 'wilayah.id = lingkungan.wilayah_id')
            ->where('umat.is_deleted', 0)
            ->where('umat.nik', $nik)
            ->first();

        if (!$umat) {
            return $this->response->setJSON(['status' => false, 'message' => 'Umat dengan NIK "' . esc($nik) . '" tidak ditemukan.']);
        }

        // Cek apakah umat sudah berada di lingkungan milik admin yang sedang login
        if (session()->get('role') === 'admin_lingkungan' && $umat['lingkungan_id'] == $userLingkId) {
            return $this->response->setJSON(['status' => false, 'message' => 'Umat ini sudah terdaftar di lingkungan Anda.']);
        }

        // Cek jika sudah ada klaim pending untuk umat ini
        $pending = $this->mutasiModel->where('umat_id', $umat['id'])->where('status', 'pending')->first();
        if ($pending) {
            return $this->response->setJSON(['status' => false, 'message' => 'Umat ini sedang dalam proses klaim mutasi.']);
        }

        return $this->response->setJSON([
            'status' => true,
            'data'   => $umat
        ]);
    }

    /**
     * Proses Pengajuan Klaim Umat Masuk
     */
    public function klaim() {
        $rules = [
            'umat_id' => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Data klaim tidak valid.');
        }

        $umatId      = $this->request->getPost('umat_id');
        $keterangan  = $this->request->getPost('keterangan');
        $userRole    = session()->get('role');
        $userLingkId = session()->get('lingkungan_id');

        $umat = $this->umatModel->find($umatId);
        if (!$umat || $umat['is_deleted'] == 1) {
            return redirect()->back()->with('error', 'Data Umat tidak ditemukan.');
        }

        // Tentukan lingkungan tujuan klaim
        $keLingkunganId = ($userRole === 'admin_lingkungan') ? $userLingkId : $this->request->getPost('ke_lingkungan_id');

        if (!$keLingkunganId) {
            return redirect()->back()->with('error', 'Lingkungan tujuan klaim harus dipilih.');
        }

        if ($umat['lingkungan_id'] == $keLingkunganId) {
            return redirect()->back()->with('error', 'Umat ini sudah terdaftar di lingkungan tersebut.');
        }

        $this->mutasiModel->insert([
            'umat_id'            => $umatId,
            'dari_lingkungan_id' => $umat['lingkungan_id'],
            'ke_lingkungan_id'   => $keLingkunganId,
            'status'             => 'pending',
            'requested_by'       => session()->get('user_id'),
            'keterangan'         => $keterangan,
            'created_at'         => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/mutasi')->with('success', 'Pengajuan klaim umat berhasil dikirim. Menunggu persetujuan dari Admin Lingkungan Asal.');
    }

    /**
     * Persetujuan Klaim (Oleh Admin Lingkungan Asal / Superadmin)
     */
    public function approve($id) {
        $mutasi       = $this->mutasiModel->find($id);
        $role         = session()->get('role');
        $lingkunganId = session()->get('lingkungan_id');

        if (!$mutasi || $mutasi['status'] !== 'pending') {
            return redirect()->to('/mutasi')->with('error', 'Data klaim mutasi tidak valid atau sudah diproses.');
        }

        // Hak akses: Harus Admin Lingkungan Asal, Superadmin, atau Admin Sekretariat
        if ($role === 'admin_lingkungan' && $mutasi['dari_lingkungan_id'] != $lingkunganId) {
            return redirect()->to('/mutasi')->with('error', 'Anda tidak memiliki hak akses untuk menyetujui mutasi ini.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Update Status Mutasi
        $this->mutasiModel->update($id, [
            'status'         => 'approved',
            'tanggal_mutasi' => date('Y-m-d H:i:s')
        ]);

        // 2. Pindahkan Umat ke Lingkungan Baru
        $this->umatModel->update($mutasi['umat_id'], [
            'lingkungan_id' => $mutasi['ke_lingkungan_id']
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('/mutasi')->with('error', 'Gagal memproses persetujuan mutasi.');
        }

        return redirect()->to('/mutasi')->with('success', 'Mutasi disetujui! Data umat resmi dipindahkan ke lingkungan baru.');
    }

    /**
     * Penolakan Klaim
     */
    public function reject($id) {
        $mutasi       = $this->mutasiModel->find($id);
        $role         = session()->get('role');
        $lingkunganId = session()->get('lingkungan_id');

        if (!$mutasi || $mutasi['status'] !== 'pending') {
            return redirect()->to('/mutasi')->with('error', 'Data klaim mutasi tidak valid atau sudah diproses.');
        }

        if ($role === 'admin_lingkungan' && $mutasi['dari_lingkungan_id'] != $lingkunganId) {
            return redirect()->to('/mutasi')->with('error', 'Anda tidak memiliki hak akses untuk menolak mutasi ini.');
        }

        $this->mutasiModel->update($id, [
            'status'         => 'rejected',
            'tanggal_mutasi' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/mutasi')->with('success', 'Pengajuan klaim mutasi telah ditolak.');
    }
}
