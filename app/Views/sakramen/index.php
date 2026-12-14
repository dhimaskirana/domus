<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="flex justify-center mt-4 sm:mt-8">
    <div class="w-full max-w-xl">
        <div class="bg-card rounded-xl shadow-xs border border-line">
            <div class="p-6 sm:p-10 text-center">
                <div class="w-16 h-16 bg-primary-soft text-primary rounded-full inline-flex items-center justify-center mb-4">
                    <?= icon('search', 'w-8 h-8') ?>
                </div>
                <h4 class="text-xl font-bold text-primary mb-2">Pencarian Sakramen via NIK</h4>
                <p class="text-slate-500 text-sm mb-6">Masukkan NIK Umat secara lengkap untuk mengelola riwayat sakramen.</p>

                <form action="<?= base_url('sakramen/search') ?>" method="post" autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="flex flex-col sm:flex-row items-stretch mb-3">
                        <input type="text" 
                               name="nik" 
                               placeholder="Masukkan NIK Umat..." 
                               value="<?= old('nik') ?>" 
                               autofocus 
                               required
                               class="flex-1 px-4 py-3 text-base bg-card border border-line rounded-lg sm:rounded-r-none focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                        <button type="submit" 
                                class="mt-2 sm:mt-0 bg-primary hover:bg-primary-hover text-white font-semibold px-6 py-3 rounded-lg sm:rounded-l-none transition inline-flex items-center justify-center gap-2 shrink-0 cursor-pointer">
                            <?= icon('search', 'w-4 h-4') ?>
                            <span>Cari NIK</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>