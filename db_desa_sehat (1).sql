-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Agu 2026 pada 18.09
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_desa_sehat`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `artikel_terkait`
--

CREATE TABLE `artikel_terkait` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumentasi_kegiatan`
--

CREATE TABLE `dokumentasi_kegiatan` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri_video_banner`
--

CREATE TABLE `galeri_video_banner` (
  `id` int(11) NOT NULL,
  `kategori_halaman` varchar(50) NOT NULL,
  `video_banner` varchar(255) NOT NULL,
  `tanggal_upload` timestamp NOT NULL DEFAULT current_timestamp(),
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `galeri_video_banner`
--

INSERT INTO `galeri_video_banner` (`id`, `kategori_halaman`, `video_banner`, `tanggal_upload`, `keterangan`) VALUES
(16, 'sampah', 'assets/videos/sampah_banner_video_1784293495_305.mp4', '2026-07-17 13:04:55', NULL),
(17, 'sampah', 'assets/videos/sampah_banner_video_1784294088_492.mp4', '2026-07-17 13:14:48', ''),
(18, 'stunting', 'assets/videos/stunting_banner_video_1784295196_146.mp4', '2026-07-17 13:33:16', 'Hidup Untuk Mencegah Stunting');

-- --------------------------------------------------------

--
-- Struktur dari tabel `histori_perubahan`
--

CREATE TABLE `histori_perubahan` (
  `id` int(11) NOT NULL,
  `aktivitas` text NOT NULL,
  `waktu` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `histori_perubahan`
--

INSERT INTO `histori_perubahan` (`id`, `aktivitas`, `waktu`) VALUES
(3, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan (Dusun, RW, RT, Program), Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer Premium Dark, Mengubah berkas video/foto latar belakang Banner Hero', '2026-07-17 18:51:10'),
(4, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan (Dusun, RW, RT, Program), Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer Premium Dark, Mengubah berkas video/foto latar belakang Banner Hero', '2026-07-17 18:51:46'),
(5, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan (Dusun, RW, RT, Program), Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Gambar diatas adalah alur kegiatan yang kita lakukan dalam penerapan proker kita., Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer Premium Dark', '2026-07-17 18:52:06'),
(6, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan (Dusun, RW, RT, Program), Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Menambahkan artikel/infografis baru ke Side-Scroll: Laporan Kerja Praktik Luis, Memperbarui Teks Komponen Footer Premium Dark', '2026-07-17 18:52:53'),
(7, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan (Dusun, RW, RT, Program), Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: a cjascjascjasc, Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer Premium Dark', '2026-07-17 18:54:22'),
(8, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan (Dusun, RW, RT, Program), Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Berikut adalah flowchart atau alur dari pelaksanaan kegiatan yang akan dilakukan, Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer Premium Dark', '2026-07-17 18:57:51'),
(9, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan (Dusun, RW, RT, Program), Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: a cjascjascjasc, Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer Premium Dark', '2026-07-17 18:58:15'),
(10, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan (Dusun, RW, RT, Program), Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Gambar sepatu baru, Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer Premium Dark', '2026-07-17 19:54:54'),
(11, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan (Dusun, RW, RT, Program), Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Gambar sepatu baru, Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer Premium Dark', '2026-07-17 20:01:41'),
(13, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan (Dusun, RW, RT, Program), Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Menambahkan artikel/dokumen PDF baru ke Side-Scroll: Laporan Kerja Praktik Luis, Memperbarui Teks Komponen Footer Premium Dark', '2026-07-28 19:54:56'),
(14, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-07-28 20:20:16'),
(15, 'Menghapus konten fisik dari website: Laporan Kerja Praktik Luis', '2026-07-28 20:22:37'),
(16, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Menambahkan artikel/dokumen baru ke Side-Scroll: Laporan Kerja Praktik Luis, Memperbarui Teks Komponen Footer', '2026-07-28 20:23:46'),
(17, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Menambahkan artikel/dokumen baru ke Side-Scroll: Laporan Kerja Praktik Luis, Memperbarui Teks Komponen Footer', '2026-07-28 20:50:34'),
(18, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Menambahkan artikel/dokumen baru ke Side-Scroll: Laporan Kerja Praktik Luis, Memperbarui Teks Komponen Footer', '2026-07-28 20:50:36'),
(19, 'Menghapus konten fisik dari website: Laporan Kerja Praktik Luis', '2026-07-28 21:23:23'),
(20, 'Menghapus konten fisik dari website: Laporan Kerja Praktik Luis', '2026-07-28 21:23:30'),
(21, 'Menghapus konten fisik dari website: Laporan Kerja Praktik Luis', '2026-07-28 21:23:39'),
(22, 'Menambahkan dokumentasi kegiatan baru: Sterilisasi Lingkungan di Dusun Sukajadi (III)', '2026-07-28 21:32:12'),
(23, 'Menambahkan dokumentasi kegiatan baru: Sterilisasi Lingkungan di Dusun Sukajadi (III)', '2026-07-28 21:35:35'),
(24, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Menambahkan artikel/dokumen baru ke Side-Scroll: Pengelolaan Sampah Rumah Tangga Menjadi Kompos Menggunakan Composting Bag, Memperbarui Teks Komponen Footer', '2026-07-28 22:06:43'),
(25, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Menambahkan artikel/dokumen baru ke Side-Scroll: Edukasi Bijak Kelola Sampah untuk Masa Depan Berkelanjutan, Memperbarui Teks Komponen Footer', '2026-07-28 22:34:40'),
(26, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Menambahkan artikel/dokumen baru ke Side-Scroll: Analisis Manajemen Sampah Rumah Tangga di Indonesia: Literatur Review, Memperbarui Teks Komponen Footer', '2026-07-28 22:38:23'),
(27, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Menambahkan artikel/dokumen baru ke Side-Scroll: Pengelolaan Sampah Rumah Tangga Berbasis Masyarakat di Kelurahan Batu Piring Kecamatan Paringin Selatan Kabupaten Balangan, Memperbarui Teks Komponen Footer', '2026-07-28 22:41:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `konten_edukasi`
--

CREATE TABLE `konten_edukasi` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `file_pdf` text DEFAULT NULL,
  `foto1` text DEFAULT NULL,
  `foto2` text DEFAULT NULL,
  `foto3` text DEFAULT NULL,
  `kategori` varchar(50) NOT NULL,
  `jenis_konten` enum('sorotan','marquee','sidescroll') NOT NULL DEFAULT 'sorotan',
  `terakhir_diperbarui` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `konten_edukasi`
--

INSERT INTO `konten_edukasi` (`id`, `judul`, `isi`, `gambar`, `file_pdf`, `foto1`, `foto2`, `foto3`, `kategori`, `jenis_konten`, `terakhir_diperbarui`) VALUES
(3, 'LUIS', 'ascvacascasc', NULL, NULL, 'assets/uploads/img1_1784289221_457.jpg', NULL, NULL, 'Lingkungan', 'sorotan', '2026-07-17 11:53:41'),
(8, 'Gambar sepatu baru', 'Aktivitas dokumentasi', NULL, 'assets/uploads/doc_1785238929_146.pdf', 'assets/uploads/mq_1784292894_97.jpg', NULL, NULL, 'Lingkungan', 'sorotan', '2026-07-28 11:42:09'),
(9, 'Gambar sepatu baru', 'Aktivitas dokumentasi', NULL, NULL, 'assets/uploads/mq_1784293301_54.jpg', NULL, NULL, 'Umum', 'marquee', '2026-07-17 13:01:41'),
(10, 'Cegah Stunting', 'Gizi 1, Gizi 2, Gizi 3, Gizi 4.', NULL, 'assets/uploads/doc_1784295452_923.pdf', 'assets/uploads/img1_1784295452_850.jpg', NULL, NULL, 'Kesehatan', 'sorotan', '2026-07-17 13:37:32'),
(11, 'Cegah Stunting', 'Gizi 1, Gizi 2, Gizi 3, Gizi 4.', NULL, 'assets/uploads/doc_1784296372_346.pdf', 'assets/uploads/img1_1784296372_129.jpg', NULL, NULL, 'Kesehatan', 'sorotan', '2026-07-17 13:52:52'),
(17, 'Sterilisasi Lingkungan di Dusun Sukajadi (III)', 'Pada tanggal sekian dan hari tersebut dilakukan kegiatan sterilisasi lingkungan dari pihak desa yang didukung oleh pihak terkait.', NULL, '', 'assets/uploads/kegiatan_1_1785249132.jpg', '', '', 'Infrastruktur & Gotong Royong', 'sorotan', '2026-07-28 14:32:12'),
(18, 'Sterilisasi Lingkungan di Dusun Sukajadi (III)', 'Pada tanggal sekian dan hari tersebut dilakukan kegiatan sterilisasi lingkungan dari pihak desa yang didukung oleh pihak terkait.', NULL, NULL, 'assets/uploads/img1_1785249335_953.jpg', NULL, NULL, 'Kegiatan', 'sorotan', '2026-07-28 14:35:35'),
(19, 'Pengelolaan Sampah Rumah Tangga Menjadi Kompos Menggunakan Composting Bag', 'Artikel ini membahas kegiatan sosialisasi dan pelatihan pengelolaan sampah organik rumah tangga menjadi kompos menggunakan Composting Bag di Yayasan Perguruan Tamansiswa Palembang. Kegiatan dilaksanakan melalui tahap persiapan, penyuluhan, demonstrasi penggunaan Composting Bag, serta evaluasi menggunakan pre-test, post-test, dan monitoring. Hasil kegiatan menunjukkan peningkatan pemahaman peserta mengenai pemilahan sampah dan pembuatan kompos, sehingga metode ini dinilai efektif sebagai solusi sederhana, praktis, dan ramah lingkungan untuk mengurangi timbulan sampah rumah tangga sekaligus menghasilkan kompos yang bermanfaat bagi tanaman.', NULL, 'assets/uploads/ss_pdf_1785251203.pdf', 'assets/uploads/ss_cover_1785251203.png', NULL, NULL, 'Umum', 'sidescroll', '2026-07-28 15:06:43'),
(20, 'Edukasi Bijak Kelola Sampah untuk Masa Depan Berkelanjutan', 'Artikel ini membahas kegiatan pengabdian kepada masyarakat berupa edukasi dan sosialisasi pengelolaan sampah berkelanjutan di wilayah Joho, Jambidan, Bantul. Kegiatan dilakukan melalui survei awal (wawancara dan kuesioner), penyuluhan, serta pendekatan partisipatif untuk meningkatkan pengetahuan dan kesadaran masyarakat mengenai pemilahan sampah organik dan anorganik, teknik pengomposan sederhana, serta pentingnya daur ulang. Hasil kegiatan menunjukkan adanya peningkatan pengetahuan masyarakat yang signifikan, di mana tingkat masyarakat yang tidak mengetahui cara pengelolaan sampah menurun dari 50% menjadi 20%, sementara 40% mengetahui dan 40% sangat mengetahui cara pengelolaan sampah yang benar. Edukasi ini terbukti efektif dalam mendorong perubahan perilaku masyarakat menuju lingkungan yang lebih bersih, sehat, dan berkelanjutan.', NULL, 'assets/uploads/ss_pdf_1785252880.pdf', 'assets/uploads/ss_cover_1785252880.png', NULL, NULL, 'Umum', 'sidescroll', '2026-07-28 15:34:40'),
(21, 'Analisis Manajemen Sampah Rumah Tangga di Indonesia: Literatur Review', 'Artikel ini merupakan literature review yang menganalisis berbagai penelitian mengenai manajemen sampah rumah tangga di Indonesia. Fokus kajian meliputi peran para pemangku kepentingan (pemerintah, masyarakat, dunia usaha, akademisi, dan sektor lainnya), faktor yang memengaruhi partisipasi masyarakat, serta strategi pengelolaan sampah yang efektif dan berkelanjutan. Hasil kajian menunjukkan bahwa pengelolaan sampah yang optimal memerlukan kolaborasi semua pihak melalui penerapan prinsip 3R (Reduce, Reuse, Recycle), pengembangan Bank Sampah, dan penerapan konsep Circular Economy untuk mengurangi timbulan sampah sekaligus meningkatkan nilai ekonomi dari hasil daur ulang. Selain itu, edukasi, sosialisasi, literasi lingkungan, serta penyediaan sarana dan prasarana menjadi faktor utama keberhasilan pengelolaan sampah rumah tangga di Indonesia.', NULL, 'assets/uploads/ss_pdf_1785253103.pdf', 'assets/uploads/ss_cover_1785253103.png', NULL, NULL, 'Umum', 'sidescroll', '2026-07-28 15:38:23'),
(22, 'Pengelolaan Sampah Rumah Tangga Berbasis Masyarakat di Kelurahan Batu Piring Kecamatan Paringin Selatan Kabupaten Balangan', 'Artikel ini merupakan penelitian deskriptif kualitatif yang bertujuan menganalisis pengelolaan sampah rumah tangga berbasis masyarakat di Kelurahan Batu Piring, Kecamatan Paringin Selatan, Kabupaten Balangan. Penelitian dilakukan melalui wawancara, observasi, dan dokumentasi terhadap 12 informan untuk mengetahui tingkat partisipasi masyarakat dalam pengelolaan sampah. Hasil penelitian menunjukkan bahwa pengelolaan sampah masih belum optimal karena rendahnya kesadaran masyarakat dalam memilah sampah, kurangnya komunikasi dan kerja sama antara pemerintah, masyarakat, serta instansi terkait, dan terbatasnya sarana pendukung seperti alat pencacah sampah, mesin press, serta fasilitas pemilahan sampah. Faktor pendorong utama adalah kegiatan sosialisasi yang dilakukan pemerintah secara berkala, sedangkan solusi yang direkomendasikan meliputi peningkatan edukasi masyarakat, penyediaan fasilitas pengolahan sampah, pembentukan bank sampah, serta penguatan kolaborasi antara pemerintah dan masyarakat agar pengelolaan sampah rumah tangga menjadi lebih efektif dan berkelanjutan.', NULL, 'assets/uploads/ss_pdf_1785253293.pdf', 'assets/uploads/ss_cover_1785253293.png', NULL, NULL, 'Umum', 'sidescroll', '2026-07-28 15:41:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_warga`
--

CREATE TABLE `laporan_warga` (
  `id` int(11) NOT NULL,
  `nama_pengaju` varchar(100) NOT NULL,
  `wilayah_rw` varchar(50) NOT NULL,
  `fasilitas` varchar(100) NOT NULL,
  `alasan` text NOT NULL,
  `tanggal_kirim` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan_website`
--

CREATE TABLE `pengaturan_website` (
  `id` int(11) NOT NULL,
  `kunci_pengaturan` varchar(100) NOT NULL,
  `nilai_pengaturan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaturan_website`
--

INSERT INTO `pengaturan_website` (`id`, `kunci_pengaturan`, `nilai_pengaturan`) VALUES
(1, 'hero_judul', 'Sistem Informasi Digital Kelurahan Desa Sehat'),
(2, 'hero_deskripsi', 'Transformasi pelayanan publik digital yang transparan, bersih, dan sigap melayani kebutuhan warga desa secara terpadu.'),
(3, 'video_beranda', 'assets/videos/hero_1784289106.jpg'),
(7, 'video_sampah', 'assets/videos/profil_desa.mp4'),
(8, 'video_stunting', 'assets/videos/profil_desa.mp4'),
(9, 'hero_judul_sampah', 'Kampanye Desa Bersih: Kelola Sampah Mandiri'),
(10, 'hero_desk_sampah', 'Panduan teknis pemilahan sampah organik dan anorganik untuk mewujudkan lingkungan pemukiman yang sehat bebas limbah.'),
(11, 'hero_judul_stunting', 'Gerakan Bersama Cegah Stunting Sejak Dini'),
(12, 'hero_desk_stunting', 'Pemberian informasi nutrisi seimbang, monitoring tumbuh kembang balita, dan layanan pendampingan posyandu kelurahan.'),
(14, 'stat_dusun', '120+'),
(15, 'stat_rw', '35'),
(16, 'stat_rt', '250+'),
(17, 'stat_program', '15'),
(19, 'marquee_judul', '⚙️ Process & Gallery Documentation'),
(20, 'marquee_desk', 'Alur kerja program kerja bakti, peninjauan berkala kesehatan lingkungan, serta arsip aktivitas KKN Informatika.'),
(21, 'sidescroll_judul', 'ARTIKEL TERKAIT'),
(22, 'sidescroll_desk', 'Ini Adalah Artikel Mengenai Edukasi Sampah'),
(23, 'footer_cta', 'Punya Ide atau Masalah Fasilitas di Wilayah Anda?'),
(24, 'footer_button', 'Hubungi / Ajukan Fasilitas Sekarang'),
(25, 'footer_creator', 'Kelompok KKN Informatika 2026'),
(290, 'stunting_total_balita', '5,000+'),
(291, 'stunting_persen_normal', '85%'),
(292, 'stunting_persen_stunting', '15%');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sorotan_informasi`
--

CREATE TABLE `sorotan_informasi` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `kategori` enum('Lingkungan','Kesehatan') DEFAULT NULL,
  `foto1` varchar(255) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `artikel_terkait`
--
ALTER TABLE `artikel_terkait`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `dokumentasi_kegiatan`
--
ALTER TABLE `dokumentasi_kegiatan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `galeri_video_banner`
--
ALTER TABLE `galeri_video_banner`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `histori_perubahan`
--
ALTER TABLE `histori_perubahan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `konten_edukasi`
--
ALTER TABLE `konten_edukasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `laporan_warga`
--
ALTER TABLE `laporan_warga`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengaturan_website`
--
ALTER TABLE `pengaturan_website`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kunci_pengaturan` (`kunci_pengaturan`);

--
-- Indeks untuk tabel `sorotan_informasi`
--
ALTER TABLE `sorotan_informasi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `artikel_terkait`
--
ALTER TABLE `artikel_terkait`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `dokumentasi_kegiatan`
--
ALTER TABLE `dokumentasi_kegiatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `galeri_video_banner`
--
ALTER TABLE `galeri_video_banner`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `histori_perubahan`
--
ALTER TABLE `histori_perubahan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `konten_edukasi`
--
ALTER TABLE `konten_edukasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `laporan_warga`
--
ALTER TABLE `laporan_warga`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengaturan_website`
--
ALTER TABLE `pengaturan_website`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=363;

--
-- AUTO_INCREMENT untuk tabel `sorotan_informasi`
--
ALTER TABLE `sorotan_informasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
