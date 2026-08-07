<?php
session_start();
// Memanggil koneksi pusat dari folder utama (root)
include "../koneksi.php";

if (!isset($_SESSION['admin_logged'])) { 
    header('Location: login.php'); 
    exit; 
}

$notif = "";

// 1. PROSES HAPUS HISTORI LOG
if (isset($_GET['delete_histori'])) {
    $id_hapus = intval($_GET['delete_histori']);
    $query_hapus = mysqli_query($koneksi, "DELETE FROM histori_perubahan WHERE id = $id_hapus");
    if ($query_hapus) {
        header('Location: edit_beranda.php?status=deleted');
        exit;
    }
}

// 2. PROSES HAPUS KONTEN UTAMA
if (isset($_GET['delete_konten'])) {
    $id_konten = intval($_GET['delete_konten']);
    
    $get_file = mysqli_query($koneksi, "SELECT judul, foto1, file_pdf FROM konten_edukasi WHERE id = $id_konten");
    if ($row_file = mysqli_fetch_assoc($get_file)) {
        $judul_konten = mysqli_real_escape_string($koneksi, $row_file['judul']);
        
        if (!empty($row_file['foto1']) && file_exists("../" . $row_file['foto1'])) {
            unlink("../" . $row_file['foto1']);
        }
        if (!empty($row_file['file_pdf']) && file_exists("../" . $row_file['file_pdf'])) {
            unlink("../" . $row_file['file_pdf']);
        }
        
        $query_hapus_k = mysqli_query($koneksi, "DELETE FROM konten_edukasi WHERE id = $id_konten");
        if ($query_hapus_k) {
            mysqli_query($koneksi, "INSERT INTO histori_perubahan (aktivitas, waktu) VALUES ('Menghapus konten fisik dari website: $judul_konten', NOW())");
            header('Location: edit_beranda.php?status=konten_deleted');
            exit;
        }
    }
}

if (isset($_GET['status'])) {
    if ($_GET['status'] == 'deleted') {
        $notif = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 fw-bold' role='alert'>🗑️ Sukses! Data riwayat log berhasil dihapus.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } elseif ($_GET['status'] == 'konten_deleted') {
        $notif = "<div class='alert alert-warning alert-dismissible fade show border-0 shadow-sm rounded-4 fw-bold' role='alert'>🗑️ Sukses! Konten berhasil dihapus secara permanen dari website.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
}

// 3. PROSES SUBMIT FORM (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    if (isset($_POST['update_histori'])) {
        $id_histori = intval($_POST['id_histori']);
        $aktivitas_baru = mysqli_real_escape_string($koneksi, $_POST['aktivitas_histori']);
        
        $query_update_h = mysqli_query($koneksi, "UPDATE histori_perubahan SET aktivitas='$aktivitas_baru' WHERE id = $id_histori");
        if ($query_update_h) {
            $notif = "<div class='alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 fw-bold' role='alert'>📝 Sukses! Catatan riwayat berhasil diperbarui.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        }
    }
    
    if (isset($_POST['simpan_konfigurasi'])) {
        $perubahan = [];
        
        // 1. Update Teks Banner Hero Utama
        $judul = isset($_POST['hero_judul']) ? mysqli_real_escape_string($koneksi, $_POST['hero_judul']) : '';
        $deskripsi = isset($_POST['hero_deskripsi']) ? mysqli_real_escape_string($koneksi, $_POST['hero_deskripsi']) : '';
        
        if (!empty($judul)) {
            mysqli_query($koneksi, "UPDATE pengaturan_website SET nilai_pengaturan='$judul' WHERE kunci_pengaturan='hero_judul'");
        }
        if (!empty($deskripsi)) {
            mysqli_query($koneksi, "UPDATE pengaturan_website SET nilai_pengaturan='$deskripsi' WHERE kunci_pengaturan='hero_deskripsi'");
        }
        if (!empty($judul) || !empty($deskripsi)) {
            $perubahan[] = "Memperbarui teks Banner Hero Utama";
        }
        
        // 2. Update Data Angka Statistik
        $stat_dusun = isset($_POST['stat_dusun']) ? mysqli_real_escape_string($koneksi, $_POST['stat_dusun']) : '';
        $stat_rw = isset($_POST['stat_rw']) ? mysqli_real_escape_string($koneksi, $_POST['stat_rw']) : '';
        $stat_rt = isset($_POST['stat_rt']) ? mysqli_real_escape_string($koneksi, $_POST['stat_rt']) : '';
        $stat_program = isset($_POST['stat_program']) ? mysqli_real_escape_string($koneksi, $_POST['stat_program']) : '';
     
        mysqli_query($koneksi, "UPDATE pengaturan_website SET nilai_pengaturan='$stat_dusun' WHERE kunci_pengaturan='stat_dusun'");
        mysqli_query($koneksi, "UPDATE pengaturan_website SET nilai_pengaturan='$stat_rw' WHERE kunci_pengaturan='stat_rw'");
        mysqli_query($koneksi, "UPDATE pengaturan_website SET nilai_pengaturan='$stat_rt' WHERE kunci_pengaturan='stat_rt'");
        mysqli_query($koneksi, "UPDATE pengaturan_website SET nilai_pengaturan='$stat_program' WHERE kunci_pengaturan='stat_program'");
        $perubahan[] = "Memperbarui Angka Statistik Kelurahan";
     
        // 3. Update Marquee Head
        $marquee_judul = isset($_POST['marquee_judul']) ? mysqli_real_escape_string($koneksi, $_POST['marquee_judul']) : '';
        $marquee_desk = isset($_POST['marquee_desk']) ? mysqli_real_escape_string($koneksi, $_POST['marquee_desk']) : '';
        
        mysqli_query($koneksi, "INSERT INTO pengaturan_website (kunci_pengaturan, nilai_pengaturan) VALUES ('marquee_judul', '$marquee_judul') ON DUPLICATE KEY UPDATE nilai_pengaturan='$marquee_judul'");
        mysqli_query($koneksi, "INSERT INTO pengaturan_website (kunci_pengaturan, nilai_pengaturan) VALUES ('marquee_desk', '$marquee_desk') ON DUPLICATE KEY UPDATE nilai_pengaturan='$marquee_desk'");
        $perubahan[] = "Memperbarui Teks Head Galeri Berjalan (Marquee)";
     
        // 3b. Upload File Marquee
        if (isset($_FILES['marquee_file']) && $_FILES['marquee_file']['error'] == 0) {
            $mName = $_FILES['marquee_file']['name'];
            $mExt = strtolower(pathinfo($mName, PATHINFO_EXTENSION));
            $allowed_m = ['jpg', 'jpeg', 'png', 'webp', 'mp4'];
            $marquee_file_desc = isset($_POST['marquee_file_desc']) ? mysqli_real_escape_string($koneksi, $_POST['marquee_file_desc']) : 'Dokumentasi Kegiatan';
            
            if (in_array($mExt, $allowed_m)) {
                $mNewName = "mq_" . time() . "_" . rand(10,99) . "." . $mExt;
                $mTarget = "../assets/uploads/" . $mNewName;
                if (!is_dir("../assets/uploads/")) { mkdir("../assets/uploads/", 0755, true); }
                
                if (move_uploaded_file($_FILES['marquee_file']['tmp_name'], $mTarget)) {
                    $db_m_path = "assets/uploads/" . $mNewName;
                    mysqli_query($koneksi, "INSERT INTO konten_edukasi (judul, isi, kategori, jenis_konten, foto1, terakhir_diperbarui) VALUES ('$marquee_file_desc', 'Aktivitas dokumentasi', 'Umum', 'marquee', '$db_m_path', NOW())");
                    $perubahan[] = "Menambahkan media dokumentasi baru ke Marquee: " . $marquee_file_desc;
                }
            }
        }
     
        // 4. Update Side-Scroll Head & File Upload
        $sidescroll_judul = isset($_POST['sidescroll_judul']) ? mysqli_real_escape_string($koneksi, $_POST['sidescroll_judul']) : '';
        $sidescroll_desk = isset($_POST['sidescroll_desk']) ? mysqli_real_escape_string($koneksi, $_POST['sidescroll_desk']) : '';
        
        mysqli_query($koneksi, "INSERT INTO pengaturan_website (kunci_pengaturan, nilai_pengaturan) VALUES ('sidescroll_judul', '$sidescroll_judul') ON DUPLICATE KEY UPDATE nilai_pengaturan='$sidescroll_judul'");
        mysqli_query($koneksi, "INSERT INTO pengaturan_website (kunci_pengaturan, nilai_pengaturan) VALUES ('sidescroll_desk', '$sidescroll_desk') ON DUPLICATE KEY UPDATE nilai_pengaturan='$sidescroll_desk'");
        $perubahan[] = "Memperbarui Teks Head Seksi Slide Horizontal (Side-Scroll)";
     
        // PROSES UPLOAD COVER & PDF SIDE-SCROLL
        $sidescroll_file_title = isset($_POST['sidescroll_file_title']) ? mysqli_real_escape_string($koneksi, $_POST['sidescroll_file_title']) : 'Artikel Terkait';
        $sidescroll_file_desc = isset($_POST['sidescroll_file_desc']) ? mysqli_real_escape_string($koneksi, $_POST['sidescroll_file_desc']) : '';
        
        $path_cover = "";
        $path_pdf = "";
        $has_upload = false;

        if (isset($_FILES['sidescroll_cover']) && $_FILES['sidescroll_cover']['error'] == 0) {
            $cName = $_FILES['sidescroll_cover']['name'];
            $cExt = strtolower(pathinfo($cName, PATHINFO_EXTENSION));
            if (in_array($cExt, ['jpg', 'jpeg', 'png', 'webp'])) {
                $cNewName = "ss_cover_" . time() . "." . $cExt;
                if (!is_dir("../assets/uploads/")) { mkdir("../assets/uploads/", 0755, true); }
                if (move_uploaded_file($_FILES['sidescroll_cover']['tmp_name'], "../assets/uploads/" . $cNewName)) {
                    $path_cover = "assets/uploads/" . $cNewName;
                    $has_upload = true;
                }
            }
        }

        if (isset($_FILES['sidescroll_pdf']) && $_FILES['sidescroll_pdf']['error'] == 0) {
            $pName = $_FILES['sidescroll_pdf']['name'];
            $pExt = strtolower(pathinfo($pName, PATHINFO_EXTENSION));
            if ($pExt === 'pdf') {
                $pNewName = "ss_pdf_" . time() . "." . $pExt;
                if (!is_dir("../assets/uploads/")) { mkdir("../assets/uploads/", 0755, true); }
                if (move_uploaded_file($_FILES['sidescroll_pdf']['tmp_name'], "../assets/uploads/" . $pNewName)) {
                    $path_pdf = "assets/uploads/" . $pNewName;
                    $has_upload = true;
                }
            }
        }

        if ($has_upload) {
            mysqli_query($koneksi, "INSERT INTO konten_edukasi (judul, isi, kategori, jenis_konten, foto1, file_pdf, terakhir_diperbarui) VALUES ('$sidescroll_file_title', '$sidescroll_file_desc', 'Umum', 'sidescroll', '$path_cover', '$path_pdf', NOW())");
            $perubahan[] = "Menambahkan artikel/dokumen baru ke Side-Scroll: " . $sidescroll_file_title;
        }
     
        // 5. Update Footer
        $footer_cta = isset($_POST['footer_cta']) ? mysqli_real_escape_string($koneksi, $_POST['footer_cta']) : '';
        $footer_button = isset($_POST['footer_button']) ? mysqli_real_escape_string($koneksi, $_POST['footer_button']) : '';
        $footer_creator = isset($_POST['footer_creator']) ? mysqli_real_escape_string($koneksi, $_POST['footer_creator']) : '';
        
        mysqli_query($koneksi, "INSERT INTO pengaturan_website (kunci_pengaturan, nilai_pengaturan) VALUES ('footer_cta', '$footer_cta') ON DUPLICATE KEY UPDATE nilai_pengaturan='$footer_cta'");
        mysqli_query($koneksi, "INSERT INTO pengaturan_website (kunci_pengaturan, nilai_pengaturan) VALUES ('footer_button', '$footer_button') ON DUPLICATE KEY UPDATE nilai_pengaturan='$footer_button'");
        mysqli_query($koneksi, "INSERT INTO pengaturan_website (kunci_pengaturan, nilai_pengaturan) VALUES ('footer_creator', '$footer_creator') ON DUPLICATE KEY UPDATE nilai_pengaturan='$footer_creator'");
        $perubahan[] = "Memperbarui Teks Komponen Footer";
     
        // 6. Upload Hero Media
        if (isset($_FILES['file_video_upload']) && $_FILES['file_video_upload']['error'] == 0) {
            $fileName = $_FILES['file_video_upload']['name'];
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            if (in_array($fileExt, ['mp4', 'webm', 'ogg', 'jpg', 'jpeg', 'png', 'webp'])) {
                $newName = "hero_" . time() . "." . $fileExt;
                if (!is_dir("../assets/videos/")) { mkdir("../assets/videos/", 0755, true); }
                if (move_uploaded_file($_FILES['file_video_upload']['tmp_name'], "../assets/videos/" . $newName)) {
                    $db_path = "assets/videos/" . $newName;
                    mysqli_query($koneksi, "UPDATE pengaturan_website SET nilai_pengaturan='$db_path' WHERE kunci_pengaturan='video_beranda'");
                    $perubahan[] = "Mengubah media Banner Hero";
                }
            }
        }

        if (!empty($perubahan)) {
            $aktivitas_gabungan = implode(", ", $perubahan);
            mysqli_query($koneksi, "INSERT INTO histori_perubahan (aktivitas, waktu) VALUES ('$aktivitas_gabungan', NOW())");
        }
     
        $notif = "<div class='alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 fw-bold' role='alert'>🎉 Sukses! Perubahan berhasil disimpan.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
}

// AMBIL DATA AKTIF
$res_judul = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='hero_judul'"));
$res_deskripsi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='hero_deskripsi'"));
$res_video = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='video_beranda'"));
$res_dusun = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='stat_dusun'"));
$res_rw = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='stat_rw'"));
$res_rt = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='stat_rt'"));
$res_program = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='stat_program'"));
$res_mq_judul = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='marquee_judul'"));
$res_mq_desk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='marquee_desk'"));
$res_ss_judul = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='sidescroll_judul'"));
$res_ss_desk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='sidescroll_desk'"));
$res_ft_cta = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='footer_cta'"));
$res_ft_btn = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='footer_button'"));
$res_ft_crt = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='footer_creator'"));
 
$db_judul = $res_judul ? $res_judul['nilai_pengaturan'] : '';
$db_deskripsi = $res_deskripsi ? $res_deskripsi['nilai_pengaturan'] : '';
$db_video = $res_video ? $res_video['nilai_pengaturan'] : '';
$db_dusun = $res_dusun ? $res_dusun['nilai_pengaturan'] : '120+';
$db_rw = $res_rw ? $res_rw['nilai_pengaturan'] : '35';
$db_rt = $res_rt ? $res_rt['nilai_pengaturan'] : '250+';
$db_program = $res_program ? $res_program['nilai_pengaturan'] : '15';
$db_mq_judul = $res_mq_judul ? $res_mq_judul['nilai_pengaturan'] : '';
$db_mq_desk = $res_mq_desk ? $res_mq_desk['nilai_pengaturan'] : '';
$db_ss_judul = $res_ss_judul ? $res_ss_judul['nilai_pengaturan'] : '';
$db_ss_desk = $res_ss_desk ? $res_ss_desk['nilai_pengaturan'] : '';
$db_ft_cta = $res_ft_cta ? $res_ft_cta['nilai_pengaturan'] : '';
$db_ft_btn = $res_ft_btn ? $res_ft_btn['nilai_pengaturan'] : '';
$db_ft_crt = $res_ft_crt ? $res_ft_crt['nilai_pengaturan'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Beranda & Statistik - Panel Admin</title>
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
                <li><a href="edit_beranda.php" class="nav-link active">🎬 Edit Beranda</a></li>
                <li><a href="edit_kegiatan.php" class="nav-link">📸 Kegiatan Desa</a></li>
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
                    <h2 class="fw-bold m-0 text-dark fs-3">Pengaturan Utama Beranda & Komponen</h2>
                    <p class="text-muted small m-0">Kendalikan visual banner hero, statistik, teks galeri berjalan, seksi slide scroll, dan footer utama.</p>
                </div>
                <a href="../index.php" target="_blank" class="btn btn-outline-primary btn-sm fw-bold rounded-pill px-3 py-2 align-self-start align-self-md-auto">Buka Beranda User 🌐</a>
            </div>

            <?php echo $notif; ?>

            <form action="edit_beranda.php" method="POST" enctype="multipart/form-data">
                
                <!-- SEKSI 1 -->
                <div class="card p-4 shadow-sm bg-white card-custom mb-4">
                    <h5 class="fw-bold text-dark mb-3">🎬 1. Komponen Visual Banner Utama (Hero)</h5>
                    <hr class="mt-0 mb-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">Judul Utama Banner:</label>
                        <input type="text" name="hero_judul" class="form-control py-2.5 rounded-3" value="<?php echo htmlspecialchars($db_judul); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">Deskripsi Sub-Judul:</label>
                        <textarea name="hero_deskripsi" class="form-control rounded-3" rows="3" required><?php echo htmlspecialchars($db_deskripsi); ?></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold text-secondary small">Upload Berkas Video (.mp4) atau Foto (.jpg, .png) Latar Hero Baru:</label>
                        <input type="file" name="file_video_upload" class="form-control py-2" accept="video/mp4, image/*">
                        <div class="form-text text-muted small mt-2">
                            Jalur berkas media aktif saat ini: <code class="text-primary"><?php echo htmlspecialchars($db_video); ?></code>
                        </div>
                    </div>
                </div>

                <!-- SEKSI 2 -->
                <div class="card p-4 shadow-sm bg-white card-custom mb-4">
                    <h5 class="fw-bold text-dark mb-3">📊 2. Manajemen Angka Statistik Kelurahan</h5>
                    <hr class="mt-0 mb-4">
                    <div class="row g-3">
                        <div class="col-md-3 col-6">
                            <label class="form-label fw-bold text-success small">Jumlah Dusun:</label>
                            <input type="text" name="stat_dusun" class="form-control text-center py-2.5 fw-bold" value="<?php echo htmlspecialchars($db_dusun); ?>" required>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label fw-bold text-primary small">Jumlah RW:</label>
                            <input type="text" name="stat_rw" class="form-control text-center py-2.5 fw-bold" value="<?php echo htmlspecialchars($db_rw); ?>" required>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label fw-bold text-warning small">Jumlah RT:</label>
                            <input type="text" name="stat_rt" class="form-control text-center py-2.5 fw-bold" value="<?php echo htmlspecialchars($db_rt); ?>" required>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label fw-bold text-danger small">Jumlah Program:</label>
                            <input type="text" name="stat_program" class="form-control text-center py-2.5 fw-bold" value="<?php echo htmlspecialchars($db_program); ?>" required>
                        </div>
                    </div>
                </div>

                <!-- SEKSI 3 -->
                <div class="card p-4 shadow-sm bg-white card-custom mb-4">
                    <h5 class="fw-bold text-dark mb-3">⚙️ 3. Judul & Deskripsi Seksi Galeri Berjalan (Marquee)</h5>
                    <hr class="mt-0 mb-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">Judul Seksi Galeri:</label>
                        <input type="text" name="marquee_judul" class="form-control py-2.5 rounded-3" value="<?php echo htmlspecialchars($db_mq_judul); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">Deskripsi Seksi Galeri:</label>
                        <textarea name="marquee_desk" class="form-control rounded-3" rows="2" required><?php echo htmlspecialchars($db_mq_desk); ?></textarea>
                    </div>
                    
                    <div class="p-3 bg-light rounded-3 border mb-3">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-success small"><i class="bi bi-plus-circle-fill"></i> Tambah File Foto/Video Baru ke Galeri Dokumentasi:</label>
                            <input type="file" name="marquee_file" class="form-control py-2 bg-white" accept="image/*, video/mp4">
                        </div>
                        <div>
                            <label class="form-label fw-bold text-secondary small">Teks Keterangan Foto / Video:</label>
                            <input type="text" name="marquee_file_desc" class="form-control py-2" placeholder="Masukkan keterangan gambar...">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-bold text-dark small"><i class="bi bi-images me-1"></i> Daftar Media Marquee Aktif di Website:</label>
                        <ul class="list-group rounded-3 small">
                            <?php 
                            $q_list_mq = mysqli_query($koneksi, "SELECT id, judul, foto1 FROM konten_edukasi WHERE jenis_konten='marquee' ORDER BY id DESC");
                            if (mysqli_num_rows($q_list_mq) > 0):
                                while($item_mq = mysqli_fetch_assoc($q_list_mq)):
                            ?>
                                <li class="list-group-item d-flex flex-column flex-sm-row justify-content-between align-items-sm-center bg-white py-2 gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="../<?php echo $item_mq['foto1']; ?>" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                        <span class="fw-medium text-dark text-break"><?php echo htmlspecialchars($item_mq['judul']); ?></span>
                                    </div>
                                    <a href="edit_beranda.php?delete_konten=<?php echo $item_mq['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 fw-semibold align-self-start align-self-sm-auto" onclick="return confirm('Apakah Anda yakin ingin menghapus media ini dari Marquee?')">
                                        <i class="bi bi-trash3-fill me-1"></i> Hapus
                                    </a>
                                </li>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <li class="list-group-item text-muted text-center py-2">Belum ada media Marquee yang diunggah.</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <!-- SEKSI 4 -->
                <div class="card p-4 shadow-sm bg-white card-custom mb-4">
                    <h5 class="fw-bold text-dark mb-3">📖 4. Judul & Deskripsi Seksi Slide Horizontal (Side-Scroll)</h5>
                    <hr class="mt-0 mb-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">Judul Seksi Slideshow:</label>
                        <input type="text" name="sidescroll_judul" class="form-control py-2.5 rounded-3" value="<?php echo htmlspecialchars($db_ss_judul); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">Deskripsi Seksi Slideshow:</label>
                        <textarea name="sidescroll_desk" class="form-control rounded-3" rows="2" required><?php echo htmlspecialchars($db_ss_desk); ?></textarea>
                    </div>
                    
                    <div class="p-3 bg-light rounded-3 border mb-3">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-plus-circle-fill text-success me-1"></i> Tambah Artikel / Dokumen Baru</h6>
                        
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-primary small">
                                    <i class="bi bi-image me-1"></i> 1. Gambar Sampul Cover Artikel (Opsional):
                                </label>
                                <input type="file" name="sidescroll_cover" class="form-control py-2 bg-white" accept="image/*">
                                <small class="text-muted d-block mt-1">Gunakan foto/banner visual agar tampilan tidak kosong.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-danger small">
                                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> 2. Berkas Dokumen PDF Artikel (Opsional):
                                </label>
                                <input type="file" name="sidescroll_pdf" class="form-control py-2 bg-white" accept="application/pdf">
                                <small class="text-muted d-block mt-1">Diunggah jika artikel memiliki lampiran file PDF.</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">Judul Keterangan Artikel / Dokumen:</label>
                            <input type="text" name="sidescroll_file_title" class="form-control py-2" placeholder="Masukkan judul artikel...">
                        </div>
                        <div>
                            <label class="form-label fw-bold text-secondary small">Penjelasan Singkat Artikel:</label>
                            <textarea name="sidescroll_file_desc" class="form-control" rows="2" placeholder="Tuliskan rangkuman isi artikel..."></textarea>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-bold text-dark small"><i class="bi bi-journal-bookmark-fill me-1"></i> Daftar Artikel Side-Scroll Aktif di Website:</label>
                        <ul class="list-group rounded-3 small">
                            <?php 
                            $q_list_ss = mysqli_query($koneksi, "SELECT id, judul, foto1, file_pdf FROM konten_edukasi WHERE jenis_konten='sidescroll' ORDER BY id DESC");
                            if (mysqli_num_rows($q_list_ss) > 0):
                                while($item_ss = mysqli_fetch_assoc($q_list_ss)):
                            ?>
                                <li class="list-group-item d-flex flex-column flex-sm-row justify-content-between align-items-sm-center bg-white py-2 gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if (!empty($item_ss['foto1']) && file_exists("../" . $item_ss['foto1'])): ?>
                                            <img src="../<?php echo $item_ss['foto1']; ?>" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                        <?php else: ?>
                                            <span class="badge bg-danger rounded p-2"><i class="bi bi-file-earmark-pdf fs-6"></i> PDF</span>
                                        <?php endif; ?>
                                        <span class="fw-medium text-dark text-break"><?php echo htmlspecialchars($item_ss['judul']); ?></span>
                                    </div>
                                    <a href="edit_beranda.php?delete_konten=<?php echo $item_ss['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 fw-semibold align-self-start align-self-sm-auto" onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini dari Side-Scroll?')">
                                        <i class="bi bi-trash3-fill me-1"></i> Hapus
                                    </a>
                                </li>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <li class="list-group-item text-muted text-center py-2">Belum ada artikel Side-Scroll yang diunggah.</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <!-- SEKSI 5 -->
                <div class="card p-4 shadow-sm bg-white card-custom mb-4">
                    <h5 class="fw-bold text-dark mb-3">🗃️ 5. Manajemen Teks Komponen Footer Premium Dark</h5>
                    <hr class="mt-0 mb-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">Kalimat CTA Footer (Teks Putih Besar):</label>
                        <input type="text" name="footer_cta" class="form-control py-2.5 rounded-3" value="<?php echo htmlspecialchars($db_ft_cta); ?>" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6 col-12">
                            <label class="form-label fw-bold text-secondary small">Teks Tombol Kapsul:</label>
                            <input type="text" name="footer_button" class="form-control py-2.5 rounded-3" value="<?php echo htmlspecialchars($db_ft_btn); ?>" required>
                        </div>
                        <div class="col-md-6 col-12">
                            <label class="form-label fw-bold text-secondary small">Teks Sub-Keterangan Kreator:</label>
                            <input type="text" name="footer_creator" class="form-control py-2.5 rounded-3" value="<?php echo htmlspecialchars($db_ft_crt); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 mb-5">
                    <button type="submit" name="simpan_konfigurasi" class="btn btn-success fw-bold p-3 rounded-3 shadow-lg">
                        <i class="bi bi-save-fill"></i> Simpan & Terapkan Seluruh Konfigurasi Halaman Depan
                    </button>
                </div>
            </form>

            <!-- LOG HISTORI -->
            <div class="card p-4 shadow-sm bg-white card-custom">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                    <h5 class="fw-bold text-dark m-0"><i class="bi bi-clock-history text-success"></i> Log Riwayat Perubahan Aktivitas</h5>
                    <span class="badge bg-secondary rounded-pill align-self-start align-self-sm-auto">Data Terpisah Dinamis</span>
                </div>
                <hr class="mt-0 mb-3">
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light text-secondary small fw-bold">
                            <tr>
                                <th style="width: 80px;">ID Log</th>
                                <th>Aktivitas Perubahan Data</th>
                                <th style="width: 200px;">Waktu Eksekusi</th>
                                <th style="width: 150px;" class="text-center">Aksi Manajerial</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <?php 
                            $query_tampil_h = mysqli_query($koneksi, "SELECT * FROM histori_perubahan ORDER BY id DESC");
                            if (mysqli_num_rows($query_tampil_h) > 0):
                                while ($row_h = mysqli_fetch_assoc($query_tampil_h)):
                            ?>
                                <tr>
                                    <td class="fw-bold text-muted">#<?php echo $row_h['id']; ?></td>
                                    <td class="fw-medium text-dark"><?php echo htmlspecialchars($row_h['aktivitas']); ?></td>
                                    <td class="text-secondary"><?php echo date('d M Y, H:i', strtotime($row_h['waktu'])); ?> WIB</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <button class="btn btn-sm btn-outline-warning rounded-3 px-2 py-1" data-bs-toggle="modal" data-bs-target="#editHistoriModal<?php echo $row_h['id']; ?>">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <a href="edit_beranda.php?delete_histori=<?php echo $row_h['id']; ?>" class="btn btn-sm btn-outline-danger rounded-3 px-2 py-1" onclick="return confirm('Apakah Anda yakin ingin menghapus data catatan riwayat ini?')">
                                                <i class="bi bi-trash-fill"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="editHistoriModal<?php echo $row_h['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content rounded-4 border-0 shadow">
                                            <div class="modal-header border-bottom-0 px-4 pt-4 pb-0">
                                                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-pencil-square text-warning"></i> Edit Catatan Riwayat Log</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="edit_beranda.php" method="POST">
                                                <div class="modal-body p-4">
                                                    <input type="hidden" name="id_histori" value="<?php echo $row_h['id']; ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold text-secondary">Deskripsi Aktivitas:</label>
                                                        <textarea name="aktivitas_histori" class="form-control rounded-3" rows="3" required><?php echo htmlspecialchars($row_h['aktivitas']); ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-top-0 px-4 pb-4 pt-0">
                                                    <button type="button" class="btn btn-light rounded-3 px-3 small" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" name="update_histori" class="btn btn-warning fw-bold text-dark rounded-3 px-4 small">Perbarui Log</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">📭 Belum ada riwayat aktivitas.</td>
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