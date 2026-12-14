<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $isAdminLingkungan = ($role ?? session()->get('role')) === 'admin_lingkungan'; ?>
<div class="max-w-4xl mx-auto">
    <!-- HEADER HALAMAN -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h4 class="text-xl font-bold text-primary m-0">Tambah Data Umat</h4>
            <p class="text-xs text-slate-500 mt-1 mb-0">
                Lengkapi informasi kependudukan, keluarga, dan kontak umat baru.
            </p>
        </div>
        <a href="<?= base_url('umat') ?>" 
           class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-primary bg-card border border-line px-3.5 py-2 rounded-lg transition shrink-0">
            <?= icon('arrow-left', 'w-4 h-4') ?>
            <span>Kembali ke Daftar Umat</span>
        </a>
    </div>

    <!-- PESAN ERROR VALIDASI FORM -->
    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="bg-red-50 border border-red-200 text-danger px-4 py-3 rounded-lg mb-5 text-sm">
            <ul class="list-disc pl-5 space-y-1 m-0">
                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- INFO LINGKUNGAN OTOMATIS UNTUK ADMIN LINGKUNGAN -->
    <?php if ($isAdminLingkungan && !empty($userLingkungan)) : ?>
        <div class="bg-surface border border-line rounded-xl px-5 py-3.5 mb-5 flex flex-wrap items-center justify-between gap-2 text-xs">
            <div class="flex items-center gap-2 text-slate-600">
                <span class="text-primary inline-flex"><?= icon('map-pin', 'w-4 h-4') ?></span>
                <span>Akan didaftarkan ke: <strong class="text-slate-800"><?= esc($userLingkungan['nama_lingkungan']) ?></strong><?= !empty($userLingkungan['nama_wilayah']) ? ' (' . esc($userLingkungan['nama_wilayah']) . ')' : '' ?></span>
            </div>
            <span class="text-slate-400">Otomatis sesuai akun Admin Lingkungan.</span>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('umat/store') ?>" method="post" class="space-y-6">
        <?= csrf_field() ?>

        <!-- BAGIAN 1: IDENTITAS KEPENDUDUKAN -->
        <div class="bg-card rounded-xl shadow-xs border border-line p-5 sm:p-6">
            <div class="pb-3 mb-4 border-b border-line">
                <h6 class="text-sm font-bold text-primary m-0 flex items-center gap-2">
                    <?= icon('id-card', 'w-4 h-4') ?>
                    <span>1. Identitas Kependudukan<?= !$isAdminLingkungan ? ' & Lingkungan' : '' ?></span>
                </h6>
            </div>

            <div class="space-y-4">
                <?php if (!$isAdminLingkungan) : ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="nama" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Nama Lengkap (Sesuai KTP / Akta Baptis) <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   id="nama"
                                   name="nama" 
                                   maxlength="100"
                                   value="<?= old('nama') ?>" 
                                   required
                                   autofocus
                                   class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                        </div>

                        <div>
                            <label for="lingkungan_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Lingkungan <span class="text-danger">*</span>
                            </label>
                            <select id="lingkungan_id"
                                    name="lingkungan_id" 
                                    required
                                    class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                                <option value="">-- Pilih Lingkungan --</option>
                                <?php foreach ($lingkungan as $l) : ?>
                                    <option value="<?= $l['id'] ?>" <?= old('lingkungan_id') == $l['id'] ? 'selected' : '' ?>>
                                        <?= esc($l['nama_lingkungan']) ?> (<?= esc($l['nama_wilayah']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                <?php else : ?>
                    <div>
                        <label for="nama" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Nama Lengkap (Sesuai KTP / Akta Baptis) <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               id="nama"
                               name="nama" 
                               maxlength="100"
                               value="<?= old('nama') ?>" 
                               required
                               autofocus
                               class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nik" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            NIK <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               id="nik"
                               name="nik" 
                               maxlength="20"
                               value="<?= old('nik') ?>" 
                               required
                               class="w-full px-3.5 py-2 text-sm font-mono bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    </div>

                    <div>
                        <label for="no_kk" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            No. Kartu Keluarga (KK)
                        </label>
                        <input type="text" 
                               id="no_kk"
                               name="no_kk" 
                               maxlength="20"
                               value="<?= old('no_kk') ?>"
                               class="w-full px-3.5 py-2 text-sm font-mono bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    </div>
                </div>
            </div>
        </div>

        <!-- BAGIAN 2: DATA KELAHIRAN & PRIBADI -->
        <div class="bg-card rounded-xl shadow-xs border border-line p-5 sm:p-6">
            <div class="pb-3 mb-4 border-b border-line">
                <h6 class="text-sm font-bold text-primary m-0 flex items-center gap-2">
                    <?= icon('user', 'w-4 h-4') ?>
                    <span>2. Data Kelahiran & Pribadi</span>
                </h6>
            </div>

            <div class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tempat_lahir" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Tempat Lahir
                        </label>
                        <input type="text" 
                               id="tempat_lahir"
                               name="tempat_lahir" 
                               maxlength="50"
                               value="<?= old('tempat_lahir') ?>"
                               class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    </div>

                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Tanggal Lahir
                        </label>
                        <input type="date" 
                               id="tanggal_lahir"
                               name="tanggal_lahir" 
                               value="<?= old('tanggal_lahir') ?>"
                               class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="jenis_kelamin" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Jenis Kelamin
                        </label>
                        <select id="jenis_kelamin"
                                name="jenis_kelamin" 
                                class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                            <option value="Laki-laki" <?= old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="Perempuan" <?= old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>

                    <div>
                        <label for="golongan_darah" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Golongan Darah
                        </label>
                        <select id="golongan_darah"
                                name="golongan_darah" 
                                class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                            <option value="">- Tidak Diketahui -</option>
                            <?php foreach (['A', 'B', 'AB', 'O'] as $goldar) : ?>
                                <option value="<?= $goldar ?>" <?= old('golongan_darah') == $goldar ? 'selected' : '' ?>><?= $goldar ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="agama" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Agama
                        </label>
                        <input type="text" 
                               id="agama"
                               name="agama" 
                               maxlength="20"
                               value="<?= old('agama', 'Katolik') ?>"
                               class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    </div>
                </div>
            </div>
        </div>

        <!-- BAGIAN 3: STATUS KELUARGA & SOSIAL -->
        <div class="bg-card rounded-xl shadow-xs border border-line p-5 sm:p-6">
            <div class="pb-3 mb-4 border-b border-line">
                <h6 class="text-sm font-bold text-primary m-0 flex items-center gap-2">
                    <?= icon('users', 'w-4 h-4') ?>
                    <span>3. Status Keluarga & Sosial</span>
                </h6>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="hubungan_keluarga" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Hubungan dalam Keluarga <span class="text-danger">*</span>
                    </label>
                    <select name="hubungan_keluarga" 
                            id="hubungan_keluarga" 
                            required
                            class="w-full px-3.5 py-2 text-sm bg-card border rounded-lg focus:outline-none focus:ring-2 transition <?= validation_show_error('hubungan_keluarga') ? 'border-danger focus:ring-danger/20 focus:border-danger' : 'border-line focus:ring-primary/20 focus:border-primary' ?>">
                        <option value="">-- Pilih Hubungan Keluarga --</option>
                        <?php
                        $options = ['Kepala Keluarga', 'Istri', 'Anak', 'Orang Tua', 'Mertua', 'Cucu', 'Famili Lain'];
                        $oldVal = old('hubungan_keluarga');
                        foreach ($options as $opt) :
                        ?>
                            <option value="<?= $opt ?>" <?= $oldVal === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (validation_show_error('hubungan_keluarga')) : ?>
                        <p class="text-xs text-danger mt-1 m-0"><?= validation_show_error('hubungan_keluarga') ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="status_perkawinan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Status Perkawinan
                    </label>
                    <select id="status_perkawinan"
                            name="status_perkawinan" 
                            class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                        <option value="Belum Menikah" <?= old('status_perkawinan') == 'Belum Menikah' ? 'selected' : '' ?>>Belum Menikah</option>
                        <option value="Menikah" <?= old('status_perkawinan') == 'Menikah' ? 'selected' : '' ?>>Menikah</option>
                        <option value="Janda/Duda" <?= old('status_perkawinan') == 'Janda/Duda' ? 'selected' : '' ?>>Janda / Duda</option>
                    </select>
                </div>

                <div>
                    <label for="pendidikan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Pendidikan Terakhir
                    </label>
                    <input type="text" 
                           id="pendidikan"
                           name="pendidikan" 
                           maxlength="50"
                           placeholder="Contoh: SMA, D3, S1, S2"
                           value="<?= old('pendidikan') ?>"
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>

                <div>
                    <label for="pekerjaan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Pekerjaan
                    </label>
                    <input type="text" 
                           id="pekerjaan"
                           name="pekerjaan" 
                           maxlength="50"
                           placeholder="Contoh: Guru, Pegawai Swasta, Mahasiswa"
                           value="<?= old('pekerjaan') ?>"
                           class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
            </div>
        </div>

        <!-- BAGIAN 4: KONTAK & ALAMAT DOMISILI -->
        <div class="bg-card rounded-xl shadow-xs border border-line p-5 sm:p-6">
            <div class="pb-3 mb-4 border-b border-line">
                <h6 class="text-sm font-bold text-primary m-0 flex items-center gap-2">
                    <?= icon('home', 'w-4 h-4') ?>
                    <span>4. Kontak & Alamat Domisili</span>
                </h6>
            </div>

            <div class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="no_hp" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            No. HP / WhatsApp
                        </label>
                        <input type="text" 
                               id="no_hp"
                               name="no_hp" 
                               maxlength="20"
                               placeholder="08xxxxxxxxxx"
                               value="<?= old('no_hp') ?>"
                               class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Alamat Email
                        </label>
                        <input type="email" 
                               id="email"
                               name="email" 
                               maxlength="100"
                               placeholder="nama@email.com"
                               value="<?= old('email') ?>"
                               class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    </div>
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Alamat Tempat Tinggal
                    </label>
                    <textarea id="alamat"
                              name="alamat" 
                              rows="2"
                              placeholder="Nama jalan, nomor rumah, RT/RW, dusun/kelurahan..."
                              class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition"><?= old('alamat') ?></textarea>
                </div>
            </div>
        </div>

        <!-- TOMBOL AKSI -->
        <div class="flex items-center justify-end gap-2.5 pt-2">
            <a href="<?= base_url('umat') ?>" 
               class="px-4 py-2.5 text-sm font-semibold text-slate-600 bg-card border border-line hover:bg-slate-100 rounded-lg transition">
                Batal
            </a>
            <button type="submit" 
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-primary hover:bg-primary-hover rounded-lg shadow-xs transition cursor-pointer">
                <?= icon('save', 'w-4 h-4') ?>
                <span>Simpan Data Umat</span>
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>