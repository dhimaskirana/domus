<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <h4 class="text-xl font-bold text-primary m-0 flex items-center gap-2">
        <?= icon('id-card', 'w-5 h-5') ?>
        <span>Daftar Kartu Keluarga (KKK)</span>
    </h4>
</div>

<!-- FILTER & PENCARIAN -->
<div class="bg-card rounded-xl shadow-xs border border-line p-4 mb-5">
    <form action="<?= base_url('umat/keluarga') ?>" method="get" class="flex flex-col md:flex-row items-stretch md:items-center gap-3">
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
                       placeholder="Cari Kepala Keluarga atau No. KK..."
                       class="w-full pl-9 pr-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
            </div>
            <button type="submit" 
                    class="px-4 py-2 text-sm font-semibold text-white bg-primary hover:bg-primary-hover rounded-lg transition cursor-pointer shrink-0">
                Cari
            </button>
            <?php if (!empty($keyword) || (!empty($selectedLingkungan) && $role !== 'admin_lingkungan')) : ?>
                <a href="<?= base_url('umat/keluarga') ?>" 
                   class="px-3.5 py-2 text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition shrink-0">
                    Reset
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- TABEL DAFTAR KK -->
<div class="bg-card rounded-xl shadow-xs border border-line overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50/80 border-b border-line text-slate-600 text-xs uppercase tracking-wider">
                    <th class="py-3.5 px-4 font-semibold w-12">#</th>
                    <th class="py-3.5 px-4 font-semibold">No. KK</th>
                    <th class="py-3.5 px-4 font-semibold">Kepala Keluarga</th>
                    <th class="py-3.5 px-4 font-semibold">Lingkungan & Wilayah</th>
                    <th class="py-3.5 px-4 font-semibold">Alamat</th>
                    <th class="py-3.5 px-4 font-semibold">Jumlah Anggota</th>
                    <th class="py-3.5 px-4 font-semibold text-right w-36">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                <?php if (empty($keluarga)) : ?>
                    <tr>
                        <td colspan="7" class="py-10 px-4 text-center text-slate-500 text-sm">
                            Data Kartu Keluarga tidak ditemukan.
                        </td>
                    </tr>
                <?php else : ?>
                    <?php $no = 1 + ($perPage * ($currentPage - 1)); ?>
                    <?php foreach ($keluarga as $row) : ?>
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-4 font-semibold text-slate-500"><?= $no++ ?></td>
                            <td class="py-3 px-4 font-bold text-primary whitespace-nowrap">
                                <?= esc($row['no_kk']) ?>
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-800">
                                <?= esc($row['nama_kepala']) ?>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-medium text-slate-800"><?= esc($row['nama_lingkungan']) ?></div>
                                <div class="text-xs text-slate-400"><?= esc($row['nama_wilayah']) ?></div>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">
                                <?= esc($row['alamat'] ?: '-') ?>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-primary-soft text-primary border border-blue-200">
                                    <?= esc($row['total_anggota']) ?> Jiwa
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="<?= base_url('umat/keluarga/detail/' . $row['no_kk']) ?>" 
                                       title="Lihat Anggota KK"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-primary hover:bg-primary-hover text-white transition">
                                        <?= icon('eye', 'w-3.5 h-3.5') ?>
                                        <span>Detail</span>
                                    </a>
                                    <a href="<?= base_url('umat/keluarga/cetak/' . $row['no_kk']) ?>" 
                                       target="_blank" 
                                       title="Cetak KKK"
                                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-surface text-slate-700 border border-line hover:bg-slate-200 transition">
                                        <?= icon('printer', 'w-4 h-4') ?>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (!empty($keluarga) && $totalFiltered > $perPage) : ?>
        <div class="px-5 py-3.5 border-t border-line bg-slate-50/40">
            <?= $pager->links('keluarga', 'tailwind_pagination') ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>