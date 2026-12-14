<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class InstallController extends BaseController {

    /**
     * Helper privat untuk mengecek apakah aplikasi Domus sudah terinstal
     */
    private function isInstalled(): bool {
        $envPath = ROOTPATH . '.env';

        if (!file_exists($envPath)) {
            return false;
        }

        try {
            $db = \Config\Database::connect();
            if ($db->connect() && $db->tableExists('users')) {
                $hasAdmin = $db->table('users')->where('role', 'superadmin')->countAllResults();
                return $hasAdmin > 0;
            }
        } catch (\Throwable $e) {
            return false;
        }

        return false;
    }

    /**
     * Membaca dan mengeksekusi file SQL schema ke database
     */
    private function importSqlSchema($db, string $sqlFilePath): void {
        if (!file_exists($sqlFilePath)) {
            throw new \RuntimeException('File schema database tidak ditemukan: ' . $sqlFilePath);
        }

        $sql = file_get_contents($sqlFilePath);
        if ($sql === false || trim($sql) === '') {
            throw new \RuntimeException('File schema database kosong atau tidak dapat dibaca.');
        }

        // Hapus komentar blok /* ... */ dan komentar baris -- ... atau # ...
        $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);
        $lines = explode("\n", $sql);
        $cleanLines = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '--') || str_starts_with($trimmed, '#')) {
                continue;
            }
            $cleanLines[] = $line;
        }

        $cleanSql = implode("\n", $cleanLines);

        // Pecah berdasarkan ';' di luar tanda kutip tunggal/ganda
        $statements = preg_split("/;(?=(?:[^'\"`]*(['\"`])[^'\"`]*\\1)*[^'\"`]*$)/", $cleanSql);

        foreach ($statements as $statement) {
            $query = trim($statement);
            if ($query !== '') {
                $db->query($query);
            }
        }
    }

    public function index() {
        // 1. Jika aplikasi sudah terinstal lengkap (Step 1 & Step 2 selesai), lempar ke Login
        if ($this->isInstalled()) {
            return redirect()->to('/login')->with('error', 'Aplikasi Domus sudah terinstal.');
        }

        // 2. Jika file .env SUDAH ADA, langsung tampilkan View Step 2 (Form Admin & Import SQL)
        if (file_exists(ROOTPATH . '.env')) {
            return view('install/install_step2_admin');
        }

        // 3. Jika file .env BELUM ADA, tampilkan View Step 1 (Konfigurasi .env & DB)
        return view('install/install_step1_env');
    }

    public function saveEnv() {
        // Proteksi POST Request: Tolak jika sudah terinstal
        if ($this->isInstalled()) {
            return redirect()->to('/login')->with('error', 'Aplikasi Domus sudah terinstal. Akses installer ditolak.');
        }

        $rules = [
            'base_url' => 'required|valid_url_strict',
            'db_host'  => 'required',
            'db_name'  => 'required',
            'db_user'  => 'required',
            'db_port'  => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $dbHost = $this->request->getPost('db_host');
        $dbPort = $this->request->getPost('db_port');
        $dbName = $this->request->getPost('db_name');
        $dbUser = $this->request->getPost('db_user');
        $dbPass = $this->request->getPost('db_pass') ?? '';

        // Tes Koneksi Database
        try {
            $mysqli = @new \mysqli($dbHost, $dbUser, $dbPass, $dbName, (int)$dbPort);
            if ($mysqli->connect_error) {
                return redirect()->back()->withInput()->with('error', 'Gagal Terhubung: ' . $mysqli->connect_error);
            }
            $mysqli->close();
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal Terhubung ke Database: ' . $e->getMessage());
        }

        // Gunakan Base URL dari form Step 1 (pastikan diakhiri '/')
        $baseUrl = rtrim(trim((string) $this->request->getPost('base_url')), '/') . '/';

        // Deteksi apakah server saat ini mengakses melalui index.php atau clean URL
        $requestUri     = $_SERVER['REQUEST_URI'] ?? '';
        $indexPage      = str_contains($requestUri, 'index.php') ? 'index.php' : '';
        $redirectTarget = $baseUrl . ($indexPage ? $indexPage . '/' : '') . 'install';

        $envTemplate = file_exists(ROOTPATH . 'env') ? file_get_contents(ROOTPATH . 'env') : '';

        $envContent = $envTemplate . "\n\n" .
            "CI_ENVIRONMENT = production\n" .
            "app.baseURL = '{$baseUrl}'\n" .
            "app.indexPage = '{$indexPage}'\n" .
            "database.default.hostname = {$dbHost}\n" .
            "database.default.database = {$dbName}\n" .
            "database.default.username = {$dbUser}\n" .
            "database.default.password = {$dbPass}\n" .
            "database.default.DBDriver = MySQLi\n" .
            "database.default.DBPrefix =\n" .
            "database.default.port = {$dbPort}\n";

        if (file_put_contents(ROOTPATH . '.env', $envContent) === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal menulis file .env.');
        }

        session()->setFlashdata('success', 'Koneksi database & Base URL tersimpan!');

        header("Location: " . $redirectTarget);
        exit();
    }

    public function processAdmin() {
        // Proteksi POST Request: Cek apakah tabel users sudah memiliki Superadmin
        try {
            $db = \Config\Database::connect();
            if ($db->tableExists('users')) {
                $adminCount = $db->table('users')->where('role', 'superadmin')->countAllResults();
                if ($adminCount > 0) {
                    return redirect()->to('/login')->with('error', 'Aplikasi Domus sudah terinstal dan Superadmin sudah dibuat.');
                }
            }
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Koneksi database gagal: ' . $e->getMessage());
        }

        $rules = [
            'username'         => 'required|alpha_numeric_space|min_length[3]|max_length[30]',
            'email'            => 'required|valid_email',
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $db = \Config\Database::connect();

            // 1. Import Schema Database dari file SQL
            $this->importSqlSchema($db, APPPATH . 'Database/schema.sql');

            // 2. Buat Akun Superadmin
            $existing = $db->table('users')
                ->where('username', $this->request->getPost('username'))
                ->orWhere('email', $this->request->getPost('email'))
                ->get()
                ->getRow();

            if ($existing) {
                return redirect()->back()->withInput()->with('error', 'Username atau Email sudah terdaftar.');
            }

            $db->table('users')->insert([
                'username'      => $this->request->getPost('username'),
                'email'         => $this->request->getPost('email'),
                'password'      => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
                'role'          => 'superadmin',
                'lingkungan_id' => null,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);

            return redirect()->to('/login')->with('success', 'Instalasi Domus berhasil! Silakan login menggunakan akun Superadmin Anda.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal instalasi: ' . $e->getMessage());
        }
    }
}