<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard') ?> - Domus</title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>">

    <!-- Tailwind CSS (Hasil Build CLI) -->
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">

    <!-- Alpine.js untuk interaktivitas Dropdown, Sidebar Mobile, Collapse & Alert -->
    <script defer src="<?= base_url('assets/js/alpine.min.js') ?>"></script>
</head>

<body class="bg-[#f4f6f9] min-h-screen text-slate-800 antialiased" x-data="{ sidebarOpen: false }">

    <div class="flex min-h-screen">
        <!-- Backdrop Sidebar Mobile -->
        <div x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-20 bg-black/50 md:hidden"
            style="display: none;"></div>

        <!-- Sidebar Navigation -->
        <?= $this->include('partials/sidebar') ?>

        <!-- Main Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Navbar -->
            <header class="bg-white shadow-xs border-b border-slate-200/80 px-4 md:px-6 py-3 flex items-center justify-between sticky top-0 z-10">
                <div class="flex items-center gap-3">
                    <!-- Tombol Hamburger untuk Layar Mobile -->
                    <button @click="sidebarOpen = !sidebarOpen"
                        type="button"
                        class="md:hidden p-1.5 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none">
                        <?= icon('menu', 'w-6 h-6') ?>
                    </button>
                    <span class="font-bold text-slate-600 text-sm md:text-base tracking-tight">
                        Sistem Informasi Data Umat Gereja
                    </span>
                </div>

                <!-- User Dropdown -->
                <div class="relative" x-data="{ userMenuOpen: false }">
                    <button @click="userMenuOpen = !userMenuOpen"
                        @click.outside="userMenuOpen = false"
                        type="button"
                        class="flex items-center gap-1.5 text-sm font-semibold text-slate-700 hover:text-slate-900 py-1.5 px-2.5 rounded-lg hover:bg-slate-100 transition">
                        <span class="text-[#1a365d] inline-flex"><?= icon('user', 'w-4 h-4') ?></span>
                        <span><?= esc(session()->get('username')) ?></span>
                        <span class="hidden sm:inline text-xs font-normal text-slate-500">(<?= esc(session()->get('role')) ?>)</span>
                        <span class="text-slate-400 transition-transform duration-200 inline-flex" :class="userMenuOpen ? 'rotate-180' : ''">
                            <?= icon('chevron-down', 'w-3.5 h-3.5') ?>
                        </span>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="userMenuOpen"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-slate-100 py-1 z-30"
                        style="display: none;">
                        <a href="<?= base_url('logout') ?>"
                            class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                            <?= icon('log-out', 'w-4 h-4') ?> Logout
                        </a>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-5 md:p-6">
                <!-- Flashdata Success -->
                <?php if (session()->getFlashdata('success')) : ?>
                    <div x-data="{ show: true }" x-show="show" x-transition
                        class="flex items-center justify-between bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg mb-5 text-sm" role="alert">
                        <div class="flex items-center gap-2">
                            <span class="text-emerald-600 inline-flex"><?= icon('check-circle', 'w-4 h-4') ?></span>
                            <span><?= session()->getFlashdata('success') ?></span>
                        </div>
                        <button @click="show = false" type="button" class="text-emerald-600 hover:text-emerald-900">
                            <?= icon('x', 'w-4 h-4') ?>
                        </button>
                    </div>
                <?php endif; ?>

                <!-- Flashdata Error -->
                <?php if (session()->getFlashdata('error')) : ?>
                    <div x-data="{ show: true }" x-show="show" x-transition
                        class="flex items-center justify-between bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-5 text-sm" role="alert">
                        <div class="flex items-center gap-2">
                            <span class="text-red-600 inline-flex"><?= icon('x-circle', 'w-4 h-4') ?></span>
                            <span><?= session()->getFlashdata('error') ?></span>
                        </div>
                        <button @click="show = false" type="button" class="text-red-600 hover:text-red-900">
                            <?= icon('x', 'w-4 h-4') ?>
                        </button>
                    </div>
                <?php endif; ?>

                <!-- Flashdata Validation Errors -->
                <?php if (session()->getFlashdata('errors')) : ?>
                    <div x-data="{ show: true }" x-show="show" x-transition
                        class="flex items-start justify-between bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-5 text-sm" role="alert">
                        <ul class="list-disc pl-5 space-y-1">
                            <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach ?>
                        </ul>
                        <button @click="show = false" type="button" class="text-red-600 hover:text-red-900 ml-4">
                            <?= icon('x', 'w-4 h-4') ?>
                        </button>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>

</body>

</html>