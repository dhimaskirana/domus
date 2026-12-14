<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class SettingsController extends BaseController
{
    private array $allowedKeys = [
        'nama_paroki',
        'keuskupan',
        'alamat_paroki',
        'kota_paroki',
        'nama_romo_paroki',
    ];

    public function index()
    {
        $db = \Config\Database::connect();
        $rows = $db->table('settings')->get()->getResultArray();

        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['key']] = $row['value'];
        }

        return view('settings/index', [
            'title'    => 'Pengaturan Paroki',
            'settings' => $settings,
        ]);
    }

    public function update()
    {
        $rules = [
            'nama_paroki'      => 'required|max_length[150]',
            'keuskupan'        => 'permit_empty|max_length[150]',
            'alamat_paroki'    => 'permit_empty|max_length[500]',
            'kota_paroki'      => 'permit_empty|max_length[100]',
            'nama_romo_paroki' => 'permit_empty|max_length[150]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $builder = $db->table('settings');
        $now = date('Y-m-d H:i:s');

        foreach ($this->allowedKeys as $key) {
            $value = trim((string) ($this->request->getPost($key) ?? ''));

            $exists = $builder->where('key', $key)->countAllResults();
            if ($exists > 0) {
                $db->table('settings')
                    ->where('key', $key)
                    ->update([
                        'value'      => $value,
                        'updated_at' => $now,
                    ]);
            } else {
                $db->table('settings')->insert([
                    'key'        => $key,
                    'value'      => $value,
                    'updated_at' => $now,
                ]);
            }
        }

        return redirect()->to('/settings')->with('success', 'Pengaturan paroki berhasil disimpan.');
    }

    public function importDummy()
    {
        $dummyPath = APPPATH . 'Database/dummy.sql';

        if (!file_exists($dummyPath)) {
            return redirect()->to('/settings')->with('error', 'File dummy.sql tidak ditemukan di app/Database/dummy.sql.');
        }

        $sql = file_get_contents($dummyPath);
        if ($sql === false || trim($sql) === '') {
            return redirect()->to('/settings')->with('error', 'File dummy.sql kosong atau tidak dapat dibaca.');
        }

        try {
            $db = \Config\Database::connect();

            // Bersihkan komentar SQL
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
            $statements = preg_split("/;(?=(?:[^'\"`]*(['\"`])[^'\"`]*\\1)*[^'\"`]*$)/", $cleanSql);

            $db->transException(true)->transStart();
            foreach ($statements as $statement) {
                $query = trim($statement);
                if ($query !== '') {
                    $db->query($query);
                }
            }
            $db->transComplete();

            return redirect()->to('/settings')->with('success', 'Data dummy berhasil diimpor (2 Wilayah, 4 Lingkungan, 8 Keluarga / 36 Jiwa).');
        } catch (\Throwable $e) {
            return redirect()->to('/settings')->with('error', 'Gagal mengimpor data dummy: ' . $e->getMessage());
        }
    }
}