<?php

use CodeIgniter\Router\RouteCollection;

// =========================================================================
// PROTEKSI GLOBAL INSTALLER:
// Jika .env belum ada ATAU aplikasi belum terinstal, paksa semua rute ke /install
// =========================================================================

// Cek apakah .env belum ada
$needInstall = !file_exists(ROOTPATH . '.env');

// Jika .env ada, cek juga apakah tabel database sudah terbuat
if (!$needInstall) {
    try {
        $db = \Config\Database::connect();
        if (!$db->connect() || !$db->tableExists('users')) {
            $needInstall = true;
        }
    } catch (\Throwable $e) {
        $needInstall = true;
    }
}

// Jika belum terinstal dan URL yang diakses BUKAN rute installer, paksa redirect ke /install
if ($needInstall) {
    $currentUri = service('uri')->getPath() . ' ' . ($_SERVER['REQUEST_URI'] ?? '');
    // Biarkan rute install tetap bisa diakses
    if (strpos($currentUri, 'install') === false) {
        header('Location: ' . site_url('install'));
        exit;
    }
}

/** @var RouteCollection $routes */
$routes->get('install', 'InstallController::index');
$routes->post('install/save-env', 'InstallController::saveEnv');
$routes->post('install/save-admin', 'InstallController::processAdmin');

// Auth Routes
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::processLogin');
$routes->get('logout', 'AuthController::logout');

// Protected Routes (Harus Login)
$routes->group('', ['filter' => 'auth'], static function ($routes) {

    // Dashboard (Bisa diakses semua role yang sudah login)
    $routes->get('/', 'DashboardController::index');

    // Pengaturan Paroki (Hanya Superadmin)
    $routes->group('settings', ['filter' => 'role:superadmin'], static function ($routes) {
        $routes->get('/', 'SettingsController::index');
        $routes->post('update', 'SettingsController::update');
        $routes->post('import-dummy', 'SettingsController::importDummy');
    });

    // Kelola User
    $routes->group('users', ['filter' => 'role:superadmin'], static function ($routes) {
        $routes->get('/', 'UserController::index');
        $routes->post('store', 'UserController::store');
        $routes->post('update/(:num)', 'UserController::update/$1');
        $routes->post('delete/(:num)', 'UserController::delete/$1');
    });

    // Kelola Wilayah dan Lingkungan
    $routes->group('wilayah', ['filter' => 'role:superadmin'], static function ($routes) {
        $routes->get('/', 'WilayahController::index');

        // CRUD Wilayah
        $routes->post('store', 'WilayahController::storeWilayah');
        $routes->post('update/(:num)', 'WilayahController::updateWilayah/$1');
        $routes->post('delete/(:num)', 'WilayahController::deleteWilayah/$1');

        // CRUD Lingkungan
        $routes->post('lingkungan/store', 'WilayahController::storeLingkungan');
        $routes->post('lingkungan/update/(:num)', 'WilayahController::updateLingkungan/$1');
        $routes->post('lingkungan/delete/(:num)', 'WilayahController::deleteLingkungan/$1');
    });

    // Kelola Umat & Kartu Keluarga
    $routes->group('umat', ['filter' => 'auth'], static function ($routes) {
        $routes->get('/', 'UmatController::index');

        // --- FITUR KARTU KELUARGA ---
        $routes->get('keluarga', 'UmatController::keluargaIndex');
        $routes->get('keluarga/detail/(:segment)', 'UmatController::keluargaDetail/$1');
        $routes->get('keluarga/cetak/(:segment)', 'UmatController::keluargaCetak/$1');

        // Route CRUD Umat
        $routes->get('create', 'UmatController::create', ['filter' => 'role:superadmin,admin_lingkungan']);
        $routes->post('store', 'UmatController::store', ['filter' => 'role:superadmin,admin_lingkungan']);
        $routes->get('edit/(:num)', 'UmatController::edit/$1', ['filter' => 'role:superadmin,admin_lingkungan']);
        $routes->post('update/(:num)', 'UmatController::update/$1', ['filter' => 'role:superadmin,admin_lingkungan']);
        $routes->post('delete/(:num)', 'UmatController::delete/$1', ['filter' => 'role:superadmin,admin_lingkungan']);
    });

    // Kelola Sakramen (Hanya Superadmin & Admin Sekretariat)
    $routes->group('sakramen', ['filter' => 'role:superadmin,admin_sekretariat'], static function ($routes) {
        $routes->get('/', 'SakramenController::index');
        $routes->post('search', 'SakramenController::search');
        $routes->get('kelola/(:num)', 'SakramenController::kelola/$1');
        $routes->get('create', 'SakramenController::create');
        $routes->post('store', 'SakramenController::store');
        $routes->get('edit/(:num)', 'SakramenController::edit/$1');
        $routes->post('update/(:num)', 'SakramenController::update/$1');
        $routes->post('delete/(:num)/(:num)', 'SakramenController::delete/$1/$2');
    });

    // Mutasi (Hanya Superadmin & Admin Lingkungan)
    $routes->group('mutasi', ['filter' => 'role:superadmin,admin_lingkungan'], static function ($routes) {
        $routes->get('/', 'MutasiController::index');
        $routes->get('search-nik', 'MutasiController::searchNik');
        $routes->post('klaim', 'MutasiController::klaim');
        $routes->post('approve/(:num)', 'MutasiController::approve/$1');
        $routes->post('reject/(:num)', 'MutasiController::reject/$1');
    });
});