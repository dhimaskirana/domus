<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class DashboardController extends BaseController {
    public function index() {
        $db = \Config\Database::connect();

        $role         = session()->get('role');
        $lingkunganId = session()->get('lingkungan_id');

        // Builder query sesuai role
        $umatBuilder = $db->table('umat')->where('is_deleted', 0);

        if ($role === 'admin_lingkungan' && $lingkunganId) {
            $umatBuilder->where('lingkungan_id', $lingkunganId);
        }

        $data = [
            'title'            => 'Dashboard',
            'total_umat'       => $umatBuilder->countAllResults(false),
            'total_wilayah'    => $db->table('wilayah')->countAllResults(),
            'total_lingkungan' => $db->table('lingkungan')->countAllResults(),
            'total_sakramen'   => $db->table('sakramen')->countAllResults(),
        ];

        return view('dashboard/index', $data);
    }
}
