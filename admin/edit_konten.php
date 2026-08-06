<?php
session_start();

// Detail Akses Database MySQL
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_desa_sehat";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Gagal terhubung ke database: " . mysqli_connect_error());
}

// Proteksi halaman admin - wajib login
if (!isset($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

// OTOMATIS BUAT TABEL PENGATURAN BERANDA JIKA BELUM ADA
$sql_config_table = "CREATE TABLE IF NOT EXISTS pengaturan_website (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kunci_pengaturan VARCHAR(100) NOT NULL UNIQUE,
    nilai_pengaturan TEXT NOT NULL
)";
mysqli_query($koneksi, $sql_config_table);

// Isi data default beranda jika tabel konfigurasi masih kosong
mysqli_query($koneksi, "INSERT IGNORE INTO pengaturan_website (kunci_pengaturan, nilai_pengaturan) VALUES 
('hero_judul', 'Sistem Informasi Kelurahan'),
('hero_deskripsi', 'Pilar Transformasi Digital Pelayanan Masyarakat & Pojok Kesehatan Terpadu'),
('video_beranda', 'assets/videos/profil_desa.mp4')");

$notif = "";

/* ========================================================
   PROSES 1: SIMPAN PERUBAHAN BANNER & UPLOAD VIDEO LANGSUNG
   ======================================================== */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_hero_settings'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['hero_judul']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['hero_deskripsi']);
    
    mysqli_query($koneksi, "UPDATE pengaturan_website SET nilai_pengaturan='$judul' WHERE kunci_pengaturan='hero_judul'");
    mysqli_query($koneksi, "UPDATE pengaturan_website SET nilai_pengaturan='$deskripsi' WHERE kunci_pengaturan='hero_deskripsi'");

    // LOGIKA UPLOAD FILE VIDEO LANGSUNG DARI LAPTOP
    if (isset($_FILES['file_video_upload']) && $_FILES['file_video_upload']['error'] == 0) {
        $fileName = $_FILES['file_video_upload']['name'];
        $fileTmpName = $_FILES['file_video_upload']['tmp_name'];
        
        // Mengambil ekstensi file
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        // Validasi apakah benar-benar file video MP4
        if ($fileExt === 'mp4') {
            // Membuat folder target jika belum ada di laptop
            $targetDir = "../assets/videos/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            
            // Mengunci nama file hasil upload agar seragam
            $newFileName = "profil_desa_upload." . $fileExt;
            $targetFilePath = $targetDir . $newFileName;
            $dbFilePath = "assets/videos/" . $newFileName;

            // Proses pemindahan file dari temporary laptop ke folder proyek
            if (move_uploaded_file($fileTmpName, $targetFilePath)) {
                mysqli_query($koneksi, "UPDATE pengaturan_website SET nilai_pengaturan='$dbFilePath' WHERE kunci_pengaturan='video_beranda'");
                $notif = "<div class='alert alert-success alert-dismissible fade show rounded-4' role='alert'>✅ Berhasil! Video berhasil di-upload langsung dari laptop dan banner beranda diperbarui.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
            } else {
                $notif = "<div class='alert alert-danger rounded-4'>❌ Gagal memindahkan file ke folder proyek. Periksa izin folder.</div>";
            }
        } else {
            $notif = "<div class='alert alert-danger rounded-4'>❌ Format file salah! Wajib memilih file video berformat .mp4</div>";
        }
    } else {
        $notif = "<div class='alert alert-success alert-dismissible fade show rounded-4' role='alert'>✅ Komponen teks beranda berhasil disimpan (tidak ada file video baru yang di-upload).<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
    }
}

/* ========================================================
   PROSES 2: TAMBAH ARTIKEL EDUKASI BARU
   ======================================================= */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_article'])) {
    $judul_art = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi_art = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $kat_art = mysqli_real_escape_string($koneksi, $_POST['kategori']);

    $insert = mysqli_query($koneksi, "INSERT INTO konten_edukasi (judul, isi, kategori) VALUES ('$judul_art', '$isi_art', '$kat_art')");
    if ($insert) {
        $notif = "<div class='alert alert-success alert-dismissible fade show rounded-4' role='alert'>🎉 Artikel Baru Berhasil Diterbitkan ke Beranda!<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
    }
}

/* ========================================================
   PROSES 3: EDIT ARTIKEL EDUKASI YANG SUDAH ADA
   ======================================================== */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_article'])) {
    $id_art = $_POST['id'];
    $judul_art = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi_art = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $kat_art = mysqli_real_escape_string($koneksi, $_POST['kategori']);

    $update = mysqli_query($koneksi, "UPDATE konten_edukasi SET judul='$judul_art', isi='$isi_art', kategori='$kat_art' WHERE id='$id_art'");
    if ($update) {
        $notif = "<div class='alert alert-success alert-dismissible fade show rounded-4' role='alert'>✏️ Artikel Berhasil Diperbarui!<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
    }
}

/* ========================================================
   PROSES 4: HAPUS ARTIKEL EDUKASI
   ======================================================== */
if (isset($_GET['delete_id'])) {
    $id_hapus = mysqli_real_escape_string($koneksi, $_GET['delete_id']);
    $delete = mysqli_query($koneksi, "DELETE FROM konten_edukasi WHERE id='$id_hapus'");
    if ($delete) {
        $notif = "<div class='alert alert-warning alert-dismissible fade show rounded-4' role='alert'>🗑️ Artikel Berhasil Dihapus dari Beranda.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
    }
}

// AMBIL DATA KONFIGURASI HARI INI
$res_judul = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='hero_judul'"));
$res_deskripsi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='hero_deskripsi'"));
$res_video = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan='video_beranda'"));

$query_konten = mysqli_query($koneksi, "SELECT * FROM konten_edukasi ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Beranda - KKN Informatika 2026</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        .admin-header { background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); color: white; padding: 20px 5%; }
        .editor-card { background: white; border-radius: 16px; border: 1px solid #e2e8f0; padding: 25px; margin-bottom: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); }
    </style>
</head>
<body>

    <header class="admin-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold m-0">Pengaturan <span class="text-success">Komponen Beranda</span></h2>
            <p class="text-white-50 small m-0">Upload video langsung dari laptop dan kelola pojok artikel edukasi warga</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-light fw-bold rounded-3">⬅️ Kembali ke Dashboard</a>
    </header>

    <main class="container my-5" style="max-width: 950px;">
        
        <?php echo $notif; ?>

        <div class="editor-card">
            <h4 class="fw-bold text-dark mb-3">🎬 1. Sunting Konten Banner & Video Beranda</h4>
            <hr class="text-muted mb-4">
            
            <form action="edit_konten.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary small">Judul Utama Banner (Teks Putih Besar):</label>
                    <input type="text" name="hero_judul" class="form-control" value="<?php echo htmlspecialchars($res_judul['nilai_pengaturan']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary small">Sub-Judul / Keterangan Deskripsi:</label>
                    <textarea name="hero_deskripsi" class="form-control" rows="2" required><?php echo htmlspecialchars($res_deskripsi['nilai_pengaturan']); ?></textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary small">Pilih File Video Baru dari Laptop (*.mp4):</label>
                    <input type="file" name="file_video_upload" class="form-control" accept="video/mp4">
                    <div class="form-text text-muted mt-2">
                        Status jalur video saat ini: <code class="text-primary"><?php echo htmlspecialchars($res_video['nilai_pengaturan']); ?></code><br>
                        *Biarkan kosong jika tidak ingin mengganti video lama.
                    </div>
                </div>
                <button type="submit" name="save_hero_settings" class="btn btn-primary fw-bold px-4 rounded-3">💾 Simpan & Upload Media</button>
            </form>
        </div>

        <div class="editor-card">
            <h4 class="fw-bold text-dark mb-3">➕ 2. Terbitkan Artikel Edukasi Baru</h4>
            <hr class="text-muted mb-4">
            <form action="edit_konten.php" method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary small">Judul Artikel Baru:</label>
                    <input type="text" name="judul" class="form-control" placeholder="Contoh: Manfaat Memilah Sampah Rumah Tangga" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary small">Pilih Kategori Menu:</label>
                    <select name="kategori" class="form-select">
                        <option value="Lingkungan">🧹 Edukasi Sampah (Kategori Lingkungan)</option>
                        <option value="Kesehatan">🩺 Edukasi Stunting (Kategori Kesehatan)</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary small">Isi Tulisan Edukasi:</label>
                    <textarea name="isi" class="form-control" rows="4" placeholder="Ketik materi penyuluhan KKN di sini..." required></textarea>
                </div>
                <button type="submit" name="add_article" class="btn btn-success fw-bold px-4 rounded-3">🚀 Terbitkan Artikel</button>
            </form>
        </div>

        <h4 class="fw-bold text-dark mb-4 mt-5">📝 3. Daftar Manajemen Artikel Terpasang</h4>
        <?php if (mysqli_num_rows($query_konten) > 0): while($row = mysqli_fetch_assoc($query_konten)): ?>
            <div class="editor-card border-start border-4 <?php echo ($row['kategori'] == 'Lingkungan') ? 'border-success' : 'border-info'; ?>">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge <?php echo ($row['kategori'] == 'Lingkungan') ? 'bg-success' : 'bg-info text-dark'; ?> fw-bold">
                        <?php echo ($row['kategori'] == 'Lingkungan') ? '🧹 Kategori Sampah' : '🩺 Kategori Stunting'; ?>
                    </span>
                    <a href="edit_konten.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger fw-bold" onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');">🗑️ Hapus</a>
                </div>
                
                <form action="edit_konten.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <div class="mb-3">
                        <input type="text" name="judul" class="form-control" value="<?php echo htmlspecialchars($row['judul']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <select name="kategori" class="form-select">
                            <option value="Lingkungan" <?php echo ($row['kategori'] == 'Lingkungan') ? 'selected' : ''; ?>>🧹 Edukasi Sampah</option>
                            <option value="Kesehatan" <?php echo ($row['kategori'] == 'Kesehatan') ? 'selected' : ''; ?>>🩺 Edukasi Stunting</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <textarea name="isi" class="form-control" rows="3" required><?php echo htmlspecialchars($row['isi']); ?></textarea>
                    </div>
                    <button type="submit" name="update_article" class="btn btn-sm btn-dark fw-bold px-3">💾 Update Perubahan</button>
                </form>
            </div>
        <?php endwhile; else: ?>
            <div class="text-center text-muted py-4 bg-white rounded-3 border">Belum ada artikel edukasi warga yang dibuat.</div>
        <?php endif; ?>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>