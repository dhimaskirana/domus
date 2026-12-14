<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <h4 class="text-xl font-bold text-primary m-0 flex items-center gap-2">
        <?= icon('building', 'w-5 h-5') ?>
        <span>Pengaturan Paroki</span>
    </h4>
</div>

<div class="space-y-6 max-w-3xl">
    <!-- FORM IDENTITAS PAROKI -->
    <div class="bg-card rounded-xl shadow-xs border border-line p-5 sm:p-6">
        <p class="text-xs text-slate-500 mb-5">
            Informasi di bawah ini digunakan secara otomatis untuk kop surat dan bagian tanda tangan pada dokumen cetak Kartu Keluarga Katolik (KKK).
        </p>

        <form action="<?= base_url('settings/update') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="nama_paroki" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Nama Paroki <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           id="nama_paroki"
                           name="nama_paroki"
                           value="<?= old('nama_paroki', $settings['nama_paroki'] ?? '') ?>"
                           placeholder="Contoh: Paroki St. Maria Assumpta"
                           required
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>

                <div>
                    <label for="keuskupan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Keuskupan
                    </label>
                    <input type="text"
                           id="keuskupan"
                           name="keuskupan"
                           value="<?= old('keuskupan', $settings['keuskupan'] ?? '') ?>"
                           placeholder="Contoh: Keuskupan Agung Semarang"
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
            </div>

            <div>
                <label for="alamat_paroki" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Alamat Lengkap Sekretariat / Gereja Paroki
                </label>
                <textarea id="alamat_paroki"
                          name="alamat_paroki"
                          rows="2"
                          placeholder="Contoh: Jl. Babarsari No. 1, Caturtunggal, Depok, Sleman"
                          class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition"><?= old('alamat_paroki', $settings['alamat_paroki'] ?? '') ?></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="kota_paroki" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Kota / Kabupaten (Untuk Tanggal Cetak)
                    </label>
                    <input type="text"
                           id="kota_paroki"
                           name="kota_paroki"
                           value="<?= old('kota_paroki', $settings['kota_paroki'] ?? '') ?>"
                           placeholder="Contoh: Yogyakarta"
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>

                <div>
                    <label for="nama_romo_paroki" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Nama Romo / Pastor Kepala Paroki
                    </label>
                    <input type="text"
                           id="nama_romo_paroki"
                           name="nama_romo_paroki"
                           value="<?= old('nama_romo_paroki', $settings['nama_romo_paroki'] ?? '') ?>"
                           placeholder="Contoh: RD. Yohanes Pembaptis"
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
            </div>

            <div class="flex items-center justify-end pt-4 border-t border-line">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-primary hover:bg-primary-hover rounded-lg shadow-xs transition cursor-pointer">
                    <?= icon('save', 'w-4 h-4') ?>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </form>
    </div>

    <!-- IMPORT DATA DUMMY -->
    <div class="bg-card rounded-xl shadow-xs border border-line p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h6 class="text-sm font-bold text-slate-800 m-0 mb-1">Import Data Dummy (Simulasi)</h6>
                <p class="text-xs text-slate-500 m-0">
                    Mengisi database dengan contoh data awal: <strong>2 Wilayah</strong>, <strong>4 Lingkungan</strong>, dan <strong>8 Keluarga (36 Jiwa)</strong> beserta riwayat sakramen. Sekaligus menambahkan user admin lingkungan juga untuk uji coba.
                </p>
            </div>

            <form action="<?= base_url('settings/import-dummy') ?>"
                  method="post"
                  class="shrink-0"
                  onsubmit="return confirm('Impor data dummy wilayah, lingkungan, keluarga, dan sakramen ke database?')">
                <?= csrf_field() ?>
                <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-primary bg-primary-soft hover:bg-primary hover:text-white border border-blue-200 rounded-lg transition cursor-pointer">
                    <?= icon('plus', 'w-4 h-4') ?>
                    <span>Import Data Dummy</span>
                </button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>