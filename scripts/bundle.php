<?php

$rootPath = realpath(__DIR__ . '/..');
$releaseDir = $rootPath . '/releases';
if (!is_dir($releaseDir)) {
    mkdir($releaseDir, 0755, true);
}

$zipFileName = $releaseDir . '/domus-v1.0.0.zip';

// Opsional sebelum bundle:
// composer install --no-dev --optimize-autoloader

if (file_exists($zipFileName)) {
    unlink($zipFileName);
}

$zip = new ZipArchive();
if ($zip->open($zipFileName, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    exit("Gagal membuat file ZIP!\n");
}

$excludePatterns = [
    // 1. Sistem, IDE, & Kontrol Versi
    '/^\.git(\/|$)/',
    '/^\.github(\/|$)/',
    '/^\.vscode(\/|$)/',
    '/^\.idea(\/|$)/',
    '/^\.env$/',
    '/^\.env\.backup/',
    '/^\.editorconfig$/',
    '/^\.gitignore$/',
    '/^\.gitattributes$/',
    '/(^|\/)\.DS_Store$/',
    '/(^|\/)Thumbs\.db$/',

    // 2. Node.js & Build Tools (Wajib dikecualikan agar ukuran ZIP kecil)
    '/^node_modules(\/|$)/',
    '/^package\.json$/',
    '/^package-lock\.json$/',
    '/^pnpm-lock\.yaml$/',
    '/^yarn\.lock$/',
    '/^tailwind\.config\.js$/',
    '/^postcss\.config\.js$/',
    '/^vite\.config\.js$/',

    // 3. Testing, Script Internal, & Folder Rilis
    '/^builds(\/|$)/',
    '/^releases(\/|$)/',
    '/^scripts(\/|$)/',
    '/^tests(\/|$)/',
    '/^phpunit\.xml.*/',
    '/^\.phpunit\.cache(\/|$)/',
    '/\.zip$/',

    // 4. File Runtime Writable (Sisakan index.html & .gitkeep)
    '/^writable\/(cache|logs|session|debugbar|uploads)\/(?!(index\.html|\.gitkeep)$).*/',
];

$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($rootPath, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::LEAVES_ONLY
);

echo "Sedang mengemas paket rilis produksi Domus...\n";

$addedCount = 0;
foreach ($files as $file) {
    if ($file->isDir()) {
        continue;
    }

    $filePath = $file->getRealPath();
    $relativePath = str_replace('\\', '/', substr($filePath, strlen($rootPath) + 1));

    $skip = false;
    foreach ($excludePatterns as $pattern) {
        if (preg_match($pattern, $relativePath)) {
            $skip = true;
            break;
        }
    }

    if (!$skip) {
        // Bungkus di dalam folder root 'domus/' di dalam ZIP
        $zip->addFile($filePath, 'domus/' . $relativePath);
        $addedCount++;
    }
}

$zip->close();
$sizeMB = round(filesize($zipFileName) / (1024 * 1024), 2);
echo "Selesai! {$addedCount} file dikemas ke releases/" . basename($zipFileName) . " ({$sizeMB} MB)\n";