<?php
session_start();
$host = "localhost"; $user = "root";
$pass = ""; $db = "db_desa_sehat";
$koneksi = mysqli_connect($host, $user, $pass, $db);
 
if (!isset($_SESSION['admin_logged'])) { header('Location: login.php'); exit; }
 
$notif = "";
 
// Buat folder penyimpanan jika belum ada di laptop
$dir_video = "../assets/videos/";
$dir_uploads = "../assets/uploads/";
if (!is_dir($dir_video)) { mkdir($dir_video, 0755, true); }
if (!is_dir($dir_uploads)) { mkdir($dir_uploads, 0755, true); }
 
/* ========================================================
   PROSES 1: UPDATE TEKS BANNER & TAMBAH VIDEO/FOTO BANNER + 3 INDIKATOR PERSENTASE
======================================================== */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_banner_stunting'])) {
    $judul_banner = mysqli_real_escape_string($koneksi, $_POST['hero_judul_stunting']);
    $desk_banner = mysqli_real_escape_string($koneksi, $_POST['hero_desk_stunting']);
    $keterangan_banner = isset($_POST['keterangan_banner']) ? mysqli_real_escape_string($koneksi, $_POST['keterangan_banner']) : '';
    
    // Ambil input nilai data infografis persentase baru
    $stunting_total = isset($_POST['stunting_total_balita']) ? mysqli_real_escape_string($koneksi, $_POST['stunting_total_balita']) : '0';
    $stunting_normal = isset($_POST['stunting_persen_normal']) ? mysqli_real_escape_string($koneksi, $_POST['stunting_persen_normal']) : '0%';
    $stunting_kasus = isset($_POST['stunting_persen_stunting']) ? mysqli_real_escape_string($koneksi, $_POST['stunting_persen_stunting']) : '0%';
     
    mysqli_query($koneksi, "UPDATE pengaturan_website SET nilai_pengaturan='$judul_banner' WHERE kunci_pengaturan='hero_judul_stunting'");
    mysqli_query($koneksi, "UPDATE pengaturan_website SET nilai_pengaturan='$desk_banner' WHERE kunci_pengaturan='hero_desk_stunting'");
    
    // Upsert key indikator metrics ke dalam database pengaturan website
    mysqli_query($koneksi, "INSERT INTO pengaturan_website (kunci_pengaturan, nilai_pengaturan) VALUES ('stunting_total_balita', '$stunting_total') ON DUPLICATE KEY UPDATE nilai_pengaturan='$stunting_total'");
    mysqli_query($koneksi, "INSERT INTO pengaturan_website (kunci_pengaturan, nilai_pengaturan) VALUES ('stunting_persen_normal', '$stunting_normal') ON DUPLICATE KEY UPDATE nilai_pengaturan='$stunting_normal'");
    mysqli_query($koneksi, "INSERT INTO pengaturan_website (kunci_pengaturan, nilai_pengaturan) VALUES ('stunting_persen_stunting', '$stunting_kasus') ON DUPLICATE KEY UPDATE nilai_pengaturan='$stunting_kasus'");
 
    if (isset($_FILES['file_video_stunting']) && $_FILES['file_video_stunting']['error'] == 0) {
        $fileExt = strtolower(pathinfo($_FILES['file_video_stunting']['name'], PATHINFO_EXTENSION));
         
        $allowed_video = ['mp4'];
        $allowed_image = ['jpg', 'jpeg', 'png', 'webp'];
         
        if (in_array($fileExt, $allowed_video) || in_array($fileExt, $allowed_image)) {
            $prefix_type = in_array($fileExt, $allowed_video) ? "video_" : "foto_";
            $uniquename = "stunting_banner_" . $prefix_type . time() . "_" . rand(100,999) . "." . $fileExt;
             
            if (move_uploaded_file($_FILES['file_video_stunting']['tmp_name'], $dir_video . $uniquename)) {
                mysqli_query($koneksi, "INSERT INTO galeri_video_banner (kategori_halaman, video_banner, keterangan) VALUES ('stunting', 'assets/videos/$uniquename', '$keterangan_banner')");
                $notif = "<div class='alert alert-success border-0 shadow-sm rounded-4 fw-bold'>✅ Sukses memperbarui konfigurasi teks banner, indikator persentase, dan berkas multimedia baru!</div>";
            }
        } else {
            $notif = "<div class='alert alert-danger border-0 shadow-sm rounded-4 fw-bold'>❌ Format salah! Hanya menerima MP4 atau Foto (JPG, PNG, WEBP).</div>";
        }
    } else {
        $notif = "<div class='alert alert-success border-0 shadow-sm rounded-4 fw-bold'>✅ Sukses memperbarui komponen teks banner, deskripsi, dan 3 indikator persentase data!</div>";
    }
}
 
/* ========================================================
   FUNGSI BANTUAN UNTUK PROSES UPLOAD FILE LOKAL
======================================================== */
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
 
/* ========================================================
   PROSES 2: TERBITKAN ARTIKEL STUNTING BARU
======================================================== */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_article'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
     
    $path_pdf  = prosesUploadFile('file_pdf', ['pdf'], $dir_uploads, 'doc');
    $path_img1 = prosesUploadFile('foto1', ['jpg','jpeg','png','webp'], $dir_uploads, 'img1');
    $path_img2 = prosesUploadFile('foto2', ['jpg','jpeg','png','webp'], $dir_uploads, 'img2');
    $path_img3 = prosesUploadFile('foto3', ['jpg','jpeg','png','webp'], $dir_uploads, 'img3');
 
    $insert = mysqli_query($koneksi, "INSERT INTO konten_edukasi (judul, isi, kategori, jenis_konten, file_pdf, foto1, foto2, foto3) 
    VALUES ('$judul', '$isi', 'Kesehatan', 'sorotan', 
    " . ($path_pdf ? "'$path_pdf'" : "NULL") . ", 
    " . ($path_img1 ? "'$path_img1'" : "NULL") . ", 
    " . ($path_img2 ? "'$path_img2'" : "NULL") . ", 
    " . ($path_img3 ? "'$path_img3'" : "NULL") . ")");
     
    if ($insert) {
        $notif = "<div class='alert alert-success border-0 shadow-sm rounded-4 fw-bold'>🎉 Artikel Stunting Berhasil Diterbitkan dan Otomatis Masuk ke Sorotan Beranda!</div>";
    }
}
 
/* ========================================================
   PROSES 3: SIMPAN PERUBAHAN / UPDATE ARTIKEL STUNTING
======================================================== */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_article'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
     
    $old = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM konten_edukasi WHERE id='$id'"));
     
    $path_pdf  = prosesUploadFile('file_pdf', ['pdf'], $dir_uploads, 'doc') ?? $old['file_pdf'];
    $path_img1 = prosesUploadFile('foto1', ['jpg','jpeg','png','webp'], $dir_uploads, 'img1') ?? $old['foto1'];
    $path_img2 = prosesUploadFile('foto2', ['jpg','jpeg','png','webp'], $dir_uploads, 'img2') ?? $old['foto2'];
    $path_img3 = prosesUploadFile('foto3', ['jpg','jpeg','png','webp'], $dir_uploads, 'img3') ?? $old['foto3'];
 
    $update = mysqli_query($koneksi, "UPDATE konten_edukasi SET 
        judul='$judul', 
        isi='$isi',
        jenis_konten='sorotan',
        file_pdf=" . ($path_pdf ? "'$path_pdf'" : "NULL") . ",
        foto1=" . ($path_img1 ? "'$path_img1'" : "NULL") . ",
        foto2=" . ($path_img2 ? "'$path_img2'" : "NULL") . ",
        foto3=" . ($path_img3 ? "'$path_img3'" : "NULL") . " 
        WHERE id='$id' AND kategori='Kesehatan'");
         
    if ($update) {
        $notif = "<div class='alert alert-success border-0 shadow-sm rounded-4 fw-bold'>✏️ Artikel Stunting Berhasil Diperbarui & Disinkronkan!</div>";
    }
}
 
/* ========================================================
   PROSES 4: HAPUS ARTIKEL & MEDIA BANNER STUNTING
======================================================== */
if (isset($_GET['delete_id'])) {
    $id_hapus = mysqli_real_escape_string($koneksi, $_GET['delete_id']);
    $old = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM konten_edukasi WHERE id='$id_hapus'"));
    if ($old) {
        foreach (['file_pdf', 'foto1', 'foto2', 'foto3'] as $f) {
            if (!empty($old[$f]) && file_exists("../" . $old[$f])) { @unlink("../" . $old[$f]); }
        }
    }
    mysqli_query($koneksi, "DELETE FROM konten_edukasi WHERE id='$id_hapus' AND kategori='Kesehatan'");
}
 
if (isset($_GET['delete_video_id'])) {
    $id_v_hapus = mysqli_real_escape_string($koneksi, $_GET['delete_video_id']);
    $res_path = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT video_banner FROM galeri_video_banner WHERE id='$id_v_hapus'"));
    if ($res_path && file_exists("../" . $res_path['video_banner'])) { @unlink("../" . $res_path['video_banner']); }
    mysqli_query($koneksi, "DELETE FROM galeri_video_banner WHERE id='$id_v_hapus'");
}
 
// BATCH LOAD DATA LOKAL UNTUK PREVIEW VALUE INPUT DI HALAMAN ADMIN
$keys_load = ['hero_judul_stunting', 'hero_desk_stunting', 'stunting_total_balita', 'stunting_persen_normal', 'stunting_persen_stunting'];
$quoted_load = "'" . implode("','", $keys_load) . "'";
$query_load_settings = mysqli_query($koneksi, "SELECT kunci_pengaturan, nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan IN ($quoted_load)");

$adm_settings = [];
while ($row_adm = mysqli_fetch_assoc($query_load_settings)) {
    $adm_settings[$row_adm['kunci_pengaturan']] = $row_adm['nilai_pengaturan'];
}

$list_video_database = mysqli_query($koneksi, "SELECT * FROM galeri_video_banner WHERE kategori_halaman='stunting' ORDER BY id ASC");
$query_stunting = mysqli_query($koneksi, "SELECT * FROM konten_edukasi WHERE kategori='Kesehatan' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Materi Stunting Kelurahan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        .sidebar { background: #0f172a; min-height: 100vh; color: white; padding-top: 20px; position: fixed; width: inherit; }
        .sidebar .nav-link { color: #94a3b8; padding: 12px 20px; font-weight: 600; border-radius: 8px; margin: 4px 15px; text-decoration: none; display: block; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #1e293b; color: #22c55e; }
        .editor-card { background: white; border-radius: 16px; border: 1px solid #e2e8f0; padding: 25px; margin-bottom: 25px; }
        .main-content { margin-left: 16.66667%; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 px-0 sidebar shadow">
            <div class="text-center mb-4"><h4 class="fw-bold text-success m-0">Edukasi Sampah  Admin</h4></div>
            <ul class="nav flex-column">
                <li><a href="dashboard.php" class="nav-link">📋 Daftar Laporan</a></li>
                <li><a href="edit_beranda.php" class="nav-link">🎬 Edit Beranda</a></li>
                <li><a href="edit_kegiatan.php" class="nav-link">📸 Kegiatan Desa</a></li>
                <li><a href="edit_sampah.php" class="nav-link">🧹 Edukasi Sampah</a></li>
                <li><a href="edit_stunting.php" class="nav-link active">🩺 Edukasi Stunting</a></li>
                <li><hr class="dropdown-divider bg-secondary my-3 mx-3"></li>
                <li><a href="logout.php" class="nav-link text-danger">Logout 🚪</a></li>
            </ul>
        </div>
         
        <!-- KONTEN UTAMA -->
        <div class="col-md-9 col-lg-10 p-5 main-content">
            <h2 class="fw-bold mb-4">🩺 Kelola Materi Edukasi Stunting & Gizi Anak</h2>
            <?php echo $notif; ?>
 
            <div class="editor-card border-top border-4 border-success">
                <h5 class="fw-bold text-dark mb-3">🎬 1. Pengaturan Banner Judul & Media Halaman Stunting</h5>
                <form action="edit_stunting.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-muted">Judul Banner:</label>
                        <input type="text" name="hero_judul_stunting" class="form-control" value="<?php echo htmlspecialchars($adm_settings['hero_judul_stunting'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-muted">Deskripsi Banner:</label>
                        <textarea name="hero_desk_stunting" class="form-control" rows="2" required><?php echo htmlspecialchars($adm_settings['hero_desk_stunting'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Tambah Berkas Media Banner (.mp4 / Foto):</label>
                        <input type="file" name="file_video_stunting" class="form-control" accept="video/mp4, image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Keterangan/Ringkasan Materi Video Stunting:</label>
                        <input type="text" name="keterangan_banner" class="form-control" placeholder="Contoh: Video pemenuhan nutrisi MPASI 4 bintang balita...">
                    </div>

                    <!-- SEKSI INPUT CRUD BARU: Mengelola 3 Indikator Data Statistik Persentase Halaman Stunting -->
                    <div class="p-3 bg-light rounded-4 border mb-4">
                        <div class="fw-bold text-dark small mb-3"><i class="bi bi-graph-up-arrow text-success"></i> Manajemen Infografis Angka & Persentase Data Balita (Sesuai Gambar)</div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-secondary">Total Balita Terdata:</label>
                                <input type="text" name="stunting_total_balita" class="form-control bg-white fw-bold text-center text-dark" value="<?php echo htmlspecialchars($adm_settings['stunting_total_balita'] ?? '5,000+'); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-success">Persentase Balita Normal:</label>
                                <input type="text" name="stunting_persen_normal" class="form-control bg-white fw-bold text-center text-success" value="<?php echo htmlspecialchars($adm_settings['stunting_persen_normal'] ?? '85%'); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-danger">Persentase Balita Stunting:</label>
                                <input type="text" name="stunting_persen_stunting" class="form-control bg-white fw-bold text-center text-danger" value="<?php echo htmlspecialchars($adm_settings['stunting_persen_stunting'] ?? '15%'); ?>" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" name="save_banner_stunting" class="btn btn-success btn-sm fw-bold px-4">💾 Update Konfigurasi Banner & Infografis</button>
                </form>
                <div class="mt-3">
                    <?php while($vrow = mysqli_fetch_assoc($list_video_database)): ?>
                        <?php 
                            $file_name = basename($vrow['video_banner']);
                            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                            $icon = in_array($ext, ['mp4']) ? "📹" : "🖼️";
                            $ket_badge = !empty($vrow['keterangan']) ? " — 📝 " . htmlspecialchars($vrow['keterangan']) : "";
                        ?>
                        <span class="badge bg-secondary p-2 me-2 mb-1">
                            <?php echo $icon . " " . $file_name . $ket_badge; ?> 
                            <a href="edit_stunting.php?delete_video_id=<?php echo $vrow['id']; ?>" class="text-danger fw-bold ms-2" onclick="return confirm('Hapus media ini dari banner?');" style="text-decoration:none;">X</a>
                        </span>
                    <?php endwhile; ?>
                </div>
            </div>
 
            <div class="editor-card mt-4">
                <h5 class="fw-bold text-success mb-3">➕ 2. Terbitkan Artikel Materi Stunting Baru (1-3 Foto & PDF)</h5>
                <hr>
                <form action="edit_stunting.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3"><label class="form-label small fw-bold">Judul Artikel:</label><input type="text" name="judul" class="form-control" placeholder="Judul Penyuluhan Stunting..." required></div>
                    <div class="mb-3"><label class="form-label small fw-bold">Isi Kandungan Edukasi:</label><textarea name="isi" class="form-control" rows="4" placeholder="Ketik panduan gizi lengkap..." required></textarea></div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6"><label class="form-label small fw-bold text-danger">📁 Upload Dokumen Lampiran (Wajib PDF - Opsional):</label><input type="file" name="file_pdf" class="form-control" accept=".pdf"></div>
                        <div class="col-md-6"></div>
                        <div class="col-md-4"><label class="form-label small text-muted fw-bold">🖼️ Input Foto Ke-1:</label><input type="file" name="foto1" class="form-control" accept="image/*"></div>
                        <div class="col-md-4"><label class="form-label small text-muted fw-bold">🖼️ Input Foto Ke-2 (Boleh Kosong):</label><input type="file" name="foto2" class="form-control" accept="image/*"></div>
                        <div class="col-md-4"><label class="form-label small text-muted fw-bold">🖼️ Input Foto Ke-3 (Boleh Kosong):</label><input type="file" name="foto3" class="form-control" accept="image/*"></div>
                    </div>
                    <button type="submit" name="add_article" class="btn btn-success fw-bold px-4">🚀 Terbitkan Artikel Lengkap</button>
                </form>
            </div>
 
            <h4 class="fw-bold mt-5 mb-3">📝 3. Manajemen Editor Artikel Terpasang</h4>
            <?php while($row = mysqli_fetch_assoc($query_stunting)): ?>
                <div class="editor-card border-start border-4 border-success bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-dark">ID: <?php echo $row['id']; ?></span>
                        <a href="edit_stunting.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger py-1" onclick="return confirm('Hapus artikel ini beserta file fisiknya?');">🗑️ Hapus</a>
                    </div>
                    <form action="edit_stunting.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        <div class="mb-2"><input type="text" name="judul" class="form-control fw-bold" value="<?php echo htmlspecialchars($row['judul']); ?>"></div>
                        <div class="mb-2"><textarea name="isi" class="form-control small" rows="3"><?php echo htmlspecialchars($row['isi']); ?></textarea></div>
                         
                        <div class="row g-2 mb-3 bg-light p-2 rounded-3">
                            <div class="col-md-6"><label class="small text-muted d-block">File PDF aktif: <?php echo $row['file_pdf'] ? "<span class='text-success fw-bold'>Ada</span>" : "Kosong"; ?></label><input type="file" name="file_pdf" class="form-control form-control-sm" accept=".pdf"></div>
                            <div class="col-md-2"><label class="small text-muted d-block">Ganti Foto 1:</label><input type="file" name="foto1" class="form-control form-control-sm" accept="image/*"></div>
                            <div class="col-md-2"><label class="small text-muted d-block">Ganti Foto 2:</label><input type="file" name="foto2" class="form-control form-control-sm" accept="image/*"></div>
                            <div class="col-md-2"><label class="small text-muted d-block">Ganti Foto 3:</label><input type="file" name="foto3" class="form-control form-control-sm" accept="image/*"></div>
                        </div>
                        <button type="submit" name="update_article" class="btn btn-sm btn-dark px-3">Update Perubahan</button>
                    </form>
                </div>
            <?php endwhile; ?>
        </div>
         
    </div>
</div>
</body>
</html>