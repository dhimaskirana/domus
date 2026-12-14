<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div x-data="{
        klaimModal: false,
        nik: '',
        loading: false,
        errorMsg: '',
        umatData: null,
        openModal() {
            this.klaimModal = true;
            this.nik = '';
            this.errorMsg = '';
            this.umatData = null;
            this.$nextTick(() => this.$refs.searchNikInput.focus());
        },
        async searchNik() {
            const query = this.nik.trim();
            if (!query) return;

            this.loading = true;
            this.errorMsg = '';
            this.umatData = null;

            try {
                const url = `<?= base_url('mutasi/search-nik') ?>?nik=${encodeURIComponent(query)}`;
                const response = await fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const res = await response.json();

                if (res.status) {
                    this.umatData = res.data;
                } else {
                    this.errorMsg = res.message || 'Data umat tidak ditemukan.';
                }
            } catch (err) {
                this.errorMsg = 'Terjadi kesalahan saat mencari data NIK.';
            } finally {
                this.loading = false;
            }
        }
     }">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <h4 class="text-xl font-bold text-primary m-0">Mutasi & Klaim Umat</h4>
        <button @click="openModal()" 
                type="button" 
                class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-xs transition cursor-pointer">
            <?= icon('search', 'w-4 h-4') ?>
            <span>Cari & Klaim Umat</span>
        </button>
    </div>

    <!-- SECTION 1: PERMOHONAN MUTASI KELUAR (PENDING APPROVAL) -->
    <?php if (!empty($pendingApproval)) : ?>
        <div class="bg-card rounded-xl shadow-xs border border-amber-300 overflow-hidden mb-6">
            <div class="px-5 py-3.5 bg-amber-50 border-b border-amber-200">
                <h6 class="text-sm font-bold text-slate-800 m-0 flex items-center gap-2">
                    <span class="text-warning inline-flex"><?= icon('alert-triangle', 'w-4 h-4') ?></span>
                    <span>Permohonan Klaim Umat Keluar (Menunggu Persetujuan Anda)</span>
                </h6>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-line text-slate-600 text-xs uppercase tracking-wider">
                            <th class="py-3.5 px-4 font-semibold w-12">#</th>
                            <th class="py-3.5 px-4 font-semibold">Nama Umat / NIK</th>
                            <th class="py-3.5 px-4 font-semibold">Lingkungan Asal (Saat Ini)</th>
                            <th class="py-3.5 px-4 font-semibold">Lingkungan Tujuan (Pemohon)</th>
                            <th class="py-3.5 px-4 font-semibold">Alasan Klaim</th>
                            <th class="py-3.5 px-4 font-semibold text-right w-44">Aksi Persetujuan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        <?php foreach ($pendingApproval as $idx => $p) : ?>
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3 px-4 font-bold text-slate-600"><?= $idx + 1 ?></td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-slate-800"><?= esc($p['nama_umat']) ?></div>
                                    <div class="text-xs text-slate-400">NIK: <?= esc($p['nik']) ?></div>
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                        <?= esc($p['dari_lingkungan']) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-primary text-white">
                                        <?= esc($p['ke_lingkungan']) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-600">
                                    <?= esc($p['keterangan'] ?: '-') ?>
                                </td>
                                <td class="py-3 px-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <form action="<?= base_url('mutasi/approve/' . $p['id']) ?>" 
                                              method="post" 
                                              class="inline" 
                                              onsubmit="return confirm('Apakah Anda yakin umat ini sudah resmi pindah ke lingkungan baru?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" 
                                                    title="Setujui Pindah"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-success hover:bg-emerald-700 text-white transition cursor-pointer">
                                                <?= icon('check-circle', 'w-3.5 h-3.5') ?>
                                                <span>Setujui</span>
                                            </button>
                                        </form>

                                        <form action="<?= base_url('mutasi/reject/' . $p['id']) ?>" 
                                              method="post" 
                                              class="inline" 
                                              onsubmit="return confirm('Tolak klaim mutasi ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" 
                                                    title="Tolak"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-50 text-danger hover:bg-danger hover:text-white transition cursor-pointer">
                                                <?= icon('x-circle', 'w-4 h-4') ?>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- SECTION 2: RIWAYAT MUTASI -->
    <div class="bg-card rounded-xl shadow-xs border border-line overflow-hidden">
        <div class="px-5 py-4 border-b border-line bg-slate-50/50">
            <h6 class="text-sm font-bold text-slate-800 m-0 flex items-center gap-2">
                <span class="text-primary inline-flex"><?= icon('file-text', 'w-4 h-4') ?></span>
                <span>Riwayat Klaim & Mutasi Umat</span>
            </h6>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-line text-slate-600 text-xs uppercase tracking-wider">
                        <th class="py-3.5 px-4 font-semibold w-12">#</th>
                        <th class="py-3.5 px-4 font-semibold">Nama Umat / NIK</th>
                        <th class="py-3.5 px-4 font-semibold">Dari Lingkungan</th>
                        <th class="py-3.5 px-4 font-semibold">Ke Lingkungan</th>
                        <th class="py-3.5 px-4 font-semibold">Pemohon & Tanggal</th>
                        <th class="py-3.5 px-4 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    <?php if (empty($riwayatMutasi)) : ?>
                        <tr>
                            <td colspan="6" class="py-8 px-4 text-center text-slate-500 text-sm">Belum ada riwayat mutasi.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($riwayatMutasi as $idx => $m) : ?>
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3 px-4 font-bold text-slate-600"><?= $idx + 1 ?></td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-slate-800"><?= esc($m['nama_umat']) ?></div>
                                    <div class="text-xs text-slate-400">NIK: <?= esc($m['nik']) ?></div>
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-surface text-slate-700 border border-line">
                                        <?= esc($m['dari_lingkungan']) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-primary-soft text-primary border border-blue-200">
                                        <?= esc($m['ke_lingkungan']) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="text-slate-700"><?= esc($m['pemohon']) ?></div>
                                    <div class="text-xs text-slate-400"><?= date('d-m-Y H:i', strtotime($m['created_at'])) ?></div>
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <?php if ($m['status'] === 'pending') : ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-warning border border-amber-200">
                                            Pending Approval
                                        </span>
                                    <?php elseif ($m['status'] === 'approved') : ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-success border border-emerald-200">
                                            Disetujui
                                        </span>
                                    <?php else : ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-danger border border-red-200">
                                            Ditolak
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL CARI & KLAIM UMAT -->
    <div x-show="klaimModal" 
         x-transition.opacity
         @keydown.escape.window="klaimModal = false"
         class="fixed inset-0 z-40 flex items-center justify-center bg-black/50 p-4"
         style="display: none;">
        
        <div @click.outside="klaimModal = false"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="bg-card border border-line rounded-xl shadow-xl w-full max-w-md overflow-hidden">
            
            <!-- Modal Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-line">
                <h5 class="text-base font-bold text-primary m-0">Cari & Klaim Umat Masuk</h5>
                <button @click="klaimModal = false" type="button" class="text-slate-400 hover:text-slate-700 cursor-pointer">
                    <?= icon('x', 'w-4 h-4') ?>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6">
                <!-- FORM PENCARIAN NIK -->
                <div class="mb-4">
                    <label for="search_nik" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Masukkan NIK Umat <span class="text-danger">*</span>
                    </label>
                    <div class="flex items-stretch">
                        <input type="text" 
                               id="search_nik" 
                               x-ref="searchNikInput"
                               x-model="nik"
                               @keydown.enter.prevent="searchNik()"
                               placeholder="16 digit NIK..."
                               class="flex-1 px-3.5 py-2 text-sm bg-card border border-line rounded-l-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                        <button type="button" 
                                @click="searchNik()"
                                :disabled="loading"
                                class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-white bg-primary hover:bg-primary-hover disabled:opacity-60 rounded-r-lg transition shrink-0 cursor-pointer">
                            <?= icon('search', 'w-4 h-4') ?>
                            <span x-text="loading ? 'Mencari...' : 'Cari'"></span>
                        </button>
                    </div>
                </div>

                <!-- ALERT ERROR PENCARIAN -->
                <div x-show="errorMsg" 
                     x-text="errorMsg"
                     x-transition
                     class="bg-red-50 border border-red-200 text-danger px-3.5 py-2.5 rounded-lg mb-4 text-sm"
                     style="display: none;"></div>

                <!-- CARD INFORMASI SINGKAT UMAT -->
                <template x-if="umatData">
                    <div class="bg-surface border border-line rounded-lg p-4 mb-4 space-y-1">
                        <h6 x-text="umatData.nama" class="text-sm font-bold text-primary m-0"></h6>
                        <div class="text-xs text-slate-600">
                            NIK: <strong x-text="umatData.nik" class="text-slate-800"></strong>
                        </div>
                        <div class="text-xs text-slate-600">
                            Lingkungan Saat Ini: 
                            <span x-text="`${umatData.nama_lingkungan} (${umatData.nama_wilayah})`" 
                                  class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-200 text-slate-800"></span>
                        </div>
                        <div class="text-xs text-slate-600">
                            Tempat, Tgl Lahir: 
                            <span x-text="`${umatData.tempat_lahir || '-'}, ${umatData.tanggal_lahir || '-'}`"></span>
                        </div>
                    </div>
                </template>

                <!-- FORM KLAIM -->
                <form x-show="umatData" 
                      action="<?= base_url('mutasi/klaim') ?>" 
                      method="post" 
                      class="space-y-4"
                      style="display: none;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="umat_id" :value="umatData?.id || ''">

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Alasan / Catatan Klaim Mutasi</label>
                        <textarea name="keterangan" 
                                  rows="2" 
                                  placeholder="misal: Umat sudah resmi pindah domisili ke lingkungan kami..."
                                  class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition"></textarea>
                    </div>

                    <button type="submit" 
                            class="w-full bg-success hover:bg-emerald-700 text-white font-semibold py-2.5 px-4 rounded-lg shadow-xs transition flex items-center justify-center gap-2 cursor-pointer">
                        <?= icon('log-in', 'w-4 h-4') ?>
                        <span>Ajukan Klaim Umat Ini</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection() ?>