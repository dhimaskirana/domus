<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6">
    <h4 class="text-xl font-bold text-primary m-0">Dashboard Summary</h4>
    <span class="text-slate-500 text-xs">
        Role Anda: <strong class="uppercase text-primary"><?= esc(session()->get('role')) ?></strong>
    </span>
</div>

<!-- Grid Kartu Statistik -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Total Umat -->
    <div class="bg-card rounded-xl shadow-xs border border-line p-4 flex items-center">
        <div class="w-12 h-12 rounded-xl bg-primary-soft text-primary flex items-center justify-center mr-4 shrink-0">
            <?= icon('users', 'w-6 h-6') ?>
        </div>
        <div>
            <div class="text-slate-500 text-xs font-medium">Total Umat</div>
            <div class="text-2xl font-bold text-slate-800 mt-0.5"><?= number_format($total_umat) ?></div>
        </div>
    </div>

    <!-- Total Wilayah -->
    <div class="bg-card rounded-xl shadow-xs border border-line p-4 flex items-center">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-success flex items-center justify-center mr-4 shrink-0">
            <?= icon('map-pin', 'w-6 h-6') ?>
        </div>
        <div>
            <div class="text-slate-500 text-xs font-medium">Total Wilayah</div>
            <div class="text-2xl font-bold text-slate-800 mt-0.5"><?= number_format($total_wilayah) ?></div>
        </div>
    </div>

    <!-- Total Lingkungan -->
    <div class="bg-card rounded-xl shadow-xs border border-line p-4 flex items-center">
        <div class="w-12 h-12 rounded-xl bg-amber-50 text-warning flex items-center justify-center mr-4 shrink-0">
            <?= icon('home', 'w-6 h-6') ?>
        </div>
        <div>
            <div class="text-slate-500 text-xs font-medium">Total Lingkungan</div>
            <div class="text-2xl font-bold text-slate-800 mt-0.5"><?= number_format($total_lingkungan) ?></div>
        </div>
    </div>

    <!-- Pencatatan Sakramen -->
    <div class="bg-card rounded-xl shadow-xs border border-line p-4 flex items-center">
        <div class="w-12 h-12 rounded-xl bg-accent-soft text-accent flex items-center justify-center mr-4 shrink-0">
            <?= icon('book', 'w-6 h-6') ?>
        </div>
        <div>
            <div class="text-slate-500 text-xs font-medium">Pencatatan Sakramen</div>
            <div class="text-2xl font-bold text-slate-800 mt-0.5"><?= number_format($total_sakramen) ?></div>
        </div>
    </div>
</div>

<!-- Welcome Card -->
<div class="bg-card rounded-xl shadow-xs border border-line p-6">
    <h5 class="text-base font-bold text-primary mb-2">Selamat Datang di Domus</h5>
    <p class="text-slate-600 text-sm leading-relaxed m-0">
        Sistem Informasi Data Umat Gereja berbasis CodeIgniter 4. Pilih menu di sebelah kiri untuk mulai mengelola data umat, sakramen, mutasi, maupun master data paroki.
    </p>
</div>
<?= $this->endSection() ?>