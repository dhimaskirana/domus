<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div x-data="{
        addWilayahModal: false,
        editWilayahModal: false,
        editWilayahId: '',
        editWilayahNama: '',
        addLingkunganModal: false,
        editLingkunganModal: false,
        editLingkunganId: '',
        editLingkunganNama: '',
        editLingkunganWilayahId: '',
        openEditWilayah(id, nama) {
            this.editWilayahId = id;
            this.editWilayahNama = nama;
            this.editWilayahModal = true;
        },
        openEditLingkungan(id, nama, wilayahId) {
            this.editLingkunganId = id;
            this.editLingkunganNama = nama;
            this.editLingkunganWilayahId = wilayahId;
            this.editLingkunganModal = true;
        }
     }">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <h4 class="text-xl font-bold text-primary m-0">Master Wilayah & Lingkungan</h4>
        <div class="flex flex-wrap items-center gap-2">
            <button @click="addWilayahModal = true" 
                    type="button" 
                    class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-primary bg-card hover:bg-primary-soft border border-primary px-4 py-2 rounded-lg transition cursor-pointer">
                <?= icon('map-pin', 'w-4 h-4') ?>
                <span>Tambah Wilayah</span>
            </button>
            <button @click="addLingkunganModal = true" 
                    type="button" 
                    class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-white bg-primary hover:bg-primary-hover px-4 py-2 rounded-lg shadow-xs transition cursor-pointer">
                <?= icon('plus', 'w-4 h-4') ?>
                <span>Tambah Lingkungan</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- TABEL 1: DAFTAR WILAYAH -->
        <div class="lg:col-span-5 bg-card rounded-xl shadow-xs border border-line overflow-hidden">
            <div class="px-5 py-4 border-b border-line bg-slate-50/50">
                <h6 class="text-sm font-bold text-slate-800 m-0 flex items-center gap-2">
                    <span class="text-primary inline-flex"><?= icon('map-pin', 'w-4 h-4') ?></span>
                    <span>Daftar Wilayah Paroki</span>
                </h6>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-line text-slate-600 text-xs uppercase tracking-wider">
                            <th class="py-3 px-4 font-semibold w-12">#</th>
                            <th class="py-3 px-4 font-semibold">Nama Wilayah</th>
                            <th class="py-3 px-4 font-semibold text-right w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        <?php if (empty($wilayah)) : ?>
                            <tr>
                                <td colspan="3" class="py-6 px-4 text-center text-slate-500 text-sm">Belum ada wilayah.</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($wilayah as $idx => $w) : ?>
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3 px-4 font-bold text-slate-600"><?= $idx + 1 ?></td>
                                    <td class="py-3 px-4 font-semibold text-slate-800"><?= esc($w['nama_wilayah']) ?></td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button"
                                                    @click="openEditWilayah('<?= $w['id'] ?>', '<?= esc($w['nama_wilayah'], 'js') ?>')"
                                                    title="Edit Wilayah"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-primary-soft text-primary hover:bg-primary hover:text-white transition cursor-pointer">
                                                <?= icon('pencil', 'w-4 h-4') ?>
                                            </button>
                                            <form action="<?= base_url('wilayah/delete/' . $w['id']) ?>" 
                                                  method="post" 
                                                  class="inline" 
                                                  onsubmit="return confirm('Hapus wilayah ini?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" 
                                                        title="Hapus Wilayah"
                                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-50 text-danger hover:bg-danger hover:text-white transition cursor-pointer">
                                                    <?= icon('trash', 'w-4 h-4') ?>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TABEL 2: DAFTAR LINGKUNGAN -->
        <div class="lg:col-span-7 bg-card rounded-xl shadow-xs border border-line overflow-hidden">
            <div class="px-5 py-4 border-b border-line bg-slate-50/50">
                <h6 class="text-sm font-bold text-slate-800 m-0 flex items-center gap-2">
                    <span class="text-primary inline-flex"><?= icon('home', 'w-4 h-4') ?></span>
                    <span>Daftar Lingkungan Paroki</span>
                </h6>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-line text-slate-600 text-xs uppercase tracking-wider">
                            <th class="py-3 px-4 font-semibold w-12">#</th>
                            <th class="py-3 px-4 font-semibold">Lingkungan</th>
                            <th class="py-3 px-4 font-semibold">Wilayah</th>
                            <th class="py-3 px-4 font-semibold text-right w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        <?php if (empty($lingkungan)) : ?>
                            <tr>
                                <td colspan="4" class="py-6 px-4 text-center text-slate-500 text-sm">Belum ada lingkungan.</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($lingkungan as $idx => $l) : ?>
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3 px-4 font-bold text-slate-600"><?= $idx + 1 ?></td>
                                    <td class="py-3 px-4 font-semibold text-slate-800"><?= esc($l['nama_lingkungan']) ?></td>
                                    <td class="py-3 px-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-primary-soft text-primary border border-blue-200">
                                            <?= esc($l['nama_wilayah']) ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button"
                                                    @click="openEditLingkungan('<?= $l['id'] ?>', '<?= esc($l['nama_lingkungan'], 'js') ?>', '<?= $l['wilayah_id'] ?>')"
                                                    title="Edit Lingkungan"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-primary-soft text-primary hover:bg-primary hover:text-white transition cursor-pointer">
                                                <?= icon('pencil', 'w-4 h-4') ?>
                                            </button>
                                            <a href="<?= base_url('wilayah/lingkungan/delete/' . $l['id']) ?>" 
                                               onclick="return confirm('Hapus lingkungan ini?')"
                                               title="Hapus Lingkungan"
                                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-50 text-danger hover:bg-danger hover:text-white transition">
                                                <?= icon('trash', 'w-4 h-4') ?>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 1. MODAL TAMBAH WILAYAH -->
    <div x-show="addWilayahModal" 
         x-transition.opacity
         class="fixed inset-0 z-40 flex items-center justify-center bg-black/50 p-4"
         style="display: none;">
        <div @click.outside="addWilayahModal = false"
             class="bg-card border border-line rounded-xl shadow-xl w-full max-w-md overflow-hidden">
            <form action="<?= base_url('wilayah/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="flex items-center justify-between px-6 py-4 border-b border-line">
                    <h5 class="text-base font-bold text-primary m-0">Tambah Wilayah Baru</h5>
                    <button @click="addWilayahModal = false" type="button" class="text-slate-400 hover:text-slate-700 cursor-pointer">
                        <?= icon('x', 'w-4 h-4') ?>
                    </button>
                </div>
                <div class="p-6">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Wilayah <span class="text-danger">*</span></label>
                    <input type="text" 
                           name="nama_wilayah" 
                           placeholder="misal: Wilayah St. Yohanes" 
                           required
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
                <div class="flex items-center justify-end gap-2 px-6 py-3.5 bg-slate-50 border-t border-line">
                    <button @click="addWilayahModal = false" 
                            type="button" 
                            class="px-4 py-2 text-sm font-semibold text-slate-600 bg-white border border-line hover:bg-slate-100 rounded-lg transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 text-sm font-semibold text-white bg-primary hover:bg-primary-hover rounded-lg shadow-xs transition cursor-pointer">
                        Simpan Wilayah
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 2. MODAL EDIT WILAYAH (DYNAMIC) -->
    <div x-show="editWilayahModal" 
         x-transition.opacity
         class="fixed inset-0 z-40 flex items-center justify-center bg-black/50 p-4"
         style="display: none;">
        <div @click.outside="editWilayahModal = false"
             class="bg-card border border-line rounded-xl shadow-xl w-full max-w-md overflow-hidden">
            <form :action="'<?= base_url('wilayah/update') ?>/' + editWilayahId" method="post">
                <?= csrf_field() ?>
                <div class="flex items-center justify-between px-6 py-4 border-b border-line">
                    <h5 class="text-base font-bold text-primary m-0">Edit Data Wilayah</h5>
                    <button @click="editWilayahModal = false" type="button" class="text-slate-400 hover:text-slate-700 cursor-pointer">
                        <?= icon('x', 'w-4 h-4') ?>
                    </button>
                </div>
                <div class="p-6">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Wilayah <span class="text-danger">*</span></label>
                    <input type="text" 
                           name="nama_wilayah" 
                           x-model="editWilayahNama" 
                           required
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
                <div class="flex items-center justify-end gap-2 px-6 py-3.5 bg-slate-50 border-t border-line">
                    <button @click="editWilayahModal = false" 
                            type="button" 
                            class="px-4 py-2 text-sm font-semibold text-slate-600 bg-white border border-line hover:bg-slate-100 rounded-lg transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 text-sm font-semibold text-white bg-primary hover:bg-primary-hover rounded-lg shadow-xs transition cursor-pointer">
                        Perbarui Wilayah
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 3. MODAL TAMBAH LINGKUNGAN -->
    <div x-show="addLingkunganModal" 
         x-transition.opacity
         class="fixed inset-0 z-40 flex items-center justify-center bg-black/50 p-4"
         style="display: none;">
        <div @click.outside="addLingkunganModal = false"
             class="bg-card border border-line rounded-xl shadow-xl w-full max-w-md overflow-hidden">
            <form action="<?= base_url('wilayah/lingkungan/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="flex items-center justify-between px-6 py-4 border-b border-line">
                    <h5 class="text-base font-bold text-primary m-0">Tambah Lingkungan Baru</h5>
                    <button @click="addLingkunganModal = false" type="button" class="text-slate-400 hover:text-slate-700 cursor-pointer">
                        <?= icon('x', 'w-4 h-4') ?>
                    </button>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Pilih Wilayah <span class="text-danger">*</span></label>
                        <select name="wilayah_id" 
                                required
                                class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                            <option value="">-- Pilih Wilayah --</option>
                            <?php foreach ($wilayah as $w) : ?>
                                <option value="<?= $w['id'] ?>"><?= esc($w['nama_wilayah']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lingkungan <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="nama_lingkungan" 
                               placeholder="misal: Lingkungan St. Maria" 
                               required
                               class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 px-6 py-3.5 bg-slate-50 border-t border-line">
                    <button @click="addLingkunganModal = false" 
                            type="button" 
                            class="px-4 py-2 text-sm font-semibold text-slate-600 bg-white border border-line hover:bg-slate-100 rounded-lg transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 text-sm font-semibold text-white bg-primary hover:bg-primary-hover rounded-lg shadow-xs transition cursor-pointer">
                        Simpan Lingkungan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 4. MODAL EDIT LINGKUNGAN (DYNAMIC) -->
    <div x-show="editLingkunganModal" 
         x-transition.opacity
         class="fixed inset-0 z-40 flex items-center justify-center bg-black/50 p-4"
         style="display: none;">
        <div @click.outside="editLingkunganModal = false"
             class="bg-card border border-line rounded-xl shadow-xl w-full max-w-md overflow-hidden">
            <form :action="'<?= base_url('wilayah/lingkungan/update') ?>/' + editLingkunganId" method="post">
                <?= csrf_field() ?>
                <div class="flex items-center justify-between px-6 py-4 border-b border-line">
                    <h5 class="text-base font-bold text-primary m-0">Edit Data Lingkungan</h5>
                    <button @click="editLingkunganModal = false" type="button" class="text-slate-400 hover:text-slate-700 cursor-pointer">
                        <?= icon('x', 'w-4 h-4') ?>
                    </button>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Pilih Wilayah <span class="text-danger">*</span></label>
                        <select name="wilayah_id" 
                                x-model="editLingkunganWilayahId" 
                                required
                                class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                            <option value="">-- Pilih Wilayah --</option>
                            <?php foreach ($wilayah as $w) : ?>
                                <option value="<?= $w['id'] ?>"><?= esc($w['nama_wilayah']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lingkungan <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="nama_lingkungan" 
                               x-model="editLingkunganNama" 
                               required
                               class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 px-6 py-3.5 bg-slate-50 border-t border-line">
                    <button @click="editLingkunganModal = false" 
                            type="button" 
                            class="px-4 py-2 text-sm font-semibold text-slate-600 bg-white border border-line hover:bg-slate-100 rounded-lg transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 text-sm font-semibold text-white bg-primary hover:bg-primary-hover rounded-lg shadow-xs transition cursor-pointer">
                        Perbarui Lingkungan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
<?= $this->endSection() ?>