<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div x-data="{ addModal: false, editModalId: null }">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <h4 class="text-xl font-bold text-primary m-0">Manajemen User</h4>
        <button @click="addModal = true" 
                type="button" 
                class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-xs transition cursor-pointer">
            <?= icon('user-plus', 'w-4 h-4') ?>
            <span>Tambah User Baru</span>
        </button>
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

    <div class="bg-card rounded-xl shadow-xs border border-line overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-line text-slate-600 text-xs uppercase tracking-wider">
                        <th class="py-3.5 px-4 font-semibold w-12">#</th>
                        <th class="py-3.5 px-4 font-semibold">Username</th>
                        <th class="py-3.5 px-4 font-semibold">Email</th>
                        <th class="py-3.5 px-4 font-semibold">Role</th>
                        <th class="py-3.5 px-4 font-semibold">Penugasan Lingkungan</th>
                        <th class="py-3.5 px-4 font-semibold text-right w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    <?php if (empty($users)) : ?>
                        <tr>
                            <td colspan="6" class="py-8 px-4 text-center text-slate-500 text-sm">Belum ada data user.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($users as $index => $u) : ?>
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3 px-4 font-bold text-slate-600"><?= $index + 1 ?></td>
                                <td class="py-3 px-4 font-semibold text-slate-800"><?= esc($u['username']) ?></td>
                                <td class="py-3 px-4 text-slate-600"><?= esc($u['email']) ?></td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <?php if ($u['role'] === 'superadmin') : ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-danger border border-red-200">
                                            Superadmin
                                        </span>
                                    <?php elseif ($u['role'] === 'admin_sekretariat') : ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-200">
                                            Admin Sekretariat
                                        </span>
                                    <?php else : ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                            Admin Lingkungan
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4 text-slate-600">
                                    <?= $u['nama_lingkungan'] ? esc($u['nama_lingkungan']) : '<span class="text-slate-400 text-xs">-</span>' ?>
                                </td>
                                <td class="py-3 px-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button @click="editModalId = <?= $u['id'] ?>" 
                                                type="button" 
                                                title="Edit User"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-primary-soft text-primary hover:bg-primary hover:text-white transition cursor-pointer">
                                            <?= icon('pencil', 'w-4 h-4') ?>
                                        </button>

                                        <?php if ($u['id'] != session()->get('user_id')) : ?>
                                            <form action="<?= base_url('users/delete/' . $u['id']) ?>" 
                                                  method="post" 
                                                  class="inline" 
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" 
                                                        title="Hapus User"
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
    </div>

    <!-- MODAL EDIT USER (PER ITEM) -->
    <?php if (!empty($users)) : ?>
        <?php foreach ($users as $u) : ?>
            <div x-show="editModalId === <?= $u['id'] ?>" 
                 x-transition.opacity
                 class="fixed inset-0 z-40 flex items-center justify-center bg-black/50 p-4"
                 style="display: none;">
                <div @click.outside="editModalId = null"
                     x-data="{ roleVal: '<?= esc($u['role']) ?>' }"
                     class="bg-card border border-line rounded-xl shadow-xl w-full max-w-md overflow-hidden">
                    <form action="<?= base_url('users/update/' . $u['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="flex items-center justify-between px-6 py-4 border-b border-line">
                            <h5 class="text-base font-bold text-primary m-0">Edit User</h5>
                            <button @click="editModalId = null" type="button" class="text-slate-400 hover:text-slate-700 cursor-pointer">
                                <?= icon('x', 'w-4 h-4') ?>
                            </button>
                        </div>

                        <div class="p-6 space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Username</label>
                                <input type="text" 
                                       name="username" 
                                       value="<?= esc($u['username']) ?>" 
                                       required
                                       class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                                <input type="email" 
                                       name="email" 
                                       value="<?= esc($u['email']) ?>" 
                                       required
                                       class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Password Baru <span class="text-slate-400 text-xs font-normal">(Kosongkan jika tidak diganti)</span>
                                </label>
                                <input type="password" 
                                       name="password" 
                                       placeholder="******"
                                       class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Role</label>
                                <select name="role" 
                                        x-model="roleVal" 
                                        required
                                        class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                                    <option value="superadmin">Superadmin</option>
                                    <option value="admin_sekretariat">Admin Sekretariat</option>
                                    <option value="admin_lingkungan">Admin Lingkungan</option>
                                </select>
                            </div>
                            <div x-show="roleVal === 'admin_lingkungan'" x-transition>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Pilih Lingkungan</label>
                                <select name="lingkungan_id" 
                                        :required="roleVal === 'admin_lingkungan'"
                                        :disabled="roleVal !== 'admin_lingkungan'"
                                        class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                                    <option value="">-- Pilih Lingkungan --</option>
                                    <?php foreach ($lingkungan as $l) : ?>
                                        <option value="<?= $l['id'] ?>" <?= $u['lingkungan_id'] == $l['id'] ? 'selected' : '' ?>>
                                            <?= esc($l['nama_lingkungan']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 px-6 py-3.5 bg-slate-50 border-t border-line">
                            <button @click="editModalId = null" 
                                    type="button" 
                                    class="px-4 py-2 text-sm font-semibold text-slate-600 bg-white border border-line hover:bg-slate-100 rounded-lg transition cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" 
                                    class="px-4 py-2 text-sm font-semibold text-white bg-primary hover:bg-primary-hover rounded-lg shadow-xs transition cursor-pointer">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- MODAL TAMBAH USER -->
    <div x-show="addModal" 
         x-transition.opacity
         class="fixed inset-0 z-40 flex items-center justify-center bg-black/50 p-4"
         style="display: none;">
        <div @click.outside="addModal = false"
             x-data="{ roleNew: 'admin_lingkungan' }"
             class="bg-card border border-line rounded-xl shadow-xl w-full max-w-md overflow-hidden">
            <form action="<?= base_url('users/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="flex items-center justify-between px-6 py-4 border-b border-line">
                    <h5 class="text-base font-bold text-primary m-0">Tambah User Baru</h5>
                    <button @click="addModal = false" type="button" class="text-slate-400 hover:text-slate-700 cursor-pointer">
                        <?= icon('x', 'w-4 h-4') ?>
                    </button>
                </div>

                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Username</label>
                        <input type="text" 
                               name="username" 
                               value="<?= old('username') ?>" 
                               required
                               class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                        <input type="email" 
                               name="email" 
                               value="<?= old('email') ?>" 
                               required
                               class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                        <input type="password" 
                               name="password" 
                               required 
                               placeholder="******"
                               class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Role</label>
                        <select name="role" 
                                x-model="roleNew" 
                                required
                                class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                            <option value="admin_lingkungan">Admin Lingkungan</option>
                            <option value="admin_sekretariat">Admin Sekretariat</option>
                            <option value="superadmin">Superadmin</option>
                        </select>
                    </div>
                    <div x-show="roleNew === 'admin_lingkungan'" x-transition>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Pilih Lingkungan <span class="text-danger">*</span></label>
                        <select name="lingkungan_id" 
                                :required="roleNew === 'admin_lingkungan'"
                                :disabled="roleNew !== 'admin_lingkungan'"
                                class="w-full px-3.5 py-2 text-sm bg-card border border-line rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                            <option value="">-- Pilih Lingkungan --</option>
                            <?php foreach ($lingkungan as $l) : ?>
                                <option value="<?= $l['id'] ?>"><?= esc($l['nama_lingkungan']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 px-6 py-3.5 bg-slate-50 border-t border-line">
                    <button @click="addModal = false" 
                            type="button" 
                            class="px-4 py-2 text-sm font-semibold text-slate-600 bg-white border border-line hover:bg-slate-100 rounded-lg transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 text-sm font-semibold text-white bg-primary hover:bg-primary-hover rounded-lg shadow-xs transition cursor-pointer">
                        Simpan User
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
<?= $this->endSection() ?>