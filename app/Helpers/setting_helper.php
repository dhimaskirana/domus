<?php

if (!function_exists('setting')) {
    /**
     * Mengambil nilai pengaturan dari tabel settings berdasarkan key.
     */
    function setting(string $key, ?string $default = null): ?string
    {
        static $settingsCache = null;

        if ($settingsCache === null) {
            $settingsCache = [];
            try {
                $db = \Config\Database::connect();
                if ($db->tableExists('settings')) {
                    $rows = $db->table('settings')->get()->getResultArray();
                    foreach ($rows as $row) {
                        $settingsCache[$row['key']] = $row['value'];
                    }
                }
            } catch (\Throwable $e) {
                return $default;
            }
        }

        if (array_key_exists($key, $settingsCache) && $settingsCache[$key] !== null && trim($settingsCache[$key]) !== '') {
            return $settingsCache[$key];
        }

        return $default;
    }
}