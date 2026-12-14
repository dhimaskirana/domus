<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-30 w-64 bg-[#1a365d] text-white flex flex-col transition-transform duration-200 ease-in-out md:static md:translate-x-0 shrink-0">

    <!-- Brand Header -->
    <div class="h-14 flex items-center justify-between px-4 border-b border-white/15">
        <span class="text-xl font-bold tracking-wider mx-auto md:mx-0">Domus</span>
        <button @click="sidebarOpen = false" type="button" class="md:hidden text-white/70 hover:text-white cursor-pointer">
            <?= icon('x', 'w-5 h-5') ?>
        </button>
    </div>

    <!-- Navigation Links -->
    <div class="flex-1 overflow-y-auto p-4">
        <div class="text-xs font-semibold uppercase tracking-wider text-white/50 mb-3 px-2">
            Menu Utama
        </div>

        <ul class="space-y-1">
            <!-- DASHBOARD (Semua Role) -->
            <li>
                <a href="<?= base_url('/') ?>"
                    class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?= (url_is('/')) ? 'bg-white/15 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' ?>">
                    <?= icon('dashboard', 'w-5 h-5') ?>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- KELOLA UMAT DROPDOWN -->
            <li x-data="{ openUmat: <?= url_is('umat*') ? 'true' : 'false' ?> }">
                <button @click="openUmat = !openUmat"
                    type="button"
                    class="w-full flex items-center justify-between px-3 py-2.5 text-sm rounded-lg transition cursor-pointer <?= url_is('umat*') ? 'text-white font-medium bg-white/5' : 'text-white/80 hover:bg-white/10 hover:text-white' ?>">
                    <div class="flex items-center gap-3">
                        <?= icon('users', 'w-5 h-5') ?>
                        <span>Kelola Umat</span>
                    </div>
                    <span class="transition-transform duration-200 inline-flex" :class="openUmat ? 'rotate-180' : ''">
                        <?= icon('chevron-down', 'w-4 h-4') ?>
                    </span>
                </button>

                <!-- Submenu Umat -->
                <div x-show="openUmat"
                    x-transition
                    class="mt-1 pl-4 space-y-1"
                    style="<?= url_is('umat*') ? '' : 'display: none;' ?>">
                    <a href="<?= base_url('umat') ?>"
                        class="flex items-center gap-2.5 px-3 py-2 text-sm rounded-lg transition <?= (url_is('umat') && !url_is('umat/keluarga*')) ? 'bg-white/15 text-white font-semibold' : 'text-white/60 hover:text-white hover:bg-white/5' ?>">
                        <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>
                        <span>Semua Data Umat</span>
                    </a>
                    <a href="<?= base_url('umat/keluarga') ?>"
                        class="flex items-center gap-2.5 px-3 py-2 text-sm rounded-lg transition <?= url_is('umat/keluarga*') ? 'bg-white/15 text-white font-semibold' : 'text-white/60 hover:text-white hover:bg-white/5' ?>">
                        <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>
                        <span>Daftar Keluarga (KKK)</span>
                    </a>
                </div>
            </li>

            <!-- SAKRAMEN (Superadmin & Admin Sekretariat) -->
            <?php if (in_array(session()->get('role'), ['superadmin', 'admin_sekretariat'])) : ?>
                <li>
                    <a href="<?= base_url('sakramen') ?>"
                        class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?= (url_is('sakramen*')) ? 'bg-white/15 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' ?>">
                        <?= icon('book', 'w-5 h-5') ?>
                        <span>Data Sakramen</span>
                    </a>
                </li>
            <?php endif; ?>

            <!-- MUTASI UMAT (Superadmin & Admin Lingkungan) -->
            <?php if (in_array(session()->get('role'), ['superadmin', 'admin_lingkungan'])) : ?>
                <li>
                    <a href="<?= base_url('mutasi') ?>"
                        class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?= (url_is('mutasi*')) ? 'bg-white/15 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' ?>">
                        <?= icon('arrow-left-right', 'w-5 h-5') ?>
                        <span>Mutasi Umat</span>
                    </a>
                </li>
            <?php endif; ?>

            <!-- MASTER WILAYAH / LINGKUNGAN (Hanya Superadmin) -->
            <?php if (session()->get('role') === 'superadmin') : ?>
                <li>
                    <a href="<?= base_url('wilayah') ?>"
                        class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?= (url_is('wilayah*')) ? 'bg-white/15 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' ?>">
                        <?= icon('map-pin', 'w-5 h-5') ?>
                        <span>Wilayah & Lingkungan</span>
                    </a>
                </li>
            <?php endif; ?>

            <!-- MANAJEMEN USER (Hanya Superadmin) -->
            <?php if (session()->get('role') === 'superadmin') : ?>
                <li>
                    <a href="<?= base_url('users') ?>"
                        class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?= (url_is('users*')) ? 'bg-white/15 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' ?>">
                        <?= icon('shield', 'w-5 h-5') ?>
                        <span>Manajemen User</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('settings') ?>"
                        class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm font-medium transition <?= str_starts_with(uri_string(), 'settings') ? 'bg-white/15 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' ?>">
                        <?= icon('building', 'w-4 h-4') ?>
                        <span>Pengaturan Paroki</span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</aside>