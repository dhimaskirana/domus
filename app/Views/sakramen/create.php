<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <h4 class="text-xl font-bold text-primary m-0">Catat Penerimaan Sakramen</h4>
    <a href="<?= base_url('sakramen') ?>" 
       class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-primary bg-card border border-line px-3.5 py-2 rounded-lg transition">
        <?= icon('arrow-left', 'w-4 h-4') ?>
        <span>Kembali</span>
    </a>
</div>

<?php if (session()->getFlashdata('errors')) : ?>
    <div class="bg-red-50 border border-red-200 text-danger px-4 py-3 rounded-lg mb-5 text-sm">
        <ul class="list-disc pl-5 space-y-1 m-0">
            <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                <li><?= esc($error) ?></li>
            <?php endforeach ?>
        </ul>
    </div>
<?php endif; ?>

<div class="bg-card rounded-xl shadow-xs border border-line p-5 sm:p-6">
    <form action="<?= base_url('sakramen/store') ?>" method="post" class="space-y-4">
        <?= csrf_field() ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Pilih Umat <span class="text-danger">*</span></label>
                <select name="umat_id" 
                        required
                        class="select-umat w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    <option value="">-- Cari Nama Umat / NIK --</option>
                    <?php foreach ($umat as $u) : ?>
                        <option value="<?= $u['id'] ?>" <?= old('umat_id') == $u['id'] ? 'selected' : '' ?>>
                            <?= esc($u['nama']) ?> (NIK: <?= esc($u['nik']) ?> - <?= esc($u['nama_lingkungan']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jenis Sakramen <span class="text-danger">*</span></label>
                <select name="jenis_sakramen" 
                        required
                        class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    <option value="">-- Pilih Jenis Sakramen --</option>
                    <option value="Baptis" <?= old('jenis_sakramen') == 'Baptis' ? 'selected' : '' ?>>Baptis</option>
                    <option value="Komuni Pertama" <?= old('jenis_sakramen') == 'Komuni Pertama' ? 'selected' : '' ?>>Komuni Pertama</option>
                    <option value="Krisma" <?= old('jenis_sakramen') == 'Krisma' ? 'selected' : '' ?>>Krisma (Penguatan)</option>
                    <option value="Perkawinan" <?= old('jenis_sakramen') == 'Perkawinan' ? 'selected' : '' ?>>Perkawinan</option>
                    <option value="Imamat" <?= old('jenis_sakramen') == 'Imamat' ? 'selected' : '' ?>>Imamat (Tahbisan)</option>
                    <option value="Pengurapan Orang Sakit" <?= old('jenis_sakramen') == 'Pengurapan Orang Sakit' ? 'selected' : '' ?>>Pengurapan Orang Sakit (Minyak Suci)</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Sakramen <span class="text-danger">*</span></label>
                <input type="date" 
                       name="tanggal" 
                       value="<?= old('tanggal') ?>" 
                       required
                       class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Gereja / Tempat Penerimaan</label>
                <input type="text" 
                       name="paroki" 
                       placeholder="misal: Paroki St. Maria" 
                       value="<?= old('paroki') ?>"
                       class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nomor Surat / Buku Registrasi</label>
                <input type="text" 
                       name="no_buku" 
                       placeholder="misal: Reg/BAP/2026/042" 
                       value="<?= old('no_buku') ?>"
                       class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Pastor Pelayan / Pembaptis</label>
                <input type="text" 
                       name="nama_pastor" 
                       placeholder="misal: RD. Yohanes" 
                       value="<?= old('nama_pastor') ?>"
                       class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Catatan / Keterangan Tambahan</label>
                <input type="text" 
                       name="keterangan" 
                       placeholder="misal: Wali Baptis: Bp. Antonius" 
                       value="<?= old('keterangan') ?>"
                       class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
            </div>
        </div>

        <div class="flex items-center justify-end gap-2 pt-4 border-t border-line">
            <a href="<?= base_url('sakramen') ?>" 
               class="px-4 py-2 text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                Batal
            </a>
            <button type="submit" 
                    class="px-5 py-2 text-sm font-semibold text-white bg-primary hover:bg-primary-hover rounded-lg shadow-xs transition cursor-pointer">
                Simpan Catatan Sakramen
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>