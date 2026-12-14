<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <h4 class="text-xl font-bold text-primary m-0 flex items-center gap-2">
        <?= icon('home', 'w-5 h-5') ?>
        <span>Kartu Keluarga No: <?= esc($no_kk) ?></span>
    </h4>
    <div class="flex items-center gap-2">
        <a href="<?= base_url('umat/keluarga/cetak/' . $no_kk) ?>" 
           target="_blank" 
           class="inline-flex items-center justify-center gap-1.5 bg-success hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-xs transition">
            <?= icon('printer', 'w-4 h-4') ?>
            <span>Cetak KKK</span>
        </a>
        <a href="<?= base_url('umat/keluarga') ?>" 
           class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-primary bg-card border border-line px-3.5 py-2 rounded-lg transition">
            <?= icon('arrow-left', 'w-4 h-4') ?>
            <span>Kembali</span>
        </a>
    </div>
</div>

<?php $head = $anggota[0]; ?>
<div class="bg-card rounded-xl shadow-xs border border-line p-5 sm:p-6 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
        <div class="space-y-2">
            <div class="flex">
                <span class="w-36 text-slate-500 shrink-0">No. KK</span>
                <span class="text-slate-800">: <strong><?= esc($no_kk) ?></strong></span>
            </div>
            <div class="flex">
                <span class="w-36 text-slate-500 shrink-0">Lingkungan</span>
                <span class="text-slate-800">: <?= esc($head['nama_lingkungan']) ?></span>
            </div>
            <div class="flex">
                <span class="w-36 text-slate-500 shrink-0">Wilayah</span>
                <span class="text-slate-800">: <?= esc($head['nama_wilayah']) ?></span>
            </div>
        </div>
        <div class="space-y-2">
            <div class="flex">
                <span class="w-36 text-slate-500 shrink-0">Alamat</span>
                <span class="text-slate-800">: <?= esc($head['alamat'] ?: '-') ?></span>
            </div>
            <div class="flex items-center">
                <span class="w-36 text-slate-500 shrink-0">Total Anggota</span>
                <span class="text-slate-800">: 
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-primary text-white">
                        <?= count($anggota) ?> Jiwa
                    </span>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="bg-card rounded-xl shadow-xs border border-line overflow-hidden">
    <div class="px-5 py-4 border-b border-line bg-slate-50/50">
        <h6 class="text-sm font-bold text-slate-800 m-0 flex items-center gap-2">
            <?= icon('users', 'w-4 h-4') ?>
            <span>Anggota Keluarga Terdaftar</span>
        </h6>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50/80 border-b border-line text-slate-600 text-xs uppercase tracking-wider">
                    <th class="py-3.5 px-4 font-semibold">NIK</th>
                    <th class="py-3.5 px-4 font-semibold">Nama Lengkap</th>
                    <th class="py-3.5 px-4 font-semibold">Hubungan</th>
                    <th class="py-3.5 px-4 font-semibold">L/P</th>
                    <th class="py-3.5 px-4 font-semibold">TTL</th>
                    <th class="py-3.5 px-4 font-semibold">Status Kawin</th>
                    <th class="py-3.5 px-4 font-semibold">Sakramen</th>
                    <th class="py-3.5 px-4 font-semibold text-right w-28">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                <?php foreach ($anggota as $u) : ?>
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-3 px-4 font-semibold text-slate-700 whitespace-nowrap"><?= esc($u['nik']) ?></td>
                        <td class="py-3 px-4 font-bold text-slate-800"><?= esc($u['nama']) ?></td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-surface text-slate-700 border border-line">
                                <?= esc($u['hubungan_keluarga'] ?: 'Anggota') ?>
                            </span>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap text-slate-700"><?= esc($u['jenis_kelamin']) ?></td>
                        <td class="py-3 px-4 text-xs text-slate-600 whitespace-nowrap">
                            <?= esc($u['tempat_lahir'] ?: '-') ?>, <?= $u['tanggal_lahir'] ? date('d-m-Y', strtotime($u['tanggal_lahir'])) : '-' ?>
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-600 whitespace-nowrap"><?= esc($u['status_perkawinan'] ?: '-') ?></td>
                        <td class="py-3 px-4">
                            <?php if (!empty($u['sakramen'])) : ?>
                                <div class="flex flex-wrap gap-1">
                                    <?php foreach ($u['sakramen'] as $s) : ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-success border border-emerald-200">
                                            <?= esc($s['jenis_sakramen']) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php else : ?>
                                <span class="text-slate-400 text-xs">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="<?= base_url('sakramen/kelola/' . $u['id']) ?>" 
                                   title="Kelola Sakramen"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-amber-50 text-warning hover:bg-warning hover:text-white transition">
                                    <?= icon('book', 'w-4 h-4') ?>
                                </a>
                                <a href="<?= base_url('umat/edit/' . $u['id']) ?>" 
                                   title="Edit Umat"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-primary-soft text-primary hover:bg-primary hover:text-white transition">
                                    <?= icon('pencil', 'w-4 h-4') ?>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>