<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalasi Domus - Langkah 2: Buat Akun Superadmin</title>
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
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 text-success border border-emerald-200">
                    <?= icon('check-circle', 'w-3.5 h-3.5') ?>
                    <span>1. Database Siap</span>
                </span>
                <span class="text-slate-400 inline-flex"><?= icon('chevron-right', 'w-4 h-4') ?></span>
                <span class="px-3 py-1 rounded-full bg-primary text-white">2. Akun Superadmin</span>
            </div>
        </div>

        <!-- Flashdata Success -->
        <?php if (session()->getFlashdata('success')) : ?>
            <div x-data="{ show: true }" x-show="show" x-transition
                 class="flex items-center justify-between bg-emerald-50 border border-emerald-200 text-success px-3.5 py-2.5 rounded-lg mb-4 text-sm" role="alert">
                <span><?= session()->getFlashdata('success'); ?></span>
                <button @click="show = false" type="button" class="text-success hover:text-emerald-900 ml-2 cursor-pointer">
                    <?= icon('x', 'w-3.5 h-3.5') ?>
                </button>
            </div>
        <?php endif; ?>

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

        <form action="<?= site_url('install/save-admin') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="username" class="block text-sm font-semibold text-slate-700 mb-1.5">Username</label>
                    <input type="text" 
                           id="username" 
                           name="username" 
                           value="<?= old('username') ?>" 
                           placeholder="admin" 
                           required
                           autofocus
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="<?= old('email') ?>" 
                           placeholder="admin@paroki.org" 
                           required
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           placeholder="Minimal 6 karakter" 
                           required
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>

                <div>
                    <label for="confirm_password" class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi Password</label>
                    <input type="password" 
                           id="confirm_password" 
                           name="confirm_password" 
                           placeholder="Ulangi password" 
                           required
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
            </div>

            <div class="pt-3">
                <button type="submit" 
                        class="w-full bg-primary hover:bg-primary-hover text-white font-semibold py-2.5 px-4 rounded-lg shadow-xs transition duration-150 flex items-center justify-center gap-2 cursor-pointer">
                    <?= icon('check-circle', 'w-4 h-4') ?>
                    <span>Selesaikan Instalasi</span>
                </button>
            </div>
        </form>
    </div>

</body>

</html>