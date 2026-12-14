<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <h4 class="text-xl font-bold text-primary m-0">Data Umat Paroki</h4>
    <?php if (session()->get('role') !== 'admin_sekretariat') : ?>
        <a href="<?= base_url('umat/create') ?>" 
           class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-xs transition">
            <?= icon('user-plus', 'w-4 h-4') ?>
            <span>Tambah Umat Baru</span>
        </a>
    <?php endif; ?>
</div>

<!-- FILTER & PENCARIAN -->
<div class="bg-card rounded-xl shadow-xs border border-line p-4 mb-5">
    <form action="<?= base_url('umat') ?>" method="get" class="flex flex-col md:flex-row items-stretch md:items-center gap-3">
        <?php if ($role !== 'admin_lingkungan') : ?>
            <div class="w-full md:w-72">
                <select name="lingkungan_id" 
                        onchange="this.form.submit()"
                        class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    <option value="">-- Semua Lingkungan --</option>
                    <?php foreach ($lingkungan as $l) : ?>
                        <option value="<?= $l['id'] ?>" <?= (string) $selectedLingkungan === (string) $l['id'] ? 'selected' : '' ?>>
                            <?= esc($l['nama_lingkungan']) ?> (<?= esc($l['nama_wilayah']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>

        <div class="flex-1 flex items-center gap-2">
            <div class="relative flex-1">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 inline-flex pointer-events-none"><?= icon('search', 'w-4 h-4') ?></span>
                <input type="text" 
                       name="keyword" 
                       value="<?= esc($keyword ?? '') ?>" 
                       placeholder="Cari Nama, NIK, atau No. KK..."
                       class="w-full pl-9 pr-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
            </div>
            <button type="submit" 
                    class="px-4 py-2 text-sm font-semibold text-white bg-primary hover:bg-primary-hover rounded-lg transition cursor-pointer shrink-0">
                Cari
            </button>
            <?php if (!empty($keyword) || (!empty($selectedLingkungan) && $role !== 'admin_lingkungan')) : ?>
                <a href="<?= base_url('umat') ?>" 
                   class="px-3.5 py-2 text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition shrink-0">
                    Reset
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- TABEL DATA UMAT -->
<div class="bg-card rounded-xl shadow-xs border border-line overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50/80 border-b border-line text-slate-600 text-xs uppercase tracking-wider">
                    <th class="py-3.5 px-4 font-semibold w-12">#</th>
                    <th class="py-3.5 px-4 font-semibold">NIK / No. KK</th>
                    <th class="py-3.5 px-4 font-semibold">Nama Lengkap</th>
                    <th class="py-3.5 px-4 font-semibold">L/P</th>
                    <th class="py-3.5 px-4 font-semibold">Lingkungan & Wilayah</th>
                    <th class="py-3.5 px-4 font-semibold">No. HP</th>
                    <th class="py-3.5 px-4 font-semibold text-right w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                <?php if (empty($umat)) : ?>
                    <tr>
                        <td colspan="7" class="py-10 px-4 text-center text-slate-500 text-sm">
                            Data umat tidak ditemukan.
                        </td>
                    </tr>
                <?php else : ?>
                    <?php
                    $currentPage = $pager->getCurrentPage('umat');
                    $perPage     = $pager->getPerPage('umat');
                    $no          = 1 + ($perPage * ($currentPage - 1));
                    ?>
                    <?php foreach ($umat as $row) : ?>
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-4 font-semibold text-slate-500"><?= $no++ ?></td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="font-semibold text-slate-800"><?= esc($row['nik']) ?></div>
                                <div class="text-xs text-slate-400">KK: <?= esc($row['no_kk'] ?: '-') ?></div>
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-800">
                                <?= esc($row['nama']) ?>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-surface text-slate-700 border border-line">
                                    <?= esc($row['jenis_kelamin'] ?? '-') ?>
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-medium text-slate-800"><?= esc($row['nama_lingkungan'] ?? '-') ?></div>
                                <div class="text-xs text-slate-400"><?= esc($row['nama_wilayah'] ?? '-') ?></div>
                            </td>
                            <td class="py-3 px-4 text-slate-600 whitespace-nowrap">
                                <?= esc($row['no_hp'] ?: '-') ?>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <?php if ($role === 'admin_sekretariat' || $role === 'superadmin') : ?>
                                        <a href="<?= base_url('sakramen/kelola/' . $row['id']) ?>" 
                                           title="Kelola Sakramen"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-amber-50 text-warning hover:bg-warning hover:text-white transition">
                                            <?= icon('book', 'w-4 h-4') ?>
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($role === 'admin_lingkungan' || $role === 'superadmin') : ?>
                                        <a href="<?= base_url('umat/edit/' . $row['id']) ?>" 
                                           title="Edit Data Umat"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-primary-soft text-primary hover:bg-primary hover:text-white transition">
                                            <?= icon('pencil', 'w-4 h-4') ?>
                                        </a>

                                        <form action="<?= base_url('umat/delete/' . $row['id']) ?>" 
                                              method="post" 
                                              class="inline" 
                                              onsubmit="return confirm('Apakah Anda yakin menghapus data ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" 
                                                    title="Hapus Data Umat"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-50 text-danger hover:bg-danger hover:text-white transition cursor-pointer">
                                                <?= icon('trash', 'w-4 h-4') ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (!empty($umat) && $pager->getPageCount('umat') > 1) : ?>
        <div class="px-5 py-3.5 border-t border-line bg-slate-50/40">
            <?= $pager->links('umat', 'tailwind_pagination') ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>