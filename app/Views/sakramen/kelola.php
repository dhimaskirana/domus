<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <h4 class="text-xl font-bold text-primary m-0">Kelola Sakramen Umat</h4>
    <a href="<?= base_url('sakramen') ?>" 
       class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-primary bg-card border border-line px-3.5 py-2 rounded-lg transition">
        <?= icon('arrow-left', 'w-4 h-4') ?>
        <span>Cari Umat Lain</span>
    </a>
</div>

<!-- INFORMASI PROFIL UMAT -->
<div class="bg-card rounded-xl shadow-xs border border-line p-5 sm:p-6 mb-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h5 class="text-lg font-bold text-primary mb-1.5"><?= esc($umat['nama']) ?></h5>
            <p class="text-sm text-slate-600 mb-1.5 flex flex-wrap items-center gap-y-1">
                <span class="inline-flex items-center gap-1.5">
                    <span class="text-slate-400 inline-flex"><?= icon('id-card', 'w-4 h-4') ?></span> NIK: <strong class="text-slate-800"><?= esc($umat['nik']) ?></strong>
                </span>
                <span class="mx-2.5 text-slate-300">|</span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="text-slate-400 inline-flex"><?= icon('map-pin', 'w-4 h-4') ?></span> <?= esc($umat['nama_lingkungan']) ?> (<?= esc($umat['nama_wilayah']) ?>)
                </span>
            </p>
            <p class="text-xs text-slate-500 m-0">
                Tempat, Tgl Lahir: <?= esc($umat['tempat_lahir'] ?? '-') ?>, <?= $umat['tanggal_lahir'] ? date('d-m-Y', strtotime($umat['tanggal_lahir'])) : '-' ?>
            </p>
        </div>
        <div class="shrink-0">
            <span class="inline-flex items-center px-3.5 py-1.5 rounded-lg bg-surface border border-line text-sm font-semibold text-slate-700">
                <?= esc($umat['jenis_kelamin']) ?>
            </span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- KOLOM KIRI: DAFTAR SAKRAMEN YANG SUDAH DITERIMA -->
    <div class="lg:col-span-7 bg-card rounded-xl shadow-xs border border-line overflow-hidden">
        <div class="px-5 py-4 border-b border-line bg-slate-50/50">
            <h6 class="text-sm font-bold text-slate-800 m-0 flex items-center gap-2">
                <span class="text-success inline-flex"><?= icon('check-circle', 'w-4 h-4') ?></span>
                <span>Riwayat Sakramen Diterima</span>
            </h6>
        </div>
        <div class="p-5">
            <?php if (empty($riwayatSakramen)) : ?>
                <div class="text-center py-10 text-slate-400">
                    <span class="inline-flex mb-2"><?= icon('book', 'w-9 h-9') ?></span>
                    <p class="text-sm m-0">Belum ada catatan sakramen untuk umat ini.</p>
                </div>
            <?php else : ?>
                <div class="divide-y divide-line">
                    <?php foreach ($riwayatSakramen as $s) : ?>
                        <div class="py-4 first:pt-0 last:pb-0">
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-primary text-white">
                                    <?= esc($s['jenis_sakramen']) ?>
                                </span>
                                <form action="<?= base_url('sakramen/delete/' . $s['id'] . '/' . $umat['id']) ?>" 
                                      method="post" 
                                      class="inline" 
                                      onsubmit="return confirm('Hapus catatan sakramen ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" 
                                            title="Hapus"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-danger hover:bg-red-50 transition cursor-pointer">
                                        <?= icon('trash', 'w-4 h-4') ?>
                                    </button>
                                </form>
                            </div>
                            <div class="text-xs text-slate-600 mb-1 flex items-center gap-1.5">
                                <span class="text-slate-400 inline-flex"><?= icon('calendar', 'w-3.5 h-3.5') ?></span> Tanggal: <strong class="text-slate-800"><?= date('d-m-Y', strtotime($s['tanggal'])) ?></strong>
                            </div>
                            <div class="text-xs text-slate-600 mb-1 flex items-center gap-1.5">
                                <span class="text-slate-400 inline-flex"><?= icon('building', 'w-3.5 h-3.5') ?></span> Tempat: <?= esc($s['paroki'] ?: '-') ?>
                            </div>
                            <div class="text-xs text-slate-600 mb-1 flex items-center flex-wrap gap-1.5">
                                <span class="text-slate-400 inline-flex"><?= icon('user', 'w-3.5 h-3.5') ?></span> Pastor: <?= esc($s['nama_pastor'] ?: '-') ?> 
                                <span class="mx-1 text-slate-300">|</span> 
                                No. Surat: <span class="font-mono text-slate-700"><?= esc($s['no_buku'] ?: '-') ?></span>
                            </div>
                            <?php if (!empty($s['keterangan'])) : ?>
                                <p class="text-xs text-slate-500 italic mt-1.5 mb-0">Ket: <?= esc($s['keterangan']) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- KOLOM KANAN: FORM INPUT SAKRAMEN BARU -->
    <div class="lg:col-span-5 bg-card rounded-xl shadow-xs border border-line overflow-hidden">
        <div class="px-5 py-4 border-b border-line bg-slate-50/50">
            <h6 class="text-sm font-bold text-slate-800 m-0 flex items-center gap-2">
                <span class="text-primary inline-flex"><?= icon('plus', 'w-4 h-4') ?></span>
                <span>Tambah Sakramen Baru</span>
            </h6>
        </div>
        <div class="p-5 sm:p-6">
            <form action="<?= base_url('sakramen/store') ?>" method="post" class="space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="umat_id" value="<?= $umat['id'] ?>">

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jenis Sakramen <span class="text-danger">*</span></label>
                    <select name="jenis_sakramen" 
                            required
                            class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                        <option value="">-- Pilih Jenis --</option>
                        <option value="Baptis">Baptis</option>
                        <option value="Komuni Pertama">Komuni Pertama</option>
                        <option value="Krisma">Krisma (Penguatan)</option>
                        <option value="Perkawinan">Perkawinan</option>
                        <option value="Imamat">Imamat (Tahbisan)</option>
                        <option value="Pengurapan Orang Sakit">Pengurapan Orang Sakit</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Penerimaan <span class="text-danger">*</span></label>
                    <input type="date" 
                           name="tanggal" 
                           required
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Gereja / Tempat</label>
                    <input type="text" 
                           name="paroki" 
                           placeholder="misal: Paroki St. Maria"
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">No. Buku / Registrasi</label>
                    <input type="text" 
                           name="no_buku" 
                           placeholder="misal: Reg/BAP/2026/042"
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Pastor Pelayan</label>
                    <input type="text" 
                           name="nama_pastor" 
                           placeholder="misal: RD. Yohanes"
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Catatan / Keterangan</label>
                    <input type="text" 
                           name="keterangan" 
                           placeholder="misal: Wali Baptis..."
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>

                <div class="pt-2">
                    <button type="submit" 
                            class="w-full bg-primary hover:bg-primary-hover text-white text-sm font-semibold py-2.5 px-4 rounded-lg shadow-xs transition flex items-center justify-center gap-2 cursor-pointer">
                        <?= icon('save', 'w-4 h-4') ?>
                        <span>Simpan Sakramen</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>