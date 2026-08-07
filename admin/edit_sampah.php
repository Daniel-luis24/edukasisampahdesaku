<?php
session_start();
// Memanggil koneksi pusat dari folder utama (root)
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

/* ========================================================
   PROSES 1: UPDATE TEKS BANNER & TAMBAH LINK YOUTUBE / FOTO BANNER
======================================================== */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_banner_sampah'])) {
    $judul_banner = mysqli_real_escape_string($koneksi, $_POST['hero_judul_sampah']);
    $desk_banner = mysqli_real_escape_string($koneksi, $_POST['hero_desk_sampah']);
    $keterangan_banner = isset($_POST['keterangan_banner']) ? mysqli_real_escape_string($koneksi, $_POST['keterangan_banner']) : '';
    $youtube_link = isset($_POST['youtube_link']) ? trim($_POST['youtube_link']) : '';
     
    mysqli_query($koneksi, "UPDATE pengaturan_website SET nilai_pengaturan='$judul_banner' WHERE kunci_pengaturan='hero_judul_sampah'");
    mysqli_query($koneksi, "UPDATE pengaturan_website SET nilai_pengaturan='$desk_banner' WHERE kunci_pengaturan='hero_desk_sampah'");

    if (!empty($youtube_link)) {
        $embed_url = mysqli_real_escape_string($koneksi, convertYouTubeUrl($youtube_link));
        mysqli_query($koneksi, "INSERT INTO galeri_video_banner (kategori_halaman, video_banner, keterangan) VALUES ('sampah', '$embed_url', '$keterangan_banner')");
        $notif = "<div class='alert alert-success border-0 shadow-sm rounded-4 fw-bold'>✅ Sukses menambahkan link YouTube banner baru!</div>";
    } 
    elseif (isset($_FILES['file_foto_sampah']) && $_FILES['file_foto_sampah']['error'] == 0) {
        $fileExt = strtolower(pathinfo($_FILES['file_foto_sampah']['name'], PATHINFO_EXTENSION));
        $allowed_image = ['jpg', 'jpeg', 'png', 'webp'];
         
        if (in_array($fileExt, $allowed_image)) {
            $uniquename = "sampah_banner_foto_" . time() . "_" . rand(100,999) . "." . $fileExt;
            if (move_uploaded_file($_FILES['file_foto_sampah']['tmp_name'], "../assets/videos/" . $uniquename)) {
                mysqli_query($koneksi, "INSERT INTO galeri_video_banner (kategori_halaman, video_banner, keterangan) VALUES ('sampah', 'assets/videos/$uniquename', '$keterangan_banner')");
                $notif = "<div class='alert alert-success border-0 shadow-sm rounded-4 fw-bold'>✅ Sukses menambahkan foto banner baru!</div>";
            }
        } else {
            $notif = "<div class='alert alert-danger border-0 shadow-sm rounded-4 fw-bold'>❌ Format salah! Foto harus berformat JPG, PNG, atau WEBP.</div>";
        }
    } else {
        $notif = "<div class='alert alert-success border-0 shadow-sm rounded-4 fw-bold'>✅ Sukses memperbarui komponen teks banner sampah!</div>";
    }
}

/* FUNGSI BANTUAN UPLOAD FILE LOKAL */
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

/* PROSES 2: TERBITKAN ARTIKEL SAMPAH BARU */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_article'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
     
    $path_pdf  = prosesUploadFile('file_pdf', ['pdf'], $dir_uploads, 'doc');
    $path_img1 = prosesUploadFile('foto1', ['jpg','jpeg','png','webp'], $dir_uploads, 'img1');
    $path_img2 = prosesUploadFile('foto2', ['jpg','jpeg','png','webp'], $dir_uploads, 'img2');
    $path_img3 = prosesUploadFile('foto3', ['jpg','jpeg','png','webp'], $dir_uploads, 'img3');

    $insert = mysqli_query($koneksi, "INSERT INTO konten_edukasi (judul, isi, kategori, jenis_konten, file_pdf, foto1, foto2, foto3) 
    VALUES ('$judul', '$isi', 'Lingkungan', 'sorotan', " . ($path_pdf ? "'$path_pdf'" : "NULL") . ", " . ($path_img1 ? "'$path_img1'" : "NULL") . ", " . ($path_img2 ? "'$path_img2'" : "NULL") . ", " . ($path_img3 ? "'$path_img3'" : "NULL") . ")");
     
    if ($insert) {
        $notif = "<div class='alert alert-success border-0 shadow-sm rounded-4 fw-bold'>🎉 Artikel Sampah Berhasil Diterbitkan!</div>";
    }
}

/* PROSES 3: UPDATE ARTIKEL */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_article'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
     
    $old = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM konten_edukasi WHERE id='$id'"));
     
    $path_pdf  = prosesUploadFile('file_pdf', ['pdf'], $dir_uploads, 'doc') ?? $old['file_pdf'];
    $path_img1 = prosesUploadFile('foto1', ['jpg','jpeg','png','webp'], $dir_uploads, 'img1') ?? $old['foto1'];
    $path_img2 = prosesUploadFile('foto2', ['jpg','jpeg','png','webp'], $dir_uploads, 'img2') ?? $old['foto2'];
    $path_img3 = prosesUploadFile('foto3', ['jpg','jpeg','png','webp'], $dir_uploads, 'img3') ?? $old['foto3'];

    $update = mysqli_query($koneksi, "UPDATE konten_edukasi SET judul='$judul', isi='$isi', jenis_konten='sorotan', file_pdf=" . ($path_pdf ? "'$path_pdf'" : "NULL") . ", foto1=" . ($path_img1 ? "'$path_img1'" : "NULL") . ", foto2=" . ($path_img2 ? "'$path_img2'" : "NULL") . ", foto3=" . ($path_img3 ? "'$path_img3'" : "NULL") . " WHERE id='$id' AND kategori='Lingkungan'");
          
    if ($update) {
        $notif = "<div class='alert alert-success border-0 shadow-sm rounded-4 fw-bold'>✏️ Artikel Berhasil Diperbarui!</div>";
    }
}

/* PROSES 4: HAPUS */
if (isset($_GET['delete_id'])) {
    $id_hapus = mysqli_real_escape_string($koneksi, $_GET['delete_id']);
    $old = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM konten_edukasi WHERE id='$id_hapus'"));
    if ($old) {
        foreach (['file_pdf', 'foto1', 'foto2', 'foto3'] as $f) {
            if (!empty($old[$f]) && file_exists("../" . $old[$f])) { @unlink("../" . $old[$f]); }
        }
    }
    mysqli_query($koneksi, "DELETE FROM konten_edukasi WHERE id='$id_hapus' AND kategori='Lingkungan'");
}

if (isset($_GET['delete_video_id'])) {
    $id_v_hapus = mysqli_real_escape_string($koneksi, $_GET['delete_video_id']);
    $res_path = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT video_banner FROM galeri_video_banner WHERE id='$id_v_hapus'"));
    if ($res_path && !str_contains($res_path['video_banner'], 'youtube.com') && file_exists("../" . $res_path['video_banner'])) { 
        @unlink("../" . $res_path['video_banner']); 
    }
    mysqli_query($koneksi, "DELETE FROM galeri_video_banner WHERE id='$id_v_hapus'");
}

$res_judul = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='hero_judul_sampah'"));
$res_desk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='hero_desk_sampah'"));
$list_video_database = mysqli_query($koneksi, "SELECT * FROM galeri_video_banner WHERE kategori_halaman='sampah' ORDER BY id ASC");
$query_sampah = mysqli_query($koneksi, "SELECT * FROM konten_edukasi WHERE kategori='Lingkungan' ORDER BY id DESC");
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Materi Sampah Lengkap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        .sidebar { background: #0f172a; min-height: 100vh; color: white; padding-top: 20px; position: fixed; width: 260px; z-index: 1000; }
        .sidebar .nav-link { color: #94a3b8; padding: 12px 20px; font-weight: 600; border-radius: 8px; margin: 4px 15px; text-decoration: none; display: block; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #1e293b; color: #22c55e; }
        .editor-card { background: white; border-radius: 16px; border: 1px solid #e2e8f0; padding: 25px; margin-bottom: 25px; }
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
                <li><a href="edit_kegiatan.php" class="nav-link">📸 Kegiatan Desa</a></li>
                <li><a href="edit_sampah.php" class="nav-link active">🧹 Edukasi Sampah</a></li>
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
                    <h2 class="fw-bold m-0 text-dark fs-3">Kelola Edukasi Kebersihan & Sampah</h2>
                    <p class="text-muted small m-0">Kendalikan teks banner, galeri video YouTube/foto, dan terbitkan artikel edukasi lingkungan.</p>
                </div>
                <a href="../sampah.php" target="_blank" class="btn btn-outline-primary btn-sm fw-bold rounded-pill px-3 py-2 align-self-start align-self-md-auto">Buka Halaman Sampah 🌐</a>
            </div>

            <?php echo $notif; ?>

            <!-- BAGIAN 1: EDIT BANNER & GALERI MULTIMEDIA -->
            <div class="editor-card shadow-sm">
                <h4 class="fw-bold text-dark mb-3">🎬 Pengaturan Banner & Galeri Multimedia Sampah</h4>
                <hr class="mb-4">
                <form action="edit_sampah.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Judul Banner Utama:</label>
                        <input type="text" name="hero_judul_sampah" class="form-control rounded-3 py-2" value="<?php echo htmlspecialchars($res_judul['nilai_pengaturan'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Deskripsi Banner:</label>
                        <textarea name="hero_desk_sampah" class="form-control rounded-3" rows="3" required><?php echo htmlspecialchars($res_desk['nilai_pengaturan'] ?? ''); ?></textarea>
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
                            <input type="file" name="file_foto_sampah" class="form-control bg-white" accept="image/*">
                        </div>
                        <div>
                            <label class="form-label small fw-bold text-secondary">Keterangan / Judul Materi Berkas Ini:</label>
                            <input type="text" name="keterangan_banner" class="form-control bg-white" placeholder="Contoh: Proses Pemilahan Sampah Organik di TPS Desa">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-dark"><i class="bi bi-play-circle-fill me-1"></i> Daftar Media Banner Aktif:</label>
                        <div class="row g-3">
                            <?php while($vid = mysqli_fetch_assoc($list_video_database)): 
                                $is_yt = (strpos($vid['video_banner'], 'youtube.com/embed') !== false || strpos($vid['video_banner'], 'youtu.be') !== false);
                                $is_vid = preg_match('/\.(mp4)$/i', $vid['video_banner']);
                            ?>
                                <div class="col-md-4">
                                    <div class="card h-100 border shadow-sm rounded-3 overflow-hidden">
                                        <div style="height: 140px; background: #000; display: flex; align-items: center; justify-content: center; position: relative;">
                                            <?php if($is_yt): ?>
                                                <iframe src="<?php echo htmlspecialchars($vid['video_banner']); ?>" class="w-100 h-100 border-0" style="pointer-events: none;"></iframe>
                                            <?php elseif($is_vid): ?>
                                                <video src="../<?php echo $vid['video_banner']; ?>" class="w-100 h-100 object-fit-cover"></video>
                                            <?php else: ?>
                                                <img src="../<?php echo $vid['video_banner']; ?>" class="w-100 h-100 object-fit-cover">
                                            <?php endif; ?>
                                        </div>
                                        <div class="card-body p-2 d-flex flex-column justify-content-between">
                                            <p class="small text-muted mb-2 text-truncate"><?php echo !empty($vid['keterangan']) ? htmlspecialchars($vid['keterangan']) : 'Tanpa Keterangan'; ?></p>
                                            <a href="edit_sampah.php?delete_video_id=<?php echo $vid['id']; ?>" class="btn btn-sm btn-outline-danger w-100 rounded-pill py-1 fw-bold" onclick="return confirm('Hapus media banner ini?')">Hapus Media</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="save_banner_sampah" class="btn btn-success fw-bold py-3 rounded-3 shadow-sm">Simpan Perubahan Banner 🚀</button>
                    </div>
                </form>
            </div>

            <!-- BAGIAN 2: TERBITKAN ARTIKEL KNOWLEDGE / CASE STUDY BARU -->
            <div class="editor-card shadow-sm">
                <h4 class="fw-bold text-dark mb-3">✍️ Terbitkan Artikel / Modul Edukasi Sampah Baru</h4>
                <hr class="mb-4">
                <form action="edit_sampah.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Judul Artikel / Case Study:</label>
                        <input type="text" name="judul" class="form-control rounded-3 py-2" placeholder="Contoh: Pengelolaan Bank Sampah Mandiri di Dusun Krajan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Isi Pembahasan Lengkap (Challenge & Solution):</label>
                        <textarea name="isi" class="form-control rounded-3" rows="6" placeholder="Tuliskan detail pembahasan materi edukasi..." required></textarea>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-success">📸 Foto Utama 1 (Wajib):</label>
                            <input type="file" name="foto1" class="form-control bg-light" accept="image/*" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">📸 Foto Pendukung 2:</label>
                            <input type="file" name="foto2" class="form-control bg-light" accept="image/*">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary">📸 Foto Pendukung 3:</label>
                            <input type="file" name="foto3" class="form-control bg-light" accept="image/*">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-danger">📄 Lampiran Dokumen PDF:</label>
                            <input type="file" name="file_pdf" class="form-control bg-light" accept="application/pdf">
                        </div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="add_article" class="btn btn-dark fw-bold py-3 rounded-3 shadow-sm">Terbitkan Artikel Sekarang 🚀</button>
                    </div>
                </form>
            </div>

            <!-- BAGIAN 3: DAFTAR ARTIKEL SAMPAH YANG AKTIF -->
            <div class="editor-card shadow-sm">
                <h4 class="fw-bold text-dark mb-3">📚 Daftar Artikel Edukasi Sampah Aktif</h4>
                <hr class="mb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light text-secondary small fw-bold">
                            <tr>
                                <th style="width: 70px;">Cover</th>
                                <th>Judul Artikel</th>
                                <th style="width: 180px;" class="text-center">Aksi Manajemen</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <?php while($art = mysqli_fetch_assoc($query_sampah)): ?>
                            <tr>
                                <td>
                                    <?php if(!empty($art['foto1'])): ?>
                                        <img src="../<?php echo $art['foto1']; ?>" class="rounded-3 shadow-sm" style="width: 50px; height: 35px; object-fit: cover;">
                                    <?php else: ?>
                                        <span class="badge bg-secondary">No Img</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-dark"><?php echo htmlspecialchars($art['judul']); ?></td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <button class="btn btn-sm btn-outline-warning rounded-3 px-3 py-1 fw-semibold" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $art['id']; ?>">Edit</button>
                                        <a href="edit_sampah.php?delete_id=<?php echo $art['id']; ?>" class="btn btn-sm btn-outline-danger rounded-3 px-3 py-1 fw-semibold" onclick="return confirm('Hapus artikel ini?')">Hapus</a>
                                    </div>
                                </td>
                            </tr>

                            <!-- MODAL EDIT ARTIKEL -->
                            <div class="modal fade" id="editModal<?php echo $art['id']; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content rounded-4 border-0 shadow">
                                        <div class="modal-header border-bottom-0 p-4 pb-0">
                                            <h5 class="fw-bold text-dark m-0">Edit Artikel: <?php echo htmlspecialchars($art['judul']); ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="edit_sampah.php" method="POST" enctype="multipart/form-data">
                                            <div class="modal-body p-4">
                                                <input type="hidden" name="id" value="<?php echo $art['id']; ?>">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-secondary">Judul Artikel:</label>
                                                    <input type="text" name="judul" class="form-control rounded-3 py-2" value="<?php echo htmlspecialchars($art['judul']); ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-secondary">Isi Artikel:</label>
                                                    <textarea name="isi" class="form-control rounded-3" rows="5" required><?php echo htmlspecialchars($art['isi']); ?></textarea>
                                                </div>
                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label small fw-bold text-success">Ganti Foto 1:</label>
                                                        <input type="file" name="foto1" class="form-control bg-light" accept="image/*">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label small fw-bold text-secondary">Ganti Foto 2:</label>
                                                        <input type="file" name="foto2" class="form-control bg-light" accept="image/*">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label small fw-bold text-secondary">Ganti Foto 3:</label>
                                                        <input type="file" name="foto3" class="form-control bg-light" accept="image/*">
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-danger">Ganti Berkas PDF:</label>
                                                    <input type="file" name="file_pdf" class="form-control bg-light" accept="application/pdf">
                                                </div>
                                            </div>
                                            <div class="modal-footer border-top-0 p-4 pt-0">
                                                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" name="update_article" class="btn btn-success fw-bold rounded-3 px-4">Simpan Perubahan ✏️</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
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