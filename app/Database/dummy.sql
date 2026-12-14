-- Domus Dummy Data SQL
-- 2 Wilayah, 4 Lingkungan, 5 Akun Admin (4 Admin Lingkungan + 1 Admin Sekretariat), 8 Keluarga (36 Jiwa) + Riwayat Sakramen

-- 1. WILAYAH (2 Data)
INSERT IGNORE INTO `wilayah` (`id`, `nama_wilayah`) VALUES
(1, 'Wilayah St. Petrus'),
(2, 'Wilayah St. Paulus');

-- 2. LINGKUNGAN (Masing-masing wilayah 2 lingkungan)
INSERT IGNORE INTO `lingkungan` (`id`, `wilayah_id`, `nama_lingkungan`) VALUES
(1, 1, 'Lingkungan St. Lukas'),
(2, 1, 'Lingkungan St. Markus'),
(3, 2, 'Lingkungan St. Matius'),
(4, 2, 'Lingkungan St. Yohanes');

-- 3. USERS DUMMY (Password semua akun: password123)
INSERT IGNORE INTO `users` (`username`, `email`, `password`, `role`, `lingkungan_id`, `created_at`, `updated_at`) VALUES
('budiharyono', 'budiharyono@gmail.com', '$2y$12$ptdY9RaMnKIhzRbMY0Vlp.dm9o9WBGQbA8RSr7oEaR8IGCWUpqUcK', 'admin_lingkungan', 1, NOW(), NOW()),
('markuspaijo', 'markuspaijo@gmail.com', '$2y$12$ptdY9RaMnKIhzRbMY0Vlp.dm9o9WBGQbA8RSr7oEaR8IGCWUpqUcK', 'admin_lingkungan', 2, NOW(), NOW()),
('matiussumpeno', 'matiussumpeno@gmail.com', '$2y$12$ptdY9RaMnKIhzRbMY0Vlp.dm9o9WBGQbA8RSr7oEaR8IGCWUpqUcK', 'admin_lingkungan', 3, NOW(), NOW()),
('yohanessudarso', 'yohanessudarso@gmail.com', '$2y$12$ptdY9RaMnKIhzRbMY0Vlp.dm9o9WBGQbA8RSr7oEaR8IGCWUpqUcK', 'admin_lingkungan', 4, NOW(), NOW()),
('katarinaita', 'katarinaita@gmail.com', '$2y$12$ptdY9RaMnKIhzRbMY0Vlp.dm9o9WBGQbA8RSr7oEaR8IGCWUpqUcK', 'admin_sekretariat', NULL, NOW(), NOW());

-- 4. UMAT (8 Keluarga x 4-5 Anggota = 36 Jiwa)
INSERT IGNORE INTO `umat` (`id`, `nik`, `no_kk`, `nama`, `lingkungan_id`, `agama`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `golongan_darah`, `hubungan_keluarga`, `status_perkawinan`, `alamat`, `no_hp`, `email`, `pendidikan`, `pekerjaan`, `is_deleted`, `created_at`, `updated_at`) VALUES
-- =========================================================================
-- LINGKUNGAN 1: Lingkungan St. Lukas (Wilayah St. Petrus)
-- =========================================================================
-- Keluarga 1 (5 Anggota) - KK: 3404011001000001
(1, '3404011505780001', '3404011001000001', 'Antonius Budi Santoso', 1, 'Katolik', 'Yogyakarta', '1978-05-15', 'Laki-laki', 'O', 'Kepala Keluarga', 'Menikah', 'Jl. Kaliurang Km. 8 No. 12, Sleman', '081227100101', 'antonius.budi@example.com', 'S1', 'Pegawai Swasta', 0, NOW(), NOW()),
(2, '3404015208800002', '3404011001000001', 'Maria Magdalena Sari', 1, 'Katolik', 'Sleman', '1980-08-12', 'Perempuan', 'A', 'Istri', 'Menikah', 'Jl. Kaliurang Km. 8 No. 12, Sleman', '081227100102', 'maria.sari@example.com', 'S1', 'Guru', 0, NOW(), NOW()),
(3, '3404011003050003', '3404011001000001', 'Yohanes Krisostomus Pratama', 1, 'Katolik', 'Yogyakarta', '2005-03-10', 'Laki-laki', 'O', 'Anak', 'Belum Menikah', 'Jl. Kaliurang Km. 8 No. 12, Sleman', '081227100103', NULL, 'SMA', 'Mahasiswa', 0, NOW(), NOW()),
(4, '3404016411090004', '3404011001000001', 'Theresia Avilla Putri', 1, 'Katolik', 'Yogyakarta', '2009-11-24', 'Perempuan', 'A', 'Anak', 'Belum Menikah', 'Jl. Kaliurang Km. 8 No. 12, Sleman', NULL, NULL, 'SMP', 'Pelajar', 0, NOW(), NOW()),
(5, '3404010506150005', '3404011001000001', 'Mikhael Bagas Santoso', 1, 'Katolik', 'Sleman', '2015-06-05', 'Laki-laki', 'O', 'Anak', 'Belum Menikah', 'Jl. Kaliurang Km. 8 No. 12, Sleman', NULL, NULL, 'SD', 'Pelajar', 0, NOW(), NOW()),

-- Keluarga 2 (4 Anggota) - KK: 3404011001000002
(6, '3404012109750006', '3404011001000002', 'Paulus Hendra Wijaya', 1, 'Katolik', 'Klaten', '1975-09-21', 'Laki-laki', 'B', 'Kepala Keluarga', 'Menikah', 'Perum Griya Indah Blok B-4, Sleman', '081227100201', 'paulus.hendra@example.com', 'S1', 'Wiraswasta', 0, NOW(), NOW()),
(7, '3404014402790007', '3404011001000002', 'Elisabet Ratna Dewi', 1, 'Katolik', 'Magelang', '1979-02-04', 'Perempuan', 'AB', 'Istri', 'Menikah', 'Perum Griya Indah Blok B-4, Sleman', '081227100202', 'elisabet.ratna@example.com', 'D3', 'Perawat', 0, NOW(), NOW()),
(8, '3404011907070008', '3404011001000002', 'Fransiskus Xaverius Dimas', 1, 'Katolik', 'Yogyakarta', '2007-07-19', 'Laki-laki', 'B', 'Anak', 'Belum Menikah', 'Perum Griya Indah Blok B-4, Sleman', '081227100203', NULL, 'SMA', 'Pelajar', 0, NOW(), NOW()),
(9, '3404015804120009', '3404011001000002', 'Klara Bernadet Wijaya', 1, 'Katolik', 'Yogyakarta', '2012-04-18', 'Perempuan', 'A', 'Anak', 'Belum Menikah', 'Perum Griya Indah Blok B-4, Sleman', NULL, NULL, 'SMP', 'Pelajar', 0, NOW(), NOW()),

-- =========================================================================
-- LINGKUNGAN 2: Lingkungan St. Markus (Wilayah St. Petrus)
-- =========================================================================
-- Keluarga 3 (5 Anggota) - KK: 3404021002000001
(10, '3404021101720010', '3404021002000001', 'Petrus Damianus Hartono', 2, 'Katolik', 'Bantul', '1972-01-11', 'Laki-laki', 'A', 'Kepala Keluarga', 'Menikah', 'Jl. Gejayan Gg. Mawar No. 7, Sleman', '081328200101', 'petrus.hartono@example.com', 'S2', 'Dosen', 0, NOW(), NOW()),
(11, '3404026306760011', '3404021002000001', 'Agatha Kristiani', 2, 'Katolik', 'Semarang', '1976-06-23', 'Perempuan', 'O', 'Istri', 'Menikah', 'Jl. Gejayan Gg. Mawar No. 7, Sleman', '081328200102', 'agatha.kris@example.com', 'S1', 'Ibu Rumah Tangga', 0, NOW(), NOW()),
(12, '3404020812020012', '3404021002000001', 'Stefanus Aldi Hartono', 2, 'Katolik', 'Yogyakarta', '2002-12-08', 'Laki-laki', 'A', 'Anak', 'Belum Menikah', 'Jl. Gejayan Gg. Mawar No. 7, Sleman', '081328200103', NULL, 'S1', 'Karyawan Swasta', 0, NOW(), NOW()),
(13, '3404024909060013', '3404021002000001', 'Cecilia Nadia Hartono', 2, 'Katolik', 'Yogyakarta', '2006-09-09', 'Perempuan', 'O', 'Anak', 'Belum Menikah', 'Jl. Gejayan Gg. Mawar No. 7, Sleman', '081328200104', NULL, 'SMA', 'Mahasiswa', 0, NOW(), NOW()),
(14, '3404025503480014', '3404021002000001', 'Veronika Sumiyati', 2, 'Katolik', 'Bantul', '1948-03-15', 'Perempuan', 'A', 'Orang Tua', 'Janda/Duda', 'Jl. Gejayan Gg. Mawar No. 7, Sleman', NULL, NULL, 'SMA', 'Pensiunan', 0, NOW(), NOW()),

-- Keluarga 4 (4 Anggota) - KK: 3404021002000002
(15, '3404022704820015', '3404021002000002', 'Ignatius Loyola Kurniawan', 2, 'Katolik', 'Purworejo', '1982-04-27', 'Laki-laki', 'O', 'Kepala Keluarga', 'Menikah', 'Jl. Affandi No. 45, Sleman', '081328200201', 'ignatius.k@example.com', 'S1', 'Arsitek', 0, NOW(), NOW()),
(16, '3404026110840016', '3404021002000002', 'Bernadeta Kusuma Wardani', 2, 'Katolik', 'Surakarta', '1984-10-21', 'Perempuan', 'B', 'Istri', 'Menikah', 'Jl. Affandi No. 45, Sleman', '081328200202', 'bernadeta.w@example.com', 'S1', 'Akuntan', 0, NOW(), NOW()),
(17, '3404021402110017', '3404021002000002', 'Rafael Nino Kurniawan', 2, 'Katolik', 'Yogyakarta', '2011-02-14', 'Laki-laki', 'O', 'Anak', 'Belum Menikah', 'Jl. Affandi No. 45, Sleman', NULL, NULL, 'SMP', 'Pelajar', 0, NOW(), NOW()),
(18, '3404025207160018', '3404021002000002', 'Angela Felicia Kurniawan', 2, 'Katolik', 'Yogyakarta', '2016-07-12', 'Perempuan', 'B', 'Anak', 'Belum Menikah', 'Jl. Affandi No. 45, Sleman', NULL, NULL, 'SD', 'Pelajar', 0, NOW(), NOW()),

-- =========================================================================
-- LINGKUNGAN 3: Lingkungan St. Matius (Wilayah St. Paulus)
-- =========================================================================
-- Keluarga 5 (5 Anggota) - KK: 3404031003000001
(19, '3404030308740019', '3404031003000001', 'Tomas Aquinas Sutrisno', 3, 'Katolik', 'Gunungkidul', '1974-08-03', 'Laki-laki', 'B', 'Kepala Keluarga', 'Menikah', 'Jl. Solo Km. 9 No. 21, Maguwoharjo', '081568300101', 'tomas.sutrisno@example.com', 'S1', 'PNS', 0, NOW(), NOW()),
(20, '3404034712770020', '3404031003000001', 'Kristina Wijayanti', 3, 'Katolik', 'Yogyakarta', '1977-12-07', 'Perempuan', 'O', 'Istri', 'Menikah', 'Jl. Solo Km. 9 No. 21, Maguwoharjo', '081568300102', 'kristina.w@example.com', 'S1', 'Guru', 0, NOW(), NOW()),
(21, '3404032505040021', '3404031003000001', 'Lukas Evan Sutrisno', 3, 'Katolik', 'Sleman', '2004-05-25', 'Laki-laki', 'O', 'Anak', 'Belum Menikah', 'Jl. Solo Km. 9 No. 21, Maguwoharjo', '081568300103', NULL, 'SMA', 'Mahasiswa', 0, NOW(), NOW()),
(22, '3404036801080022', '3404031003000001', 'Monika Clara Sutrisno', 3, 'Katolik', 'Sleman', '2008-01-28', 'Perempuan', 'B', 'Anak', 'Belum Menikah', 'Jl. Solo Km. 9 No. 21, Maguwoharjo', NULL, NULL, 'SMA', 'Pelajar', 0, NOW(), NOW()),
(23, '3404031209130023', '3404031003000001', 'Gabriel Kevin Sutrisno', 3, 'Katolik', 'Sleman', '2013-09-12', 'Laki-laki', 'O', 'Anak', 'Belum Menikah', 'Jl. Solo Km. 9 No. 21, Maguwoharjo', NULL, NULL, 'SMP', 'Pelajar', 0, NOW(), NOW()),

-- Keluarga 6 (4 Anggota) - KK: 3404031003000002
(24, '3404031811800024', '3404031003000002', 'Laurentius Adi Nugroho', 3, 'Katolik', 'Sleman', '1980-11-18', 'Laki-laki', 'A', 'Kepala Keluarga', 'Menikah', 'Perum Bandara Asri No. 8, Maguwoharjo', '081568300201', 'laurentius.adi@example.com', 'S1', 'IT Engineer', 0, NOW(), NOW()),
(25, '3404035104830025', '3404031003000002', 'Helena Putri Maharani', 3, 'Katolik', 'Yogyakarta', '1983-04-11', 'Perempuan', 'A', 'Istri', 'Menikah', 'Perum Bandara Asri No. 8, Maguwoharjo', '081568300202', 'helena.putri@example.com', 'S1', 'Desainer Grafis', 0, NOW(), NOW()),
(26, '3404030908100026', '3404031003000002', 'Benediktus Raka Nugroho', 3, 'Katolik', 'Yogyakarta', '2010-08-09', 'Laki-laki', 'A', 'Anak', 'Belum Menikah', 'Perum Bandara Asri No. 8, Maguwoharjo', NULL, NULL, 'SMP', 'Pelajar', 0, NOW(), NOW()),
(27, '3404034302150027', '3404031003000002', 'Katarina Kirana Nugroho', 3, 'Katolik', 'Yogyakarta', '2015-02-03', 'Perempuan', 'A', 'Anak', 'Belum Menikah', 'Perum Bandara Asri No. 8, Maguwoharjo', NULL, NULL, 'SD', 'Pelajar', 0, NOW(), NOW()),

-- =========================================================================
-- LINGKUNGAN 4: Lingkungan St. Yohanes (Wilayah St. Paulus)
-- =========================================================================
-- Keluarga 7 (5 Anggota) - KK: 3404041004000001
(28, '3404042202700028', '3404041004000001', 'Gregorius Agung Prasetyo', 4, 'Katolik', 'Muntilan', '1970-02-22', 'Laki-laki', 'AB', 'Kepala Keluarga', 'Menikah', 'Jl. Tajem Baru No. 33, Maguwoharjo', '081804400101', 'gregorius.agung@example.com', 'S1', 'Pengusaha', 0, NOW(), NOW()),
(29, '3404046609730029', '3404041004000001', 'Martha Endah Sulistyowati', 4, 'Katolik', 'Wates', '1973-09-26', 'Perempuan', 'O', 'Istri', 'Menikah', 'Jl. Tajem Baru No. 33, Maguwoharjo', '081804400102', 'martha.endah@example.com', 'D3', 'Wirausaha', 0, NOW(), NOW()),
(30, '3404041606010030', '3404041004000001', 'Dominikus Bayu Prasetyo', 4, 'Katolik', 'Yogyakarta', '2001-06-16', 'Laki-laki', 'A', 'Anak', 'Belum Menikah', 'Jl. Tajem Baru No. 33, Maguwoharjo', '081804400103', NULL, 'S1', 'Karyawan Swasta', 0, NOW(), NOW()),
(31, '3404045912050031', '3404041004000001', 'Brigita Larasati Prasetyo', 4, 'Katolik', 'Yogyakarta', '2005-12-19', 'Perempuan', 'B', 'Anak', 'Belum Menikah', 'Jl. Tajem Baru No. 33, Maguwoharjo', '081804400104', NULL, 'SMA', 'Mahasiswa', 0, NOW(), NOW()),
(32, '3404040407450032', '3404041004000001', 'Aloysius Slamet Raharjo', 4, 'Katolik', 'Muntilan', '1945-07-04', 'Laki-laki', 'AB', 'Orang Tua', 'Janda/Duda', 'Jl. Tajem Baru No. 33, Maguwoharjo', NULL, NULL, 'SMA', 'Pensiunan', 0, NOW(), NOW()),

-- Keluarga 8 (4 Anggota) - KK: 3404041004000002
(33, '3404042903850033', '3404041004000002', 'Sebastianus Yoga Pratama', 4, 'Katolik', 'Yogyakarta', '1985-03-29', 'Laki-laki', 'O', 'Kepala Keluarga', 'Menikah', 'Dusun Sambilegi Kidul RT 04, Maguwoharjo', '081804400201', 'sebastianus.yoga@example.com', 'S1', 'Pegawai Bank', 0, NOW(), NOW()),
(34, '3404046005870034', '3404041004000002', 'Lidwina Ayu Kartika', 4, 'Katolik', 'Sleman', '1987-05-20', 'Perempuan', 'A', 'Istri', 'Menikah', 'Dusun Sambilegi Kidul RT 04, Maguwoharjo', '081804400202', 'lidwina.ayu@example.com', 'S1', 'Apoteker', 0, NOW(), NOW()),
(35, '3404041310140035', '3404041004000002', 'Matias Dafa Pratama', 4, 'Katolik', 'Yogyakarta', '2014-10-13', 'Laki-laki', 'O', 'Anak', 'Belum Menikah', 'Dusun Sambilegi Kidul RT 04, Maguwoharjo', NULL, NULL, 'SD', 'Pelajar', 0, NOW(), NOW()),
(36, '3404044808180036', '3404041004000002', 'Sisilia Keisha Pratama', 4, 'Katolik', 'Yogyakarta', '2018-08-08', 'Perempuan', 'A', 'Anak', 'Belum Menikah', 'Dusun Sambilegi Kidul RT 04, Maguwoharjo', NULL, NULL, 'SD', 'Pelajar', 0, NOW(), NOW());

-- 5. SAKRAMEN (Contoh riwayat sakramen untuk cetak KKK)
INSERT IGNORE INTO `sakramen` (`id`, `umat_id`, `jenis_sakramen`, `tanggal`, `paroki`, `no_buku`, `nama_pastor`, `keterangan`) VALUES
(1, 1, 'Baptis', '1978-07-02', 'Paroki St. Antonius Kotabaru', 'BAP/1978/112', 'RD. Y. Sudarman', NULL),
(2, 1, 'Komuni Pertama', '1988-05-15', 'Paroki St. Antonius Kotabaru', 'KOM/1988/045', 'RD. Y. Sudarman', NULL),
(3, 1, 'Krisma', '1992-06-10', 'Paroki St. Antonius Kotabaru', 'KRI/1992/089', 'Mgr. Julius Darmaatmadja, SJ', NULL),
(4, 1, 'Perkawinan', '2004-02-14', 'Paroki St. Maria Assumpta', 'PER/2004/019', 'RD. FX. Hartono', 'Menikah dengan Maria Magdalena Sari'),
(5, 2, 'Baptis', '1980-09-28', 'Paroki St. Maria Assumpta', 'BAP/1980/204', 'RD. A. Suryadi', NULL),
(6, 2, 'Komuni Pertama', '1990-06-03', 'Paroki St. Maria Assumpta', 'KOM/1990/077', 'RD. A. Suryadi', NULL),
(7, 2, 'Krisma', '1994-05-22', 'Paroki St. Maria Assumpta', 'KRI/1994/102', 'Mgr. Julius Darmaatmadja, SJ', NULL),
(8, 2, 'Perkawinan', '2004-02-14', 'Paroki St. Maria Assumpta', 'PER/2004/019', 'RD. FX. Hartono', 'Menikah dengan Antonius Budi Santoso'),
(9, 3, 'Baptis', '2005-05-01', 'Paroki St. Maria Assumpta', 'BAP/2005/061', 'RD. FX. Hartono', NULL),
(10, 3, 'Komuni Pertama', '2015-05-31', 'Paroki St. Maria Assumpta', 'KOM/2015/033', 'RD. P. Wibowo', NULL),
(11, 3, 'Krisma', '2019-10-20', 'Paroki St. Maria Assumpta', 'KRI/2019/054', 'Mgr. Robertus Rubiyatmoko', NULL),
(12, 4, 'Baptis', '2010-01-10', 'Paroki St. Maria Assumpta', 'BAP/2010/014', 'RD. P. Wibowo', NULL),
(13, 4, 'Komuni Pertama', '2019-06-02', 'Paroki St. Maria Assumpta', 'KOM/2019/041', 'RD. P. Wibowo', NULL),
(14, 5, 'Baptis', '2015-08-16', 'Paroki St. Maria Assumpta', 'BAP/2015/098', 'RD. P. Wibowo', NULL),
(15, 6, 'Baptis', '1975-11-09', 'Paroki St. Yusup Pekerja', 'BAP/1975/088', 'RD. M. Subagyo', NULL),
(16, 6, 'Perkawinan', '2006-04-22', 'Paroki St. Maria Assumpta', 'PER/2006/027', 'RD. FX. Hartono', NULL),
(17, 7, 'Baptis', '1979-04-15', 'Paroki St. Ignatius Magelang', 'BAP/1979/130', 'RD. B. Pranoto', NULL),
(18, 7, 'Perkawinan', '2006-04-22', 'Paroki St. Maria Assumpta', 'PER/2006/027', 'RD. FX. Hartono', NULL);