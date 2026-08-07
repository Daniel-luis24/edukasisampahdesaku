<?php
session_start();
$host = "localhost"; $user = "root";
$pass = ""; $db = "db_desa_sehat";
$koneksi = mysqli_connect($host, $user, $pass, $db);
 
if (!isset($_SESSION['admin_logged'])) { header('Location: login.php'); exit; }
 
// Rekap statistik
$total_laporan = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM laporan_warga"));
$total_sampah = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM konten_edukasi WHERE kategori='Lingkungan'"));
$total_stunting = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM konten_edukasi WHERE kategori='Kesehatan'"));
$total_kegiatan = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM konten_edukasi WHERE kategori='Kegiatan' OR jenis_konten IN ('marquee', 'sorotan')"));
 
$query_laporan = mysqli_query($koneksi, "SELECT * FROM laporan_warga ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Edukasi Sampah</title>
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
                <li><a href="dashboard.php" class="nav-link active">📋 Daftar Fasilitas</a></li>
                <li><a href="edit_beranda.php" class="nav-link">🎬 Edit Beranda</a></li>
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
                    <h2 class="fw-bold m-0 text-dark fs-3">Daftar Pengajuan Fasilitas</h2>
                    <p class="text-muted small m-0">Rekapitulasi berkas permohonan sarana dari warga desa</p>
                </div>
                <a href="../index.php" target="_blank" class="btn btn-outline-primary btn-sm fw-bold rounded-pill px-3 py-2 align-self-start align-self-md-auto">Lihat Situs Depan 🌐</a>
            </div>
 
            <!-- KOTAK STATISTIK REKAP -->
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6">
                    <div class="card-stat shadow-sm">
                        <h5 class="small text-muted">📥 Total Pengajuan</h5>
                        <p class="fs-3 fw-bold m-0 text-primary"><?php echo $total_laporan; ?></p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card-stat shadow-sm">
                        <h5 class="small text-muted">📸 Kegiatan Desa</h5>
                        <p class="fs-3 fw-bold m-0 text-success"><?php echo $total_kegiatan; ?></p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card-stat shadow-sm">
                        <h5 class="small text-muted">🧹 Artikel Sampah</h5>
                        <p class="fs-3 fw-bold m-0 text-warning"><?php echo $total_sampah; ?></p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card-stat shadow-sm">
                        <h5 class="small text-muted">🩺 Artikel Stunting</h5>
                        <p class="fs-3 fw-bold m-0 text-info"><?php echo $total_stunting; ?></p>
                    </div>
                </div>
            </div>
 
            <!-- TABEL LAPORAN WARGA -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h5 class="fw-bold text-dark mb-3">Tabel Permohonan Sarana Warga</h5>
                <hr class="mt-0 mb-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0">
                        <thead class="table-light text-uppercase fs-7">
                            <tr>
                                <th>No</th>
                                <th>Nama Pengaju</th>
                                <th>Wilayah</th>
                                <th>Fasilitas Diminta</th>
                                <th>Alasan Urgensi</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; if(mysqli_num_rows($query_laporan)>0): while($row=mysqli_fetch_assoc($query_laporan)): ?>
                            <tr>
                                <td class="fw-bold text-muted"><?php echo $no++; ?></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($row['nama_pengaju']); ?></td>
                                <td><?php echo htmlspecialchars($row['wilayah_rw']); ?></td>
                                <td><span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-3"><?php echo htmlspecialchars($row['fasilitas']); ?></span></td>
                                <td><?php echo htmlspecialchars($row['alasan']); ?></td>
                                <td class="small text-muted"><?php echo date('d M Y, H:i', strtotime($row['tanggal_kirim'])); ?></td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="6" class="text-center text-muted py-5">📭 Belum ada laporan fasilitas dari warga desa.</td></tr>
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