# Domus - Sistem Informasi Data Umat Gereja

**Domus** (Sistem Informasi Data Umat Gereja) adalah aplikasi manajemen data umat paroki berbasis web yang dibangun menggunakan **CodeIgniter 4** dan **Bootstrap 5**. Aplikasi ini dirancang untuk memudahkan tata kelola administrasi gereja katolik, pencatatan sakramen, manajemen Kartu Keluarga Katolik (KKK), hingga penanganan mutasi/klaim umat antar lingkungan secara efisien dan aman.

---

## 🌟 Fitur Utama

- **Web Installer Otomatis (2-Step Setup)**: Instalasi instan tanpa perlu konfigurasi file `.env` atau eksekusi migrasi manual via terminal.
- **Manajemen Data Umat & Server-Side DataTables**: Penanganan data puluhan ribu umat dengan performa tinggi dan pencarian instan.
- **Kartu Keluarga Katolik (KKK)**:
  - Tampilan terelasi per KK berdasarkan hubungan keluarga (Kepala Keluarga, Istri, Anak, dll).
  - Fitur cetak dokumen resmi KKK yang *print-ready*.
- **Pencatatan & Pengelolaan Sakramen**:
  - Pencarian umat *strict* berbasis NIK.
  - Pencatatan riwayat 6 Sakramen (Baptis, Komuni Pertama, Krisma, Perkawinan, Imamat, Pengurapan Orang Sakit).
- **Sistem Mutasi & Klaim Umat**:
  - Pengajuan klaim kepindahan umat antar-lingkungan via AJAX.
  - Alur persetujuan (*Approval/Rejection*) oleh Admin Lingkungan asal atau Superadmin.
- **Master Data Wilayah & Lingkungan**: Tata kelola wilayah paroki beserta anak lingkungannya.
- **Role-Based Access Control (RBAC)**: Pembatasan hak akses ketat sesuai peran pengguna.
- **Auto Bundling Tool**: Script pembungkus *release-zip* terotomatisasi untuk kemudahan *deployment*.

---

## 👥 Peran Pengguna (Role & Access Control)

1. **Superadmin**: Akses penuh ke seluruh sistem (Manajemen User, Wilayah/Lingkungan, Umat, Sakramen, dan Mutasi).
2. **Admin Sekretariat**: Mengelola pencatatan sakramen dan melihat seluruh data umat paroki (*Read-Only* untuk manipulasi profil umat dasar).
3. **Admin Lingkungan**: Hanya dapat mengelola data umat di lingkungannya sendiri dan melakukan persetujuan/penolakan mutasi keluar.

---

## 💻 Spesifikasi & Persyaratan Sistem

- **PHP**: v8.2 atau lebih baru
- **Ekstensi PHP Wajib**: `mysqli`, `mbstring`, `intl`, `json`, `curl`
- **Database**: MySQL / MariaDB (v5.7+ / v10.3+)
- **Web Server**: Apache / Nginx / LiteSpeed
- **Framework & UI**: CodeIgniter 4.7+, Bootstrap 5.3, Bootstrap Icons, jQuery DataTables

---

## 🚀 Panduan Instalasi (Web Installer)

Domus dilengkapi dengan sistem installer otomatis interaktif.

1. **Clone / Unduh Repositori**:
   ```bash
   git clone https://github.com/username/domus.git
   cd domus
   ```
2. **Install Dependensi Composer**:
   ```bash
   composer install
   ```
3. **Konfigurasi Web Server / Virtual Host**:
   Arahkan Document Root web server ke folder utama proyek (pastikan `.htaccess` aktif).

4. **Jalankan Installer via Browser**:
   Buka browser dan akses alamat aplikasi (misal: `http://localhost/domus` atau `http://domus.test`). Aplikasi akan otomatis mengarahkan ke modul installer:
   - **Langkah 1 (Database Setup)**: Masukkan Detail Kredensial Database (Host, Port, Database Name, User, Password). Sistem akan melakukan uji koneksi dan membuat file `.env` secara otomatis.
   - **Langkah 2 (Inisialisasi & Superadmin)**: Sistem akan menjalankan migrasi database otomatis dan meminta Anda membuat akun Superadmin pertama.
5. **Selesai**: Setelah instalasi berhasil, Anda akan diarahkan ke halaman Login.

---

## 📊 Seeding Data Uji Coba (Opsional)

Untuk mengisi data dummy umat dalam jumlah besar (lengkap dengan struktur keluarga dan nomor KK otomatis):

```bash
php spark db:seed UmatSeeder
```

---

## 📦 Pembuatan Release Package (Bundle Production)

Proyek ini menyediakan skrip untuk mengemas source code ke dalam format `.zip` yang bersih dari file-file development (seperti `.git`, `tests`, `phpunit.xml`, `.env`, dll):

```bash
composer run bundle
```
Hasil kompresi akan tersimpan di root folder dengan nama `release-data-umat-v1.0.0.zip`.

---

## 📁 Struktur Direktori Utama

```text
├── app/
│   ├── Config/          # Konfigurasi aplikasi & Routing
│   ├── Controllers/     # Logic Controller (Auth, Umat, Sakramen, Mutasi, dll)
│   ├── Database/        # Migrations & Seeders
│   ├── Filters/         # Middleware AuthFilter & RoleFilter
│   ├── Models/          # Model Eloquent/Query Builder CI4
│   └── Views/           # Template UI (Blade-like PHP Views)
├── scripts/             # Script pembungkus/bundling ZIP produksi
├── .htaccess            # Konfigurasi keamanan & routing URL
├── composer.json        # Manager dependensi PHP
└── index.php            # Entry point aplikasi
```

---

## 🛡️ Keamanan

- Proteksi CSRF (Cross-Site Request Forgery) aktif pada seluruh formulir request POST.
- Enkripsi password menggunakan `PASSWORD_BCRYPT`.
- Proteksi file sensitif (`.env`, `app/`, `writable/`) dari akses langsung via HTTP `.htaccess`.

---

## 📄 Lisensi

Proyek ini didistribusikan di bawah lisensi [MIT License](LICENSE).