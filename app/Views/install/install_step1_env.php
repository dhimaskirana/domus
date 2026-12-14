<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalasi Domus - Langkah 1: Konfigurasi Database</title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
    <script defer src="<?= base_url('assets/js/alpine.min.js') ?>"></script>
</head>

<body class="bg-surface min-h-screen flex items-center justify-center p-4 sm:p-6 text-slate-800 antialiased">

    <div class="w-full max-w-xl bg-card border border-line rounded-xl shadow-[0_10px_25px_rgba(0,0,0,0.06)] p-6 sm:p-8">
        <!-- Header & Stepper -->
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-primary tracking-wide">Instalasi Domus</h1>
            <p class="text-slate-500 text-xs mt-1">Sistem Informasi Data Umat Gereja</p>

            <!-- Step Indicator -->
            <div class="flex items-center justify-center gap-2 mt-5 text-xs font-semibold">
                <span class="px-3 py-1 rounded-full bg-primary text-white">1. Konfigurasi Database</span>
                <span class="text-slate-400 inline-flex"><?= icon('chevron-right', 'w-4 h-4') ?></span>
                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-400">2. Akun Superadmin</span>
            </div>
        </div>

        <!-- Flashdata Error -->
        <?php if (session()->getFlashdata('error')) : ?>
            <div x-data="{ show: true }" x-show="show" x-transition
                 class="flex items-center justify-between bg-red-50 border border-red-200 text-danger px-3.5 py-2.5 rounded-lg mb-4 text-sm" role="alert">
                <span><?= session()->getFlashdata('error'); ?></span>
                <button @click="show = false" type="button" class="text-danger hover:text-red-900 ml-2 cursor-pointer">
                    <?= icon('x', 'w-3.5 h-3.5') ?>
                </button>
            </div>
        <?php endif; ?>

        <!-- Validation Errors -->
        <?php if (session()->getFlashdata('errors')) : ?>
            <div class="bg-red-50 border border-red-200 text-danger px-3.5 py-2.5 rounded-lg mb-4 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('install/save-env') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>

            <div>
                <label for="base_url" class="block text-sm font-semibold text-slate-700 mb-1.5">Base URL Aplikasi</label>
                <input type="url" 
                       id="base_url" 
                       name="base_url" 
                       value="<?= old('base_url', $detected_base_url ?? base_url()) ?>" 
                       placeholder="http://localhost/domus/" 
                       required
                       class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                <p class="text-xs text-slate-500 mt-1">Pastikan diakhiri dengan tanda garis miring (<code class="text-primary font-mono">/</code>).</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label for="db_host" class="block text-sm font-semibold text-slate-700 mb-1.5">Database Host</label>
                    <input type="text" 
                           id="db_host" 
                           name="db_host" 
                           value="<?= old('db_host', 'localhost') ?>" 
                           placeholder="localhost" 
                           required
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>

                <div>
                    <label for="db_port" class="block text-sm font-semibold text-slate-700 mb-1.5">Port</label>
                    <input type="number" 
                           id="db_port" 
                           name="db_port" 
                           value="<?= old('db_port', '3306') ?>" 
                           placeholder="3306" 
                           required
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
            </div>

            <div>
                <label for="db_name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Database</label>
                <input type="text" 
                       id="db_name" 
                       name="db_name" 
                       value="<?= old('db_name', 'domus_db') ?>" 
                       placeholder="domus_db" 
                       required
                       class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                <p class="text-xs text-slate-500 mt-1">Pastikan database kosong ini sudah dibuat di MySQL/MariaDB Anda.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="db_user" class="block text-sm font-semibold text-slate-700 mb-1.5">Database Username</label>
                    <input type="text" 
                           id="db_user" 
                           name="db_user" 
                           value="<?= old('db_user', 'root') ?>" 
                           placeholder="root" 
                           required
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>

                <div>
                    <label for="db_pass" class="block text-sm font-semibold text-slate-700 mb-1.5">Database Password</label>
                    <input type="password" 
                           id="db_pass" 
                           name="db_pass" 
                           value="<?= old('db_pass') ?>" 
                           placeholder="(Kosongkan jika tidak ada)"
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
            </div>

            <div class="pt-3">
                <button type="submit" 
                        class="w-full bg-primary hover:bg-primary-hover text-white font-semibold py-2.5 px-4 rounded-lg shadow-xs transition duration-150 flex items-center justify-center gap-2 cursor-pointer">
                    <span>Simpan & Lanjutkan</span>
                    <?= icon('arrow-right', 'w-4 h-4') ?>
                </button>
            </div>
        </form>
    </div>

</body>

</html>