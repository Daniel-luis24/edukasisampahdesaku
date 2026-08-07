<?php
session_start();
$host = "localhost"; $user = "root";
$pass = ""; $db = "db_desa_sehat";
$koneksi = mysqli_connect($host, $user, $pass, $db);
 
if (!isset($_SESSION['admin_logged'])) { 
    header('Location: login.php'); 
    exit; 
}
 
$notif = "";
$dir_uploads = "../assets/uploads/";
if (!is_dir($dir_uploads)) { mkdir($dir_uploads, 0755, true); }
 
// Pastikan tabel dan kolom lengkap
$cek_tabel = mysqli_query($koneksi, "SHOW TABLES LIKE 'anggota_kkn'");
if(mysqli_num_rows($cek_tabel) == 0) {
    mysqli_query($koneksi, "CREATE TABLE anggota_kkn (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(150) NOT NULL,
        divisi VARCHAR(100) NOT NULL,
        jabatan VARCHAR(150) NOT NULL,
        foto VARCHAR(255) NULL,
        quote TEXT NULL
    )");
}
 
// 1. PROSES TAMBAH ANGGOTA KKN BARU
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_anggota'])) {
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $divisi = mysqli_real_escape_string($koneksi, $_POST['divisi']);
    $jabatan= mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    $quote  = mysqli_real_escape_string($koneksi, $_POST['quote']);
    
    // Upload Media (Bisa Foto JPG/PNG, GIF, atau Video Pendek MP4 untuk Loop)
    $foto_path = "";
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'mp4', 'webm'])) {
            $newName = "fam_media_" . time() . "_" . rand(100,999) . "." . $ext;
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $dir_uploads . $newName)) {
                $foto_path = "assets/uploads/" . $newName;
            }
        }
    }
 
    $query_insert = mysqli_query($koneksi, "INSERT INTO anggota_kkn (nama, divisi, jabatan, foto, quote) VALUES ('$nama', '$divisi', '$jabatan', '$foto_path', '$quote')");
    if ($query_insert) {
        $notif = "<div class='alert alert-success alert-dismissible fade show rounded-4 shadow-sm fw-bold border-0' role='alert'>🎉 Sukses! Anggota baru berhasil ditambahkan.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
}
 
// 2. PROSES HAPUS ANGGOTA KKN
if (isset($_GET['delete_id'])) {
    $id_hapus = intval($_GET['delete_id']);
    $get_img = mysqli_query($koneksi, "SELECT foto FROM anggota_kkn WHERE id = $id_hapus");
    if ($row_img = mysqli_fetch_assoc($get_img)) {
        if (!empty($row_img['foto']) && file_exists("../" . $row_img['foto'])) {
            @unlink("../" . $row_img['foto']);
        }
    }
    mysqli_query($koneksi, "DELETE FROM anggota_kkn WHERE id = $id_hapus");
    header('Location: edit_myfamily.php?status=deleted');
    exit;
}
 
if (isset($_GET['status']) && $_GET['status'] == 'deleted') {
    $notif = "<div class='alert alert-danger alert-dismissible fade show rounded-4 shadow-sm fw-bold border-0' role='alert'>🗑️ Sukses! Anggota berhasil dihapus.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
}
 
$total_anggota = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM anggota_kkn"));
$query_all_anggota = mysqli_query($koneksi, "SELECT * FROM anggota_kkn ORDER BY FIELD(divisi, 'Ketua & Wakil Ketua', 'Sekretaris', 'Bendahara', 'Humas', 'Acara', 'Konsumsi', 'Logistik', 'PDD'), id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola MYfamily - Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        .sidebar { background: #0f172a; min-height: 100vh; color: white; padding-top: 20px; position: fixed; width: 260px; z-index: 1000; }
        .sidebar .nav-link { color: #94a3b8; padding: 12px 20px; font-weight: 600; border-radius: 8px; margin: 4px 15px; text-decoration: none; display: block; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #1e293b; color: #22c55e; }
        .card-stat { background: white; border-radius: 12px; padding: 20px; border: 1px solid #e2e8f0; height: 100%; }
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
                <li><a href="edit_sampah.php" class="nav-link">🧹 Edukasi Sampah</a></li>
                <li><a href="edit_stunting.php" class="nav-link">🩺 Edukasi Stunting</a></li>
                <li><a href="edit_myfamily.php" class="nav-link active">👥 Kelola MYfamily</a></li>
                <li><hr class="dropdown-divider bg-secondary my-3 mx-3"></li>
                <li><a href="logout.php" class="nav-link text-danger">Logout 🚪</a></li>
            </ul>
        </div>
        
        <!-- KONTEN UTAMA -->
        <div class="col-lg-10 p-4 p-md-5 main-content">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <h2 class="fw-bold m-0 text-dark fs-3">Manajemen Anggota MYfamily</h2>
                    <p class="text-muted small m-0">Tambah, atur, dan hapus data serta media profil animasi anggota KKN.</p>
                </div>
                <a href="../myfamily.php" target="_blank" class="btn btn-outline-primary btn-sm fw-bold rounded-pill px-3 py-2 align-self-start align-self-md-auto">Lihat Halaman MYfamily 🌐</a>
            </div>
 
            <?php echo $notif; ?>
 
            <!-- STATISTIK -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card-stat shadow-sm">
                        <h5 class="small text-muted">👥 Total Anggota KKN</h5>
                        <p class="fs-3 fw-bold m-0 text-success"><?php echo $total_anggota; ?> Orang</p>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card-stat shadow-sm d-flex flex-column justify-content-center">
                        <span class="text-muted small">💡 Tips: Anda dapat mengunggah file foto (JPG/PNG), GIF, atau video pendek (MP4). Sistem akan memutarnya otomatis secara berulang (*loop*) sebagai animasi profil.</span>
                    </div>
                </div>
            </div>
 
            <!-- FORM TAMBAH -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <h4 class="fw-bold text-dark mb-3 fs-5"><i class="bi bi-person-plus-fill text-success me-1"></i> Tambah Anggota KKN Baru</h4>
                <hr class="mt-0 mb-3">
                <form action="edit_myfamily.php" method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-secondary">Nama Lengkap:</label>
                            <input type="text" name="nama" class="form-control py-2" placeholder="Contoh: Budi Santoso" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-secondary">Pilih Divisi / Sekat:</label>
                            <select name="divisi" class="form-select py-2" required>
                                <option value="Ketua & Wakil Ketua">👑 Ketua & Wakil Ketua</option>
                                <option value="Sekretaris">📋 Sekretaris</option>
                                <option value="Bendahara">💰 Bendahara</option>
                                <option value="Humas">🤝 Humas</option>
                                <option value="Acara">🎉 Acara</option>
                                <option value="Konsumsi">🍲 Konsumsi</option>
                                <option value="Logistik">🛠️ Logistik</option>
                                <option value="PDD">📸 PDD</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-secondary">Jabatan Spesifik:</label>
                            <input type="text" name="jabatan" class="form-control py-2" placeholder="Contoh: Koordinator Acara" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-secondary">Media Profil (Foto / GIF / Video MP4):</label>
                            <input type="file" name="foto" class="form-control py-2" accept="image/*,video/mp4,video/webm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-secondary">Quote / Motto Singkat:</label>
                            <input type="text" name="quote" class="form-control py-2" placeholder="Contoh: Bersama membangun desa...">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" name="tambah_anggota" class="btn btn-success fw-bold px-4 py-2.5 rounded-3 shadow-sm">
                            <i class="bi bi-save-fill me-1"></i> Simpan Anggota Baru
                        </button>
                    </div>
                </form>
            </div>
 
            <!-- TABEL -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h4 class="fw-bold text-dark mb-3 fs-5"><i class="bi bi-people-fill text-primary me-1"></i> Daftar Seluruh Anggota Terdaftar</h4>
                <hr class="mt-0 mb-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0">
                        <thead class="table-light text-uppercase fs-7">
                            <tr>
                                <th style="width: 70px;">Media</th>
                                <th>Nama Lengkap</th>
                                <th>Divisi</th>
                                <th>Jabatan</th>
                                <th>Quote</th>
                                <th class="text-center" style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($query_all_anggota) > 0): 
                                while($row = mysqli_fetch_assoc($query_all_anggota)):
                                    $media_src = !empty($row['foto']) ? "../" . $row['foto'] : "../assets/uploads/default_user.jpg";
                                    $ext_m = strtolower(pathinfo($media_src, PATHINFO_EXTENSION));
                                    $is_vid = in_array($ext_m, ['mp4', 'webm', 'ogg']);
                            ?>
                                <tr>
                                    <td>
                                        <?php if($is_vid): ?>
                                            <video src="<?php echo htmlspecialchars($media_src); ?>" class="rounded-circle shadow-sm object-fit-cover" style="width: 45px; height: 45px;" autoplay muted loop playsinline></video>
                                        <?php else: ?>
                                            <img src="<?php echo htmlspecialchars($media_src); ?>" class="rounded-circle shadow-sm object-fit-cover" style="width: 45px; height: 45px;">
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold text-dark"><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td><span class="badge bg-secondary-subtle text-dark border px-2 py-1"><?php echo htmlspecialchars($row['divisi']); ?></span></td>
                                    <td class="fw-semibold text-success"><?php echo htmlspecialchars($row['jabatan']); ?></td>
                                    <td class="small text-muted fst-italic">"<?php echo htmlspecialchars($row['quote']); ?>"</td>
                                    <td class="text-center">
                                        <a href="edit_myfamily.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger rounded-3 px-2.5 py-1" onclick="return confirm('Hapus anggota ini dari daftar MYfamily?')">
                                            <i class="bi bi-trash-fill"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; else: ?>
                                <tr><td colspan="6" class="text-center text-muted py-5">📭 Belum ada data anggota KKN yang ditambahkan.</td></tr>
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