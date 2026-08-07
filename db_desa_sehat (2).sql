-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Agu 2026 pada 16.31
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
-- Struktur dari tabel `anggota_kkn`
--

CREATE TABLE `anggota_kkn` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `divisi` varchar(100) NOT NULL,
  `jabatan` varchar(150) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL,
  `quote` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `anggota_kkn`
--

INSERT INTO `anggota_kkn` (`id`, `nama`, `divisi`, `jabatan`, `foto`, `video`, `quote`) VALUES
(4, 'daniel luis', 'Humas', 'kangBacot', 'assets/uploads/fam_media_1786041454_415.mp4', NULL, 'bersama');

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
(27, 'kegiatan', 'https://www.youtube.com/embed/6sZHDegV8F4', '2026-08-06 18:27:10', ''),
(32, 'sampah', 'https://www.youtube.com/embed/6sZHDegV8F4', '2026-08-06 18:32:17', ''),
(33, 'stunting', 'https://www.youtube.com/embed/NujWx4XkrQQ', '2026-08-06 18:34:27', '');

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
(27, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Menambahkan artikel/dokumen baru ke Side-Scroll: Pengelolaan Sampah Rumah Tangga Berbasis Masyarakat di Kelurahan Batu Piring Kecamatan Paringin Selatan Kabupaten Balangan, Memperbarui Teks Komponen Footer', '2026-07-28 22:41:33'),
(28, 'Menghapus dokumentasi kegiatan: Sterilisasi Lingkungan di Dusun Sukajadi (III)', '2026-08-04 21:54:04'),
(29, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah media Banner Hero Halaman Kegiatan', '2026-08-04 21:54:25'),
(30, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah media Banner Hero Halaman Kegiatan', '2026-08-04 21:54:34'),
(31, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah media Banner Hero Halaman Kegiatan', '2026-08-04 21:54:55'),
(32, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah media Banner Hero Halaman Kegiatan', '2026-08-04 21:55:13'),
(33, 'Menambahkan dokumentasi kegiatan baru: kerja  bakti', '2026-08-04 21:56:17'),
(34, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah media Banner Hero Halaman Kegiatan', '2026-08-04 21:56:48'),
(35, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah media Banner Hero Halaman Kegiatan', '2026-08-04 21:56:54'),
(36, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah media Banner Hero Halaman Kegiatan', '2026-08-04 21:57:08'),
(37, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah media Banner Hero Halaman Kegiatan', '2026-08-04 22:07:06'),
(38, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah media Banner Hero Halaman Kegiatan', '2026-08-04 22:07:22'),
(39, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah media Banner Hero Halaman Kegiatan', '2026-08-04 22:07:48'),
(40, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah media Banner Hero Halaman Kegiatan', '2026-08-04 22:07:55'),
(41, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah media Banner Hero Halaman Kegiatan', '2026-08-04 22:07:57'),
(42, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah media Banner Hero Halaman Kegiatan', '2026-08-04 22:08:25'),
(43, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer, Mengubah media Banner Hero', '2026-08-04 22:11:29'),
(44, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer, Mengubah media Banner Hero', '2026-08-04 22:13:11'),
(45, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer, Mengubah media Banner Hero', '2026-08-04 22:13:31'),
(46, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer, Mengubah media Banner Hero', '2026-08-04 22:21:25'),
(47, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer, Mengubah media Banner Hero', '2026-08-04 22:30:38'),
(48, 'Menghapus konten fisik dari website: Gambar sepatu baru', '2026-08-05 00:14:21'),
(49, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek., Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 00:35:18'),
(50, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek., Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 00:39:26'),
(51, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek., Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 00:39:39'),
(52, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek., Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 00:39:54'),
(53, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek., Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 00:40:08'),
(54, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek., Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 00:40:23'),
(55, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek., Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 00:40:38'),
(56, 'Menghapus konten fisik dari website: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek.', '2026-08-05 00:41:27'),
(57, 'Menghapus konten fisik dari website: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek.', '2026-08-05 00:41:41'),
(58, 'Menghapus konten fisik dari website: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek.', '2026-08-05 00:41:46'),
(59, 'Menghapus konten fisik dari website: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek.', '2026-08-05 00:41:51'),
(60, 'Menghapus konten fisik dari website: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek.', '2026-08-05 00:41:57'),
(61, 'Menghapus konten fisik dari website: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek.', '2026-08-05 00:42:06'),
(62, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek., Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 00:52:37'),
(63, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek., Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 00:52:52'),
(64, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Fuckup!!, Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 00:53:11'),
(65, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Fuckup!!, Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 00:54:28'),
(66, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Fuckup!!, Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 00:54:43'),
(67, 'Menghapus konten fisik dari website: Fuckup!!', '2026-08-05 01:09:54'),
(68, 'Menghapus konten fisik dari website: Fuckup!!', '2026-08-05 01:09:58'),
(69, 'Menghapus konten fisik dari website: Fuckup!!', '2026-08-05 01:10:02'),
(70, 'Menghapus konten fisik dari website: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek.', '2026-08-05 01:10:06'),
(71, 'Menghapus konten fisik dari website: Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek.', '2026-08-05 01:10:11'),
(72, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Pada hari Selasa, 14 Juli 2026 telah dilaksanakannya kegiatan perkenalan dan sosialisasi kepada Desa Cikampek Barat yang bertempat di Aula Desa Cikampek Barat. Kegiatan dihadiri langsung Ibu Lurah Yuyun Yunengsih, A.Md., serta seluruh kepala dusun di Desa Cikampek Barat., Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 01:28:19'),
(73, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Pada hari Kamis, 16 Juli 2026 prodi PGSD melaksanakan kegiatan Edukasi Pemilahan Sampah 3R untuk anak-anak kelas 3 di SDN 2 Cikampek Barat., Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 01:35:23'),
(74, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Menambahkan media dokumentasi baru ke Marquee: Pada hari Sabtu, 18 Juli 2026 kami melaksanakan kegiatan Sosialisasi Pengolahan Sampah Untuk Lingkungan Bersih terhadap warga dan beberapa tokoh masyarakat di Dusun III Suka Jadi yang didampingi langsung oleh Kepala Dusun Bapak Suhenda, S.Pdi.., Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 01:40:30'),
(75, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 03:43:44'),
(76, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-05 03:44:08'),
(77, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan', '2026-08-05 16:52:31'),
(78, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Memperbarui Link Banner YouTube Halaman Kegiatan', '2026-08-06 22:21:42'),
(79, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah link Banner YouTube Halaman Kegiatan', '2026-08-06 22:56:24'),
(80, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah link Banner YouTube Halaman Kegiatan', '2026-08-06 22:56:34'),
(81, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah link Banner YouTube Halaman Kegiatan', '2026-08-06 22:56:35'),
(82, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Mengubah link Banner YouTube Halaman Kegiatan', '2026-08-06 22:57:05'),
(83, 'Memperbarui konfigurasi & banner halaman kegiatan', '2026-08-06 22:59:15'),
(84, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Memperbarui Link Banner YouTube Halaman Kegiatan', '2026-08-06 23:09:13'),
(85, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Menambahkan Link Banner YouTube Halaman Kegiatan', '2026-08-07 00:49:05'),
(86, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan', '2026-08-07 01:26:17'),
(87, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan', '2026-08-07 01:26:43'),
(88, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Menambahkan Link Banner YouTube Halaman Kegiatan', '2026-08-07 01:27:10'),
(89, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan', '2026-08-07 01:27:27'),
(90, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Menambahkan Link Banner YouTube Halaman Kegiatan', '2026-08-07 01:27:46'),
(91, 'Memperbarui Teks Judul & Deskripsi Halaman Kegiatan, Menambahkan Link Banner YouTube Halaman Kegiatan', '2026-08-07 01:28:06'),
(92, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer', '2026-08-07 01:28:52'),
(93, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer, Mengubah media Banner Hero', '2026-08-07 01:29:16'),
(94, 'Memperbarui teks Banner Hero Utama, Memperbarui Angka Statistik Kelurahan, Memperbarui Teks Head Galeri Berjalan (Marquee), Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll), Memperbarui Teks Komponen Footer, Mengubah media Banner Hero', '2026-08-07 02:02:26');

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
(17, 'Sterilisasi Lingkungan di Dusun Sukajadi (III)', 'Pada tanggal sekian dan hari tersebut dilakukan kegiatan sterilisasi lingkungan dari pihak desa yang didukung oleh pihak terkait.', NULL, '', 'assets/uploads/kegiatan_1_1785249132.jpg', '', '', 'Infrastruktur & Gotong Royong', 'sorotan', '2026-07-28 14:32:12'),
(19, 'Pengelolaan Sampah Rumah Tangga Menjadi Kompos Menggunakan Composting Bag', 'Artikel ini membahas kegiatan sosialisasi dan pelatihan pengelolaan sampah organik rumah tangga menjadi kompos menggunakan Composting Bag di Yayasan Perguruan Tamansiswa Palembang. Kegiatan dilaksanakan melalui tahap persiapan, penyuluhan, demonstrasi penggunaan Composting Bag, serta evaluasi menggunakan pre-test, post-test, dan monitoring. Hasil kegiatan menunjukkan peningkatan pemahaman peserta mengenai pemilahan sampah dan pembuatan kompos, sehingga metode ini dinilai efektif sebagai solusi sederhana, praktis, dan ramah lingkungan untuk mengurangi timbulan sampah rumah tangga sekaligus menghasilkan kompos yang bermanfaat bagi tanaman.', NULL, 'assets/uploads/ss_pdf_1785251203.pdf', 'assets/uploads/ss_cover_1785251203.png', NULL, NULL, 'Umum', 'sidescroll', '2026-07-28 15:06:43'),
(20, 'Edukasi Bijak Kelola Sampah untuk Masa Depan Berkelanjutan', 'Artikel ini membahas kegiatan pengabdian kepada masyarakat berupa edukasi dan sosialisasi pengelolaan sampah berkelanjutan di wilayah Joho, Jambidan, Bantul. Kegiatan dilakukan melalui survei awal (wawancara dan kuesioner), penyuluhan, serta pendekatan partisipatif untuk meningkatkan pengetahuan dan kesadaran masyarakat mengenai pemilahan sampah organik dan anorganik, teknik pengomposan sederhana, serta pentingnya daur ulang. Hasil kegiatan menunjukkan adanya peningkatan pengetahuan masyarakat yang signifikan, di mana tingkat masyarakat yang tidak mengetahui cara pengelolaan sampah menurun dari 50% menjadi 20%, sementara 40% mengetahui dan 40% sangat mengetahui cara pengelolaan sampah yang benar. Edukasi ini terbukti efektif dalam mendorong perubahan perilaku masyarakat menuju lingkungan yang lebih bersih, sehat, dan berkelanjutan.', NULL, 'assets/uploads/ss_pdf_1785252880.pdf', 'assets/uploads/ss_cover_1785252880.png', NULL, NULL, 'Umum', 'sidescroll', '2026-07-28 15:34:40'),
(21, 'Analisis Manajemen Sampah Rumah Tangga di Indonesia: Literatur Review', 'Artikel ini merupakan literature review yang menganalisis berbagai penelitian mengenai manajemen sampah rumah tangga di Indonesia. Fokus kajian meliputi peran para pemangku kepentingan (pemerintah, masyarakat, dunia usaha, akademisi, dan sektor lainnya), faktor yang memengaruhi partisipasi masyarakat, serta strategi pengelolaan sampah yang efektif dan berkelanjutan. Hasil kajian menunjukkan bahwa pengelolaan sampah yang optimal memerlukan kolaborasi semua pihak melalui penerapan prinsip 3R (Reduce, Reuse, Recycle), pengembangan Bank Sampah, dan penerapan konsep Circular Economy untuk mengurangi timbulan sampah sekaligus meningkatkan nilai ekonomi dari hasil daur ulang. Selain itu, edukasi, sosialisasi, literasi lingkungan, serta penyediaan sarana dan prasarana menjadi faktor utama keberhasilan pengelolaan sampah rumah tangga di Indonesia.', NULL, 'assets/uploads/ss_pdf_1785253103.pdf', 'assets/uploads/ss_cover_1785253103.png', NULL, NULL, 'Umum', 'sidescroll', '2026-07-28 15:38:23'),
(22, 'Pengelolaan Sampah Rumah Tangga Berbasis Masyarakat di Kelurahan Batu Piring Kecamatan Paringin Selatan Kabupaten Balangan', 'Artikel ini merupakan penelitian deskriptif kualitatif yang bertujuan menganalisis pengelolaan sampah rumah tangga berbasis masyarakat di Kelurahan Batu Piring, Kecamatan Paringin Selatan, Kabupaten Balangan. Penelitian dilakukan melalui wawancara, observasi, dan dokumentasi terhadap 12 informan untuk mengetahui tingkat partisipasi masyarakat dalam pengelolaan sampah. Hasil penelitian menunjukkan bahwa pengelolaan sampah masih belum optimal karena rendahnya kesadaran masyarakat dalam memilah sampah, kurangnya komunikasi dan kerja sama antara pemerintah, masyarakat, serta instansi terkait, dan terbatasnya sarana pendukung seperti alat pencacah sampah, mesin press, serta fasilitas pemilahan sampah. Faktor pendorong utama adalah kegiatan sosialisasi yang dilakukan pemerintah secara berkala, sedangkan solusi yang direkomendasikan meliputi peningkatan edukasi masyarakat, penyediaan fasilitas pengolahan sampah, pembentukan bank sampah, serta penguatan kolaborasi antara pemerintah dan masyarakat agar pengelolaan sampah rumah tangga menjadi lebih efektif dan berkelanjutan.', NULL, 'assets/uploads/ss_pdf_1785253293.pdf', 'assets/uploads/ss_cover_1785253293.png', NULL, NULL, 'Umum', 'sidescroll', '2026-07-28 15:41:33'),
(23, 'kerja  bakti', 'haha', NULL, NULL, 'assets/uploads/img1_1785855377_533.jpg', 'assets/uploads/img2_1785855377_810.jpg', NULL, 'Kegiatan', 'sorotan', '2026-08-04 14:56:17'),
(24, 'Reduce (Mengurangi)', 'Definisi: Langkah awal untuk membatasi timbulan sampah dari sumbernya dengan mengubah kebiasaan konsumsi sehari-hari.\r\nContoh Penerapan:\r\na. Membawa tas belanja pakai ulang saat berbelanja untuk menghindari kantong plastik sekali pakai.\r\nb. Memilih produk dengan kemasan yang dapat didaur ulang atau kemasan isi ulang (refill).\r\nc. Membawa botol minum dan wadah makanan sendiri guna mengurangi pembelian air kemasan plastik.', NULL, NULL, 'assets/uploads/img1_1785861724_857.jpg', NULL, NULL, 'Lingkungan', 'sorotan', '2026-08-04 16:55:55'),
(25, 'Reuse (Memakai Ulang)', 'Definisi: Menggunakan kembali barang-barang yang masih layak pakai sehingga tidak langsung dibuang menjadi sampah.\r\nContoh Penerapan:\r\na. Memanfaatkan botol plastik bekas untuk dijadikan pot tanaman hias di pekarangan rumah.\r\nb. Menggunakan kembali kardus atau wadah bekas kemasan untuk penyimpanan barang di rumah.\r\nc. Memanfaatkan pakaian lama yang sudah tidak dipakai sebagai kain lap bersih.', NULL, NULL, 'assets/uploads/img1_1785862235_917.jpg', NULL, NULL, 'Lingkungan', 'sorotan', '2026-08-04 16:56:10'),
(26, 'Recycle (Mendaur Ulang)', 'Definisi: Mengolah kembali sampah atau barang bekas melalui proses pengolahan tertentu menjadi produk baru yang bermanfaat.\r\nContoh Penerapan:\r\na. Mengolah sampah organik sisa makanan atau halaman menjadi kompos untuk pupuk tanaman.\r\nb. Menyetorkan sampah anorganik bernilai seperti botol plastik dan kertas ke bank sampah terdekat untuk didaur ulang menjadi barang kerajinan atau material baru.', NULL, NULL, 'assets/uploads/img1_1785862478_966.jpg', NULL, NULL, 'Lingkungan', 'sorotan', '2026-08-04 16:56:17'),
(27, 'Sampah Organik (Sampah Basah)', 'Definisi: Sampah yang berasal dari sisa makhluk hidup (alam) yang dapat membusuk atau terurai secara alami oleh mikroorganisme.\r\n\r\nJenis-jenisnya:\r\n1. Sisa makanan dan nasi.\r\n2. Kulit buah dan potongan sayuran.\r\n3. Daun kering, ranting pohon, dan bunga layu.\r\n\r\nCara Pengolahan / Penanganan:\r\n1. Dikumpulkan dalam wadah tertutup khusus sampah organik.\r\n2. Dapat diolah secara mandiri menjadi pupuk kompos atau pakan ternak (seperti maggot) untuk mengurangi beban pencemaran lingkungan.', NULL, NULL, 'assets/uploads/img1_1785863273_740.jpg', NULL, NULL, 'Kesehatan', 'sorotan', '2026-08-04 17:11:24'),
(28, 'Sampah B3 Rumah Tangga (Berbahaya & Beracun)', 'Definisi: Sampah sisa kegiatan rumah tangga yang mengandung bahan berbahaya atau beracun karena sifat kimia, toksisitas, atau mudah meledaknya.\r\n\r\nJenis-jenisnya di Rumah:\r\n1. Baterai bekas (remot, jam, atau telepon genggam).\r\n2. Lampu neon atau lampu bohlam bekas.\r\n3. Kaleng semprotan aerosol (pengharum ruangan, obat nyamuk semprot).\r\n4. Kemasan produk pembersih kimia (pemutih pakaian, cairan pembersih lantai).\r\n5. Termometer raksa yang rusak dan obat-obatan kedaluwarsa.\r\n\r\nCara Pengolahan / Penanganan:\r\n1. Jangan dicampur dengan sampah organik maupun anorganik biasa.\r\n2. Kumpulkan dalam wadah tertutup yang aman dan beri label penanda khusus.\r\n3. Serahkan ke fasilitas pengumpulan khusus sampah B3 atau drop box resmi (biasanya disediakan di fasilitas publik atau instansi tertentu) agar tidak mencemari tanah dan air.', NULL, NULL, 'assets/uploads/img1_1785863449_997.jpg', NULL, NULL, 'Kesehatan', 'sorotan', '2026-08-04 17:10:49'),
(29, 'Sampah Anorganik (Sampah Kering)', 'Definisi: Sampah yang berasal dari bahan-bahan non-hayati atau sintetis yang sulit atau bahkan tidak dapat terurai secara alami oleh alam.\r\n\r\nJenis-jenisnya:\r\n1. Botol, gelas, dan kantong plastik.\r\n2. Kaleng bekas minuman atau makanan, serta kemasan logam.\r\n3. Kertas, kardus, koran, dan majalah bekas.\r\n4. Pecahan kaca dan botol kaca.\r\n\r\nCara Pengolahan / Penanganan:\r\n1. Dikelompokkan dan dibersihkan terlebih dahulu dari sisa kotoran atau cairan.\r\n2. Disetorkan ke bank sampah terdekat atau dikumpulkan untuk didaur ulang menjadi barang bernilai guna maupun kerajinan tangan.', NULL, NULL, 'assets/uploads/img1_1785863605_617.jpg', NULL, NULL, 'Kesehatan', 'sorotan', '2026-08-04 17:13:25'),
(30, 'Pada hari Jum\'at, 10 Juli 2026 dilaksanakan peresmian KKN UBPK Desa Cikampek Barat 2026 yang bertempat di Kecamatan Cikampek dan dihadiri Camat Adi Firmansyah, S.H., M.M., serta jajaran staff di Kecamatan Cikampek.', 'Aktivitas dokumentasi', NULL, NULL, 'assets/uploads/mq_1785864918_65.jpeg', NULL, NULL, 'Umum', 'marquee', '2026-08-04 17:35:18'),
(42, 'Pada hari Selasa, 14 Juli 2026 telah dilaksanakannya kegiatan perkenalan dan sosialisasi kepada Desa Cikampek Barat yang bertempat di Aula Desa Cikampek Barat. Kegiatan dihadiri langsung Ibu Lurah Yuyun Yunengsih, A.Md., serta seluruh kepala dusun di Desa', 'Aktivitas dokumentasi', NULL, NULL, 'assets/uploads/mq_1785868099_15.jpeg', NULL, NULL, 'Umum', 'marquee', '2026-08-04 18:28:19'),
(43, 'Pada hari Kamis, 16 Juli 2026 prodi PGSD melaksanakan kegiatan Edukasi Pemilahan Sampah 3R untuk anak-anak kelas 3 di SDN 2 Cikampek Barat.', 'Aktivitas dokumentasi', NULL, NULL, 'assets/uploads/mq_1785868523_16.jpeg', NULL, NULL, 'Umum', 'marquee', '2026-08-04 18:35:23'),
(44, 'Pada hari Sabtu, 18 Juli 2026 kami melaksanakan kegiatan Sosialisasi Pengolahan Sampah Untuk Lingkungan Bersih terhadap warga dan beberapa tokoh masyarakat di Dusun III Suka Jadi yang didampingi langsung oleh Kepala Dusun Bapak Suhenda, S.Pdi..', 'Aktivitas dokumentasi', NULL, NULL, 'assets/uploads/mq_1785868830_93.jpeg', NULL, NULL, 'Umum', 'marquee', '2026-08-04 18:40:30');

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
(3, 'video_beranda', 'assets/videos/hero_1786042946.png'),
(7, 'video_sampah', 'assets/videos/profil_desa.mp4'),
(8, 'video_stunting', 'assets/videos/profil_desa.mp4'),
(9, 'hero_judul_sampah', 'Mengenal Konsep 3R: Kunci Pengelolaan Sampah Mandiri'),
(10, 'hero_desk_sampah', 'Pengelolaan sampah yang efektif dimulai dari kesadaran individu di tingkat rumah tangga. Melalui penerapan prinsip 3R (Reduce, Reuse, dan Recycle), kita dapat mengurangi volume sampah yang berakhir di tempat pembuangan akhir secara signifikan.'),
(11, 'hero_judul_stunting', 'Panduan Pemilahan Sampah Rumah Tangga'),
(12, 'hero_desk_stunting', 'Pemilahan sampah dari rumah adalah langkah awal yang paling krusial dalam menciptakan lingkungan yang bersih dan sehat. Dengan memilah sampah sejak dari sumbernya, kita membantu memudahkan proses pengolahan lanjutan, baik untuk pengomposan maupun daur ulang.'),
(14, 'stat_dusun', '6'),
(15, 'stat_rw', '10'),
(16, 'stat_rt', '91'),
(17, 'stat_program', '12'),
(19, 'marquee_judul', 'Process & Gallery Documentation'),
(20, 'marquee_desk', 'Alur kerja program kerja bakti, peninjauan berkala kesehatan lingkungan, serta arsip aktivitas KKN Informatika.'),
(21, 'sidescroll_judul', 'ARTIKEL TERKAIT'),
(22, 'sidescroll_desk', 'Ini Adalah Artikel Mengenai Edukasi Sampah'),
(23, 'footer_cta', 'Punya Ide atau Masalah Fasilitas di Wilayah Anda?'),
(24, 'footer_button', 'Hubungi / Ajukan Fasilitas Sekarang'),
(25, 'footer_creator', 'Kelompok KKN Informatika 2026'),
(290, 'stunting_total_balita', '5,000+'),
(291, 'stunting_persen_normal', '85%'),
(292, 'stunting_persen_stunting', '15%'),
(363, 'hero_judul_kegiatan', 'Dokumentasi & Galeri Kegiatan Desa'),
(364, 'hero_desk_kegiatan', 'Dalam halaman ini kita menampilkan rekam jejak aktivitas, gotong royong, dan laporan progres program kerja nyata di tengah masyarakat desa Cacacikampek Barat dari 8 Juli 2026 sampai dengan 8 Agustus 2026.'),
(365, 'video_beranda_kegiatan', 'https://www.youtube.com/embed/NujWx4XkrQQ');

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
-- Indeks untuk tabel `anggota_kkn`
--
ALTER TABLE `anggota_kkn`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT untuk tabel `anggota_kkn`
--
ALTER TABLE `anggota_kkn`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT untuk tabel `histori_perubahan`
--
ALTER TABLE `histori_perubahan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT untuk tabel `konten_edukasi`
--
ALTER TABLE `konten_edukasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT untuk tabel `laporan_warga`
--
ALTER TABLE `laporan_warga`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengaturan_website`
--
ALTER TABLE `pengaturan_website`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=625;

--
-- AUTO_INCREMENT untuk tabel `sorotan_informasi`
--
ALTER TABLE `sorotan_informasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
