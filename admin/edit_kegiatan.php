<?php
session_start();
// Memanggil koneksi pusat
include "../koneksi.php";

if (!isset($_SESSION['admin_logged'])) { 
    header('Location: login.php'); 
    exit; 
}

$notif = "";

// Buat folder penyimpanan file upload jika belum ada
$dir_uploads = "../assets/uploads/";
if (!is_dir($dir_uploads)) { mkdir($dir_uploads, 0755, true); }

// FUNGSI BANTUAN KONVERSI LINK YOUTUBE
function convertYouTubeUrl($url) {
    $url = trim($url);
    if (empty($url)) return '';
    if (strpos($url, 'embed') !== false) return $url;
    if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $url, $match)) return 'https://www.youtube.com/embed/' . $match[1];
    if (preg_match('/youtube\.com\/watch\?v=([a-zA-Z0-9_-]+)/', $url, $match)) return 'https://www.youtube.com/embed/' . $match[1];
    if (preg_match('/youtube\.com\/shorts\/([a-zA-Z0-9_-]+)/', $url, $match)) return 'https://www.youtube.com/embed/' . $match[1];
    return $url;
}

// 1. PROSES HAPUS KONTEN KEGIATAN
if (isset($_GET['delete_kegiatan'])) {
    $id_kegiatan = intval($_GET['delete_kegiatan']);
    $get_file = mysqli_query($koneksi, "SELECT judul, foto1, foto2, foto3, file_pdf FROM konten_edukasi WHERE id = $id_kegiatan AND kategori='Kegiatan'");
    if ($row_file = mysqli_fetch_assoc($get_file)) {
        $judul_kegiatan = mysqli_real_escape_string($koneksi, $row_file['judul']);
        foreach(['foto1', 'foto2', 'foto3', 'file_pdf'] as $col) {
            if (!empty($row_file[$col]) && file_exists("../" . $row_file[$col])) {
                unlink("../" . $row_file[$col]);
            }
        }
        $query_hapus = mysqli_query($koneksi, "DELETE FROM konten_edukasi WHERE id = $id_kegiatan AND kategori='Kegiatan'");
        if ($query_hapus) {
            mysqli_query($koneksi, "INSERT INTO histori_perubahan (aktivitas, waktu) VALUES ('Menghapus dokumentasi kegiatan: $judul_kegiatan', NOW())");
            header('Location: edit_kegiatan.php?status=deleted');
            exit;
        }
    }
}

if (isset($_GET['status']) && $_GET['status'] == 'deleted') {
    $notif = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 fw-bold' role='alert'>🗑️ Sukses! Dokumentasi kegiatan berhasil dihapus dari website.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
}

// Hapus media banner kegiatan
if (isset($_GET['delete_video_id'])) {
    $id_v_hapus = mysqli_real_escape_string($koneksi, $_GET['delete_video_id']);
    $res_path = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT video_banner FROM galeri_video_banner WHERE id='$id_v_hapus'"));
    if ($res_path && !str_contains($res_path['video_banner'], 'youtube.com') && file_exists("../" . $res_path['video_banner'])) { 
        @unlink("../" . $res_path['video_banner']); 
    }
    mysqli_query($koneksi, "DELETE FROM galeri_video_banner WHERE id='$id_v_hapus'");
    header('Location: edit_kegiatan.php?status=banner_deleted');
    exit;
}

if (isset($_GET['status']) && $_GET['status'] == 'banner_deleted') {
    $notif = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 fw-bold' role='alert'>🗑️ Sukses! Media banner kegiatan berhasil dihapus.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
}

// FUNGSI BANTUAN UPLOAD FILE LOKAL
function prosesUploadFile($fileField, $allowedExts, $targetDir, $prefix) {
    if (isset($_FILES[$fileField]) && $_FILES[$fileField]['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES[$fileField]['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowedExts)) {
            $newName = $prefix . "_" . time() . "_" . rand(100,999) . "." . $ext;
            if (move_uploaded_file($_FILES[$fileField]['tmp_name'], $targetDir . $newName)) {
                return "assets/uploads/" . $newName;
            }
        }
    }
    return null;
}

// 2. PROSES SUBMIT FORM
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['simpan_konfigurasi'])) {
        $perubahan = [];
        $hero_judul = mysqli_real_escape_string($koneksi, $_POST['hero_judul_kegiatan'] ?? '');
        $hero_desk = mysqli_real_escape_string($koneksi, $_POST['hero_desk_kegiatan'] ?? '');
        $youtube_link = trim($_POST['youtube_link'] ?? '');
        $keterangan_banner = mysqli_real_escape_string($koneksi, $_POST['keterangan_banner'] ?? '');
        
        mysqli_query($koneksi, "INSERT INTO pengaturan_website (kunci_pengaturan, nilai_pengaturan) VALUES ('hero_judul_kegiatan', '$hero_judul') ON DUPLICATE KEY UPDATE nilai_pengaturan='$hero_judul'");
        mysqli_query($koneksi, "INSERT INTO pengaturan_website (kunci_pengaturan, nilai_pengaturan) VALUES ('hero_desk_kegiatan', '$hero_desk') ON DUPLICATE KEY UPDATE nilai_pengaturan='$hero_desk'");
        $perubahan[] = "Memperbarui Teks Judul & Deskripsi Halaman Kegiatan";

        if (!empty($youtube_link)) {
            $embed_url = mysqli_real_escape_string($koneksi, convertYouTubeUrl($youtube_link));
            mysqli_query($koneksi, "INSERT INTO galeri_video_banner (kategori_halaman, video_banner, keterangan) VALUES ('kegiatan', '$embed_url', '$keterangan_banner')");
            $perubahan[] = "Menambahkan Link Banner YouTube Halaman Kegiatan";
        } elseif (isset($_FILES['file_foto_kegiatan']) && $_FILES['file_foto_kegiatan']['error'] == 0) {
            $fileExt = strtolower(pathinfo($_FILES['file_foto_kegiatan']['name'], PATHINFO_EXTENSION));
            if (in_array($fileExt, ['jpg', 'jpeg', 'png', 'webp'])) {
                $uniquename = "kegiatan_banner_foto_" . time() . "_" . rand(100,999) . "." . $fileExt;
                if (!is_dir("../assets/videos/")) { mkdir("../assets/videos/", 0755, true); }
                if (move_uploaded_file($_FILES['file_foto_kegiatan']['tmp_name'], "../assets/videos/" . $uniquename)) {
                    mysqli_query($koneksi, "INSERT INTO galeri_video_banner (kategori_halaman, video_banner, keterangan) VALUES ('kegiatan', 'assets/videos/$uniquename', '$keterangan_banner')");
                    $perubahan[] = "Menambahkan Foto Banner Halaman Kegiatan";
                }
            }
        }

        if (!empty($perubahan)) {
            mysqli_query($koneksi, "INSERT INTO histori_perubahan (aktivitas, waktu) VALUES ('" . implode(", ", $perubahan) . "', NOW())");
        }
        $notif = "<div class='alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 fw-bold' role='alert'>🎉 Sukses! Konfigurasi halaman kegiatan berhasil disimpan.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }

    if (isset($_POST['tambah_kegiatan'])) {
        $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
        $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
        $path_pdf = prosesUploadFile('file_pdf', ['pdf'], $dir_uploads, 'doc');
        $path_img1 = prosesUploadFile('foto1', ['jpg','jpeg','png','webp'], $dir_uploads, 'img1');
        $path_img2 = prosesUploadFile('foto2', ['jpg','jpeg','png','webp'], $dir_uploads, 'img2');
        $path_img3 = prosesUploadFile('foto3', ['jpg','jpeg','png','webp'], $dir_uploads, 'img3');
        
        $q = "INSERT INTO konten_edukasi (judul, isi, kategori, jenis_konten, foto1, foto2, foto3, file_pdf, terakhir_diperbarui) VALUES ('$judul', '$isi', 'Kegiatan', 'sorotan', " . ($path_img1 ? "'$path_img1'" : "NULL") . ", " . ($path_img2 ? "'$path_img2'" : "NULL") . ", " . ($path_img3 ? "'$path_img3'" : "NULL") . ", " . ($path_pdf ? "'$path_pdf'" : "NULL") . ", NOW())";
        if (mysqli_query($koneksi, $q)) {
            mysqli_query($koneksi, "INSERT INTO histori_perubahan (aktivitas, waktu) VALUES ('Menambahkan dokumentasi kegiatan baru: $judul', NOW())");
            $notif = "<div class='alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 fw-bold' role='alert'>🎉 Sukses! Dokumentasi kegiatan baru berhasil dipublikasikan.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        }
    }
}

$res_judul = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='hero_judul_kegiatan'"));
$res_desk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='hero_desk_kegiatan'"));
$db_judul = $res_judul['nilai_pengaturan'] ?? 'Dokumentasi & Galeri Kegiatan Desa';
$db_desk = $res_desk['nilai_pengaturan'] ?? 'Rekam jejak aktivitas, gotong royong, dan laporan progres program kerja nyata di tengah masyarakat desa.';
$list_video_database = mysqli_query($koneksi, "SELECT * FROM galeri_video_banner WHERE kategori_halaman='kegiatan' ORDER BY id ASC");
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Kegiatan Desa - Panel Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        .sidebar { background: #0f172a; min-height: 100vh; color: white; padding-top: 20px; position: fixed; width: 260px; z-index: 1000; }
        .sidebar .nav-link { color: #94a3b8; padding: 12px 20px; font-weight: 600; border-radius: 8px; margin: 4px 15px; text-decoration: none; display: block; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #1e293b; color: #22c55e; }
        .card-custom { border-radius: 16px; border: 1px solid #e2e8f0; }
        .main-content { margin-left: 260px; width: calc(100% - 260px); }
        @media (max-width: 991.98px) {
            .sidebar { position: relative; width: 100%; min-height: auto; }
            .main-content { margin-left: 0; width: 100%; padding: 20px !important; }
        }
    </style>
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- SIDEBAR -->
        <div class="col-lg-2 px-0 sidebar shadow">
            <div class="text-center mb-4 px-3"><h4 class="fw-bold text-success m-0">Edukasi Sampah Admin</h4></div>
            <ul class="nav flex-column">
                <li><a href="dashboard.php" class="nav-link">📋 Daftar Laporan</a></li>
                <li><a href="edit_beranda.php" class="nav-link">🎬 Edit Beranda</a></li>
                <li><a href="edit_kegiatan.php" class="nav-link active">📸 Kegiatan Desa</a></li>
                <li><a href="edit_sampah.php" class="nav-link">🧹 Edukasi Sampah</a></li>
                <li><a href="edit_stunting.php" class="nav-link">🩺 Edukasi Stunting</a></li>
                <li><a href="edit_myfamily.php" class="nav-link">👥 Kelola MYfamily</a></li>
                <li><hr class="dropdown-divider bg-secondary my-3 mx-3"></li>
                <li><a href="logout.php" class="nav-link text-danger">Logout 🚪</a></li>
            </ul>
        </div>
          
        <!-- KONTEN UTAMA -->
        <div class="col-lg-10 p-4 p-md-5 main-content">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <h2 class="fw-bold m-0 text-dark fs-3">Pengaturan Halaman & Galeri Kegiatan Desa</h2>
                    <p class="text-muted small m-0">Sesuaikan tajuk utama, banner YouTube, serta tambah/hapus dokumentasi laporan kegiatan lapangan.</p>
                </div>
                <a href="../kegiatan.php" target="_blank" class="btn btn-outline-primary btn-sm fw-bold rounded-pill px-3 py-2 align-self-start align-self-md-auto">Buka Halaman Kegiatan 🌐</a>
            </div>

            <?php echo $notif; ?>

            <!-- FORM 1: PENGATURAN TEKS UTAMA & LINK BANNER YOUTUBE -->
            <div class="card p-4 shadow-sm bg-white card-custom mb-4">
                <h5 class="fw-bold text-dark mb-3">🎬 Pengaturan Teks & Banner YouTube Halaman Kegiatan</h5>
                <hr class="mt-0 mb-4">
                <form action="edit_kegiatan.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">Judul Utama Halaman:</label>
                        <input type="text" name="hero_judul_kegiatan" class="form-control py-2 rounded-3" value="<?php echo htmlspecialchars($db_judul); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">Deskripsi Sub-Judul:</label>
                        <textarea name="hero_desk_kegiatan" class="form-control rounded-3" rows="3" required><?php echo htmlspecialchars($db_desk); ?></textarea>
                    </div>
                    
                    <div class="p-3 bg-light rounded-3 border mb-3">
                        <h6 class="fw-bold text-success mb-2"><i class="bi bi-plus-circle-fill"></i> Tambah Media Baru ke Banner (Link YouTube / Foto)</h6>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-danger"><i class="bi bi-youtube me-1"></i> Link URL Video YouTube:</label>
                            <input type="url" name="youtube_link" class="form-control bg-white" placeholder="Contoh: https://www.youtube.com/watch?v=xxxxxx atau https://youtu.be/xxxxxx">
                        </div>
                        <div class="mb-3 text-center text-muted fw-bold small">- ATAU -</div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Upload Foto Banner Pendukung:</label>
                            <input type="file" name="file_foto_kegiatan" class="form-control bg-white" accept="image/*">
                        </div>
                        <div>
                            <label class="form-label small fw-bold text-secondary">Keterangan / Judul Materi Berkas Ini:</label>
                            <input type="text" name="keterangan_banner" class="form-control bg-white" placeholder="Contoh: Dokumentasi Gotong Royong Warga Desa">
                        </div>
                    </div>

                    <!-- DAFTAR MEDIA BANNER AKTIF -->
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-dark"><i class="bi bi-play-circle-fill me-1"></i> Daftar Media Banner Aktif:</label>
                        <div class="row g-3">
                            <?php while($vrow = mysqli_fetch_assoc($list_video_database)): 
                                $is_yt = (strpos($vrow['video_banner'], 'youtube.com/embed') !== false || strpos($vrow['video_banner'], 'youtu.be') !== false);
                                $is_vid = preg_match('/\.(mp4)$/i', $vrow['video_banner']);
                            ?>
                                <div class="col-md-4">
                                    <div class="card h-100 border shadow-sm rounded-3 overflow-hidden">
                                        <div style="height: 140px; background: #000; display: flex; align-items: center; justify-content: center; position: relative;">
                                            <?php if($is_yt): ?>
                                                <iframe src="<?php echo htmlspecialchars($vrow['video_banner']); ?>" class="w-100 h-100 border-0" style="pointer-events: none;"></iframe>
                                            <?php elseif($is_vid): ?>
                                                <video src="../<?php echo $vrow['video_banner']; ?>" class="w-100 h-100 object-fit-cover"></video>
                                            <?php else: ?>
                                                <img src="../<?php echo $vrow['video_banner']; ?>" class="w-100 h-100 object-fit-cover">
                                            <?php endif; ?>
                                        </div>
                                        <div class="card-body p-2 d-flex flex-column justify-content-between">
                                            <p class="small text-muted mb-2 text-truncate"><?php echo !empty($vrow['keterangan']) ? htmlspecialchars($vrow['keterangan']) : 'Tanpa Keterangan'; ?></p>
                                            <a href="edit_kegiatan.php?delete_video_id=<?php echo $vrow['id']; ?>" class="btn btn-sm btn-outline-danger w-100 rounded-pill py-1 fw-bold" onclick="return confirm('Hapus media banner ini?')">Hapus Media</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="simpan_konfigurasi" class="btn btn-success fw-bold p-3 rounded-3 shadow-sm">
                            <i class="bi bi-save-fill me-1"></i> Simpan Konfigurasi Halaman Kegiatan
                        </button>
                    </div>
                </form>
            </div>

            <!-- FORM 2: TAMBAH DOKUMENTASI KEGIATAN BARU -->
            <div class="card p-4 shadow-sm bg-white card-custom mb-5">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-plus-circle-fill text-success me-1"></i> Tambah Laporan Dokumentasi Kegiatan Baru</h5>
                <hr class="mt-0 mb-4">
                <form action="edit_kegiatan.php" method="POST" enctype="multipart/form-data">
                    <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold text-secondary small">Judul Kegiatan / Program:</label>
                            <input type="text" name="judul" class="form-control py-2.5 rounded-3" placeholder="Contoh: Kerja Bakti Pembersihan Saluran Air RT 02" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">Penjelasan / Deskripsi Lengkap:</label>
                        <textarea name="isi" class="form-control rounded-3" rows="4" placeholder="Tuliskan laporan rinci mengenai pelaksanaan kegiatan..." required></textarea>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-success small">📸 Foto Utama (Wajib):</label>
                            <input type="file" name="foto1" class="form-control py-2 bg-light" accept="image/*" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-secondary small">📸 Foto Kedua (Opsional):</label>
                            <input type="file" name="foto2" class="form-control py-2 bg-light" accept="image/*">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-secondary small">📸 Foto Ketiga (Opsional):</label>
                            <input type="file" name="foto3" class="form-control py-2 bg-light" accept="image/*">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-danger small">📄 Lampiran PDF (Opsional):</label>
                            <input type="file" name="file_pdf" class="form-control py-2 bg-light" accept="application/pdf">
                        </div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="tambah_kegiatan" class="btn btn-success fw-bold py-3 rounded-3 shadow-sm">
                            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Publikasikan Kegiatan Sekarang 🚀
                        </button>
                    </div>
                </form>
            </div>

            <!-- TABEL DAFTAR KEGIATAN AKTIF -->
            <div class="card p-4 shadow-sm bg-white card-custom">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-card-checklist text-success me-1"></i> Daftar Dokumentasi Kegiatan Aktif</h5>
                <hr class="mt-0 mb-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light text-secondary small fw-bold">
                            <tr>
                                <th style="width: 80px;">Cover</th>
                                <th>Judul Kegiatan</th>
                                <th>Kategori</th>
                                <th style="width: 185px;">Waktu Publikasi</th>
                                <th style="width: 110px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <?php 
                            $query_tampil = mysqli_query($koneksi, "SELECT * FROM konten_edukasi WHERE kategori='Kegiatan' ORDER BY id DESC");
                            if (mysqli_num_rows($query_tampil) > 0):
                                while ($row_k = mysqli_fetch_assoc($query_tampil)):
                            ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($row_k['foto1']) && file_exists("../" . $row_k['foto1'])): ?>
                                            <img src="../<?php echo $row_k['foto1']; ?>" class="rounded-3 shadow-sm" style="width: 55px; height: 40px; object-fit: cover;">
                                        <?php else: ?>
                                            <span class="badge bg-secondary">No Photo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold text-dark"><?php echo htmlspecialchars($row_k['judul']); ?></td>
                                    <td><span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><?php echo htmlspecialchars($row_k['kategori']); ?></span></td>
                                    <td class="text-secondary"><?php echo date('d M Y, H:i', strtotime($row_k['terakhir_diperbarui'])); ?></td>
                                    <td class="text-center">
                                        <a href="edit_kegiatan.php?delete_kegiatan=<?php echo $row_k['id']; ?>" class="btn btn-sm btn-outline-danger rounded-3 px-3 py-1 fw-semibold" onclick="return confirm('Apakah Anda yakin ingin menghapus dokumentasi kegiatan ini?')">
                                            <i class="bi bi-trash3-fill"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">📭 Belum ada dokumentasi kegiatan tersimpan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>