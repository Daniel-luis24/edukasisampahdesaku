<?php
// Memanggil file koneksi pusat
include "koneksi.php";

$notif = "";
// PROSES WARGA MENGIRIMKAN FORM PENGAJUAN FASILITAS
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['kirim_laporan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pengaju']);
    $wilayah = mysqli_real_escape_string($koneksi, $_POST['wilayah_rw']);
    $fasilitas = mysqli_real_escape_string($koneksi, $_POST['fasilitas']);
    $alasan = mysqli_real_escape_string($koneksi, $_POST['alasan']);

    $query_input = mysqli_query($koneksi, "INSERT INTO laporan_warga (nama_pengaju, wilayah_rw, fasilitas, alasan) VALUES ('$nama', '$wilayah', '$fasilitas', '$alasan')");
    if ($query_input) {
        $notif = "<div class='alert alert-success alert-dismissible fade show rounded-4 shadow-sm' role='alert'>🎉 Sukses! Pengajuan fasilitas Anda berhasil dikirim ke dashboard kelurahan desa.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
    }
}

// BATCH LOAD: Ambil semua pengaturan teks stunting sekaligus
$keys_pengaturan = ['hero_judul_stunting', 'hero_desk_stunting', 'stunting_total_balita', 'stunting_persen_normal', 'stunting_persen_stunting'];
$quoted_keys = "'" . implode("','", $keys_pengaturan) . "'";
$query_settings = mysqli_query($koneksi, "SELECT kunci_pengaturan, nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan IN ($quoted_keys)");

$settings = [];
while ($row_setting = mysqli_fetch_assoc($query_settings)) {
    $settings[$row_setting['kunci_pengaturan']] = $row_setting['nilai_pengaturan'];
}

$banner_judul = isset($settings['hero_judul_stunting']) ? $settings['hero_judul_stunting'] : 'Pojok Kesehatan & Stunting';
$banner_desk = isset($settings['hero_desk_stunting']) ? $settings['hero_desk_stunting'] : 'Pemberian Nutrisi Seimbang demi Tumbuh Kembang Optimal Generasi Desa';

$val_total_balita = isset($settings['stunting_total_balita']) ? $settings['stunting_total_balita'] : '0';
$val_persen_normal = isset($settings['stunting_persen_normal']) ? $settings['stunting_persen_normal'] : '0%';
$val_persen_stunting = isset($settings['stunting_persen_stunting']) ? $settings['stunting_persen_stunting'] : '0%';

// AMBIL DATA MULTIMEDIA BANNER KHUSUS STUNTING
$get_all_videos = mysqli_query($koneksi, "SELECT * FROM galeri_video_banner WHERE kategori_halaman='stunting' ORDER BY id DESC");
$total_videos_count = mysqli_num_rows($get_all_videos);

// AMBIL DAFTAR KONTEN KHUSUS KATEGORI KESEHATAN / STUNTING
$query_edukasi = mysqli_query($koneksi, "SELECT id, judul, isi, kategori, file_pdf, foto1, foto2, foto3, terakhir_diperbarui FROM konten_edukasi WHERE kategori='Kesehatan' AND jenis_konten='sorotan' ORDER BY id DESC");
?>


<!DOCTYPE html>
<html lang="id" style="scroll-behavior: smooth;">
<head>
  <meta charset="UTF-8" />
  <title>Edukasi Gizi & Stunting - Edukasi Sampah</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
  
  <style>
     :root {
         --primary-color: #2E7D32;
         --secondary-color: #4CAF50;
         --bg-clean: #FAFAFA;
         --text-dark: #1F2937;
         --text-muted: #6B7280;
     }

     body { 
         background-color: var(--bg-clean); 
         font-family: 'Inter', sans-serif;
         overflow-x: hidden;
         color: #111827;
         padding-top: 120px;
     }
     
     h1, h2, h3, h4, .navbar-brand {
         font-family: 'Plus Jakarta Sans', sans-serif !important;
     }

     /* STYLE NAVBAR SINKRON INDEX.PHP */
     .custom-navbar {
         transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
         background: rgba(255, 255, 255, 0.95) !important;
         backdrop-filter: blur(10px);
         border-bottom: 1px solid transparent;
         z-index: 1050;
     }
     .custom-navbar.scrolled {
         padding: 12px 0 !important;
         box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.08) !important;
         border-bottom: 1px solid #e2e8f0;
     }
     .nav-link {
         color: #475569 !important;
         position: relative;
         padding: 6px 12px !important;
         transition: color 0.3s ease;
     }
     .nav-link::after {
         content: '';
         position: absolute;
         width: 0;
         height: 2px;
         bottom: 0;
         left: 12px;
         background-color: var(--primary-color);
         transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
     }
     .nav-link:hover::after, .nav-link.active-page::after {
         width: calc(100% - 24px);
     }
     .nav-link:hover, .nav-link.active-page {
         color: var(--primary-color) !important;
     }
     .btn-nav-action {
         transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
     }
     .btn-nav-action:hover {
         transform: translateY(-2px);
         box-shadow: 0 8px 20px -6px rgba(46, 125, 50, 0.5) !important;
     }

     /* LAYOUT PORTFOLIO PREMIUM CONTAINER */
     .case-study-container {
         max-width: 960px;
         margin: 0 auto;
         padding: 2rem 2rem 5rem 2rem;
     }
     
     .case-study-hero-title {
         font-size: 3.85rem; 
         font-weight: 700;
         color: #111827;
         line-height: 1.15;
         letter-spacing: -2px;
         margin-bottom: 2rem;
     }
     
     .case-study-hero-desc {
         font-size: 1.35rem; 
         line-height: 1.85;
         color: #4B5563;
         font-weight: 400;
         text-align: justify;
         opacity: 0.9;
         margin-bottom: 4rem;
     }

     .portfolio-canvas-media {
         width: 100%;
         border-radius: 28px;
         overflow: hidden;
         margin-top: 4rem;
         margin-bottom: 2rem;
         background-color: #FFFFFF;
         box-shadow: 0 4px 30px rgba(0, 0, 0, 0.01);
     }
     .portfolio-canvas-media img,
     .portfolio-canvas-media video {
         width: 100%;
         height: auto;
         display: block;
     }

     /* TWO COLUMN STRUCTURE */
     .meta-sidebar-title {
         font-size: 1rem;
         font-weight: 700;
         color: #111827;
         margin-bottom: 0.4rem;
     }
     .meta-sidebar-value {
         font-size: 1.05rem;
         color: #6B7280;
         font-weight: 400;
         margin-bottom: 2.2rem;
     }

     .article-content-title {
         font-size: 2.5rem;
         font-weight: 700;
         color: #111827;
         letter-spacing: -1px;
         margin-bottom: 1.5rem;
     }
     .article-content-body {
         font-size: 1.125rem;
         line-height: 1.85;
         color: #4B5563;
         text-align: justify;
         margin-bottom: 2.5rem;
     }

     .btn-clean-download {
         background-color: #111827;
         color: #FFFFFF !important;
         font-weight: 600;
         font-size: 0.85rem;
         padding: 10px 24px;
         border-radius: 50px;
         border: none;
         display: inline-flex;
         align-items: center;
         gap: 8px;
         text-decoration: none;
         margin-top: 1rem;
         transition: background-color 0.2s ease;
     }
     .btn-clean-download:hover {
         background-color: #1F2937;
     }

     .split-image-container {
         width: 100%;
         border-radius: 20px;
         overflow: hidden;
         background-color: #FFFFFF;
         border: 1px solid rgba(0,0,0,0.03);
         cursor: pointer;
         display: flex;
         justify-content: center;
         align-items: center;
     }
     .split-image-container img {
         width: 100%;
         height: auto;
         max-height: 480px;
         object-fit: contain;
         display: block;
     }

     /* KOMPONEN PERSENTASE DATA ANGKA */
     .metrics-display-number {
         font-size: 3.5rem;
         font-weight: 700;
         color: #111827;
         letter-spacing: -1px;
         line-height: 1;
         margin-bottom: 6px;
     }
     .metrics-display-label {
         font-size: 0.9rem;
         color: var(--text-muted);
         font-weight: 500;
     }

     .clean-footer {
         border-top: 1px solid #E5E7EB;
         padding: 3rem 0;
         color: #9CA3AF;
         font-size: 0.85rem;
     }

     @media (max-width: 767.98px) {
         .case-study-hero-title { font-size: 2.5rem !important; letter-spacing: -1px; }
         .case-study-hero-desc { font-size: 1.15rem !important; line-height: 1.7; }
         .portfolio-media-side { padding-top: 2rem; }
         .metrics-display-number { font-size: 2.5rem; }
     }
  </style>
</head>
<body>
 
  <!-- FIXED NAVBAR 100% SINKRON INDEX.PHP -->
  <nav class="navbar navbar-expand-lg custom-navbar fixed-top py-3">
    <div class="container">
      <a class="navbar-brand d-inline-flex gap-2 align-items-center lh-1" href="index.php">
        <span class="text-success">
          <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0" /><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0" /><path d="M3 6l0 13" /><path d="M12 6l0 13" /><path d="M21 6l0 13" /></svg>
        </span>
        <span class="fw-bold text-dark" style="font-size: 1.25rem; letter-spacing: -0.5px;">Edukasi Sampah </span>
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-3 row-gap-2 pt-3 pt-lg-0">
          <li class="nav-item">
            <a href="index.php" class="nav-link fw-semibold d-flex align-items-center gap-2">
              <i class="bi bi-house-door"></i> Beranda
            </a>
          </li>
          <li class="nav-item">
            <a href="sampah.php" class="nav-link fw-semibold d-flex align-items-center gap-2">
              <i class="bi bi-trash3"></i> Edukasi Sampah
            </a>
          </li>
          <li class="nav-item">
            <a href="pilah.php" class="nav-link fw-semibold d-flex align-items-center gap-2 active-page">
              <i class="bi bi-heart-pulse"></i> Pilah Sampah
            </a>
          </li>
          <li class="nav-item">
            <a href="myfamily.php" class="nav-link fw-semibold d-flex align-items-center gap-2">
              <i class="bi bi-people"></i> MYfamily
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
 
  <div class="container"><?php echo $notif; ?></div>
 
  <!-- MAIN CASE STUDY CANVAS CONTAINER -->
  <main class="case-study-container">
      
      <!-- Bagian Header Atas -->
      <header data-aos="fade-up" data-aos-duration="800">
          <h1 class="case-study-hero-title"><?php echo htmlspecialchars($banner_judul); ?></h1>
          <p class="case-study-hero-desc"><?php echo htmlspecialchars($banner_desk); ?></p>
      </header>
 
      <!-- Carousel Banner (Mendukung YouTube Embed, Video Lokal, atau Gambar) -->
      <div class="portfolio-canvas-media" data-aos="fade-up" data-aos-duration="900">
         <div id="videoCarouselHero" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000">
           <div class="carousel-inner">
             <?php 
             $active_idx = 0;
             if($total_videos_count > 0): 
                while($vitem = mysqli_fetch_assoc($get_all_videos)): 
                    $media_path = $vitem['video_banner']; 
                    $keterangan_materi = isset($vitem['keterangan']) ? $vitem['keterangan'] : '';
                    $is_youtube = (strpos($media_path, 'youtube.com/embed') !== false || strpos($media_path, 'youtu.be') !== false);
             ?>
             <div class="carousel-item <?php echo ($active_idx === 0) ? 'active' : ''; ?>">
              <?php if ($is_youtube): ?>
                <div class="ratio ratio-169" style="min-height: 400px;">
                    <iframe src="<?php echo htmlspecialchars($media_path); ?>?autoplay=1&mute=1&loop=1&controls=1" class="w-100 h-100 border-0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                </div>
              <?php else: ?>
                <?php 
                   $ext = strtolower(pathinfo($media_path, PATHINFO_EXTENSION));
                   $is_file_video = in_array($ext, ['mp4', 'webm', 'ogg']);
                ?>
                <?php if ($is_file_video): ?>
                    <video autoplay muted playsinline loop class="w-100"><source src="<?php echo htmlspecialchars($media_path); ?>" type="video/mp4"></video>
                <?php else: ?>
                    <img src="<?php echo htmlspecialchars($media_path); ?>" class="w-100" alt="Main Cover Media">
                <?php endif; ?>
              <?php endif; ?>

              <?php if(!empty($keterangan_materi)): ?>
                <div class="p-3 bg-white text-dark border-top shadow-sm text-center fw-medium small">
                    <i class="bi bi-info-circle-fill text-success me-1"></i> <?php echo htmlspecialchars($keterangan_materi); ?>
                </div>
              <?php endif; ?>
             </div>
             <?php 
                $active_idx++;
                endwhile; 
             else: 
             ?>
             <div class="carousel-item active">
                <div class="d-flex align-items-center justify-content-center text-muted" style="background:#f3f4f6; width:100%; height:380px; border-radius: 28px;">
                     <span>📸 Belum ada berkas media banner terpasang.</span>
                </div>
             </div>
             <?php endif; ?>
           </div>
         </div>
      </div>
 
      <!-- SEKSI METRICS PERSENTASE STATISTIK -->
      <section class="row py-5 text-start g-4 my-2 border-bottom" style="border-color: #E5E7EB !important;" data-aos="fade-up" data-aos-duration="1000">
          <div class="col-4">
              <div class="metrics-display-number"><?php echo htmlspecialchars($val_total_balita); ?></div>
              <div class="metrics-display-label">Total Balita Terdata</div>
          </div>
          <div class="col-4">
              <div class="metrics-display-number text-success"><?php echo htmlspecialchars($val_persen_normal); ?></div>
              <div class="metrics-display-label">Balita Tumbuh Normal</div>
          </div>
          <div class="col-4">
              <div class="metrics-display-number text-danger"><?php echo htmlspecialchars($val_persen_stunting); ?></div>
              <div class="metrics-display-label">Persentase Kasus Stunting</div>
          </div>
      </section>
 
      <!-- ARTIKEL KONTEN DUA KOLOM -->
      <div id="materi-split-canvas">
         <?php 
         if (mysqli_num_rows($query_edukasi) > 0): 
             $art_idx = 0; 
             while($row = mysqli_fetch_assoc($query_edukasi)): 
                 $row_layout_class = ($art_idx % 2 == 0) ? "" : " flex-md-row-reverse";
         ?>
              <section class="row mt-5 pt-3 mb-5 pb-5 border-bottom<?php echo $row_layout_class; ?>" style="border-color: #E5E7EB !important;">
                
                <!-- COLUMN KIRI: METADATA PANEL -->
                <div class="col-12 col-md-4 text-start portfolio-text-side" data-aos="fade-up" data-aos-duration="800">
                   <div class="meta-sidebar-title">Kategori Materi</div>
                   <div class="meta-sidebar-value"><?php echo htmlspecialchars($row['kategori'] == 'Kesehatan' ? 'Kesehatan Masyarakat' : 'Lingkungan'); ?></div>
                   
                   <div class="meta-sidebar-title">Pemberitahuan Sistem</div>
                   <div class="meta-sidebar-value">Diperbarui <?php echo date('d M Y', strtotime($row['terakhir_diperbarui'])); ?></div>
                   
                   <div class="meta-sidebar-title">Contributor</div>
                   <div class="meta-sidebar-value">Kelompok KKN Informatika</div>

                   <?php if(!empty($row['file_pdf'])): ?>
                      <div class="mt-2">
                          <a href="<?php echo htmlspecialchars($row['file_pdf']); ?>" target="_blank" class="btn-clean-download">
                             <i class="bi bi-file-earmark-arrow-down"></i> Download PDF
                          </a>
                      </div>
                   <?php endif; ?>
                </div>
 
                <!-- COLUMN KANAN: SEKSI TENTANG MATERI -->
                <div class="col-12 col-md-8 portfolio-media-side" data-aos="fade-up" data-aos-duration="800">
                   
                   <!-- SEKSI 1: Challenge -->
                   <div class="mb-5">
                      <h2 class="article-content-title"><?php echo nl2br(htmlspecialchars($row['judul'])); ?></h2>
                      <div class="article-content-body">
                          <?php echo nl2br(htmlspecialchars($row['isi'])); ?>
                      </div>
                      
                      <?php if(!empty($row['foto1'])): ?>
                         <div class="split-image-container my-4" onclick="bukaFullGambar('<?php echo htmlspecialchars($row['foto1']); ?>')">
                            <img src="<?php echo htmlspecialchars($row['foto1']); ?>" alt="Dokumentasi Visual Utama">
                         </div>
                      <?php endif; ?>
                   </div>
 
                   <!-- SEKSI 2: Results -->
                   <?php if(!empty($row['foto2'])): ?>
                      <div class="mb-5 pt-3">
                         <h2 class="article-content-title">Results & Implementation</h2>
                         <div class="article-content-body">
                             Berikut merupakan visualisasi nyata hasil rancangan program pencegahan stunting dan posyandu tumbuh kembang anak terpasang di kelurahan desa sehat digital.
                         </div>
                         <div class="split-image-container my-4" onclick="bukaFullGambar('<?php echo htmlspecialchars($row['foto2']); ?>')">
                            <img src="<?php echo htmlspecialchars($row['foto2']); ?>" alt="Visual Dokumentasi Kedua">
                         </div>
                      </div>
                   <?php endif; ?>
 
                   <!-- SEKSI 3: Social Impact -->
                   <?php if(!empty($row['foto3'])): ?>
                      <div class="mb-4 pt-2">
                         <h2 class="article-content-title">Social Impact & Outcome</h2>
                         <div class="article-content-body">
                             Dokumentasi tambahan mengenai antusiasme respons ibu dan balita kelurahan dalam menyukseskan program gerakan pemenuhan gizi gizi seimbang.
                         </div>
                         <div class="split-image-container my-4" onclick="bukaFullGambar('<?php echo htmlspecialchars($row['foto3']); ?>')">
                            <img src="<?php echo htmlspecialchars($row['foto3']); ?>" alt="Visual Dokumentasi Ketiga">
                         </div>
                      </div>
                   <?php endif; ?>
 
                </div>
              </section>
         <?php 
             $art_idx++;
             endwhile; 
         else: 
         ?>
              <div class="text-center text-muted py-5 bg-white border rounded-4 p-4 mt-5">📭 Belum ada materi penyuluhan stunting yang di-input dari panel admin.</div>
         <?php endif; ?>
      </div>
 
  </main>
 
  <!-- LIGHTBOX IMAGE POPUP PREVIEW -->
  <div class="modal fade" id="lightboxGambarModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content bg-transparent border-0">
        <div class="modal-body p-0 position-relative text-center">
          <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close" style="z-index: 999; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.8));"></button>
          <img src="" id="imgPopupFull" class="img-fluid rounded-4 shadow-lg" style="max-height: 85vh; object-fit: contain; background: #fff; padding: 10px;">
        </div>
      </div>
    </div>
  </div>
 
  <footer class="clean-footer">
    <div class="container text-center">
        <p class="mb-0">&copy; 2026 Kelompok KKN Informatika. Seluruh Konten Terintegrasi Otomatis.</p>
    </div>
  </footer>
 
  <!-- MODAL FORM PENGAJUAN ONLINE -->
  <div class="modal fade" id="formFasilitasModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 shadow border-0">
        <div class="modal-header border-bottom-0 p-4 pb-0"><h1 class="modal-title fs-5 fw-bold" style="color: #0f172a;">Form Pengajuan Fasilitas</h1><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body p-4">
          <form action="" method="POST">
            <div class="mb-3"><label class="form-label small text-secondary fw-bold">Nama Lengkap Warga / RT:</label><input type="text" name="nama_pengaju" class="form-control" placeholder="Contoh: Pak RT Suherman" required></div>
            <div class="mb-3"><label class="form-label small text-secondary fw-bold">Nomor Wilayah RT/RW:</label><input type="text" name="wilayah_rw" class="form-control" placeholder="Contoh: RT 02 / RW 05" required></div>
            <div class="mb-3"><label class="form-label small text-secondary fw-bold">Sarana yang Diminta:</label><select class="form-select" name="fasilitas"><option value="Tempat Sampah Pilah">🗑️ Kotak Tong Sampah Pilah Organik</option><option value="Gerobak Sampah Keliling">🛒 Alat Gerobak Sampah Motor</option><option value="Alat Fogging Pestisida">💨 Alat Fogging Nyamuk DBD</option><option value="Bahan PMT Nutrisi Balita">🍼 Paket Nutrisi PMT Posyandu Balita</option></select></div>
            <div class="mb-4"><label class="form-label small text-secondary fw-bold">Alasan Urgensi Pengadaan:</label><textarea name="alasan" class="form-control" rows="4" placeholder="Jelaskan kondisi lapangan..." required></textarea></div>
            <div class="d-grid"><button type="submit" name="kirim_laporan" class="btn btn-success py-2.5 fw-bold btn-nav-action rounded-3 shadow-sm text-white" style="background:#2E7D32;">Kirim Laporan Ke Kelurahan 🚀</button></div>
          </form>
        </div>
      </div>
    </div>
  </div>
 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
    AOS.init({
      once: true,
      duration: 700,
      easing: 'ease-out-cubic'
    });
 
    window.addEventListener('scroll', function() {
      const navbar = document.querySelector('.custom-navbar');
      if (window.scrollY > 40) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });
 
    function bukaFullGambar(src) {
      const modal = new bootstrap.Modal(document.getElementById('lightboxGambarModal'));
      document.getElementById('imgPopupFull').src = src;
      modal.show();
    }
  </script>
</body>
</html>