<?php
// Memanggil koneksi pusat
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
        $notif = "<div class='alert alert-success alert-dismissible fade show rounded-4 shadow-sm' role='alert'>🎉 Sukses! Pengajuan berhasil dikirim.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
    }
}

// 1. AMBIL TEKS PENGATURAN
$keys_pengaturan = ['hero_judul_kegiatan', 'hero_desk_kegiatan'];
$quoted_keys = "'" . implode("','", $keys_pengaturan) . "'";
$query_settings = mysqli_query($koneksi, "SELECT kunci_pengaturan, nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan IN ($quoted_keys)");

$settings = [];
while ($row_setting = mysqli_fetch_assoc($query_settings)) {
    $settings[$row_setting['kunci_pengaturan']] = $row_setting['nilai_pengaturan'];
}

$banner_judul = $settings['hero_judul_kegiatan'] ?? 'Dokumentasi & Galeri Kegiatan Desa';
$banner_desk = $settings['hero_desk_kegiatan'] ?? 'Rekam jejak aktivitas dan progres program kerja.';

// 2. PERBAIKAN: AMBIL MEDIA BANNER TERBARU DARI DATABASE
// Mengambil media terakhir yang diupload oleh admin untuk kategori 'kegiatan'
$query_media = mysqli_query($koneksi, "SELECT video_banner FROM galeri_video_banner WHERE kategori_halaman='kegiatan' ORDER BY id DESC LIMIT 1");
$media_data = mysqli_fetch_assoc($query_media);
$banner_media = $media_data['video_banner'] ?? '';

// AMBIL DAFTAR KONTEN KHUSUS KATEGORI KEGIATAN
$query_edukasi = mysqli_query($koneksi, "SELECT id, judul, isi, kategori, file_pdf, foto1, foto2, foto3, terakhir_diperbarui FROM konten_edukasi WHERE kategori='Kegiatan' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id" style="scroll-behavior: smooth;">
<head>
  <meta charset="UTF-8" />
  <title>Dokumentasi Kegiatan Desa - Edukasi Sampah</title>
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
         padding-top: 100px;
         margin: 0;
     }
     
     h1, h2, h3, h4, .navbar-brand {
         font-family: 'Plus Jakarta Sans', sans-serif !important;
     }
 
     /* STYLE NAVBAR */
     .custom-navbar {
         transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
         background: rgba(250, 250, 250, 0.95) !important;
         backdrop-filter: blur(10px);
         border: none !important;
         z-index: 1050;
         padding: 18px 0;
     }
     .custom-navbar.scrolled {
         padding: 12px 0 !important;
         box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.05) !important;
         background: rgba(255, 255, 255, 0.98) !important;
     }
     .nav-link {
         color: #475569 !important;
         position: relative;
         padding: 6px 12px !important;
         transition: color 0.3s ease;
         font-weight: 500;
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
         font-size: 3.5rem; 
         font-weight: 700;
         color: #111827;
         line-height: 1.15;
         letter-spacing: -2px;
         margin-bottom: 1.5rem;
     }
     
     .case-study-hero-desc {
         font-size: 1.25rem; 
         line-height: 1.8;
         color: #4B5563;
         font-weight: 400;
         text-align: justify;
         opacity: 0.9;
         margin-bottom: 3.5rem;
     }
 
     .portfolio-canvas-media {
         width: 100%;
         border-radius: 28px;
         overflow: hidden;
         margin: 3rem 0;
         background-color: #FFFFFF;
         box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
     }
     .portfolio-canvas-media img,
     .portfolio-canvas-media video {
         width: 100%;
         height: auto;
         max-height: 480px;
         object-fit: cover;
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
         font-size: 2.25rem;
         font-weight: 700;
         color: #111827;
         letter-spacing: -1px;
         margin-bottom: 1.2rem;
     }
     .article-content-body {
         font-size: 1.125rem;
         line-height: 1.85;
         color: #4B5563;
         text-align: justify;
         margin-bottom: 2rem;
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
 
     .clean-footer {
         border-top: 1px solid #E5E7EB;
         padding: 3rem 0;
         color: #9CA3AF;
         font-size: 0.85rem;
     }
 
     @media (max-width: 767.98px) {
         .case-study-hero-title { font-size: 2.3rem !important; letter-spacing: -1px; }
         .case-study-hero-desc { font-size: 1.1rem !important; line-height: 1.7; }
     }
  </style>
</head>
<body>
 
  <!-- NAVBAR UTAMA -->
  <nav class="navbar navbar-expand-lg fixed-top custom-navbar">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="index.php">
        <i class="bi bi-book-half text-success fs-4"></i> Edukasi Sampah
      </a>
      <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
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
 
      <!-- Media Banner Utama (Mendukung YouTube Embed, Video Lokal, atau Gambar) -->
      <div class="portfolio-canvas-media" data-aos="fade-up" data-aos-duration="900">
         <?php if (!empty($banner_media)): ?>
             <?php 
                // Cek jika link berupa YouTube Embed / URL YouTube
                $is_youtube = (strpos($banner_media, 'youtube.com/embed') !== false || strpos($banner_media, 'youtu.be') !== false);
             ?>
             <?php if ($is_youtube): ?>
                 <div class="ratio ratio-169" style="min-height: 400px;">
                     <iframe src="<?php echo htmlspecialchars($banner_media); ?>?autoplay=1&mute=1&loop=1&controls=1" class="w-100 h-100 border-0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                 </div>
             <?php else: ?>
                 <?php 
                    $ext = strtolower(pathinfo($banner_media, PATHINFO_EXTENSION));
                    $is_file_video = in_array($ext, ['mp4', 'webm', 'ogg']);
                 ?>
                 <?php if ($is_file_video): ?>
                     <video autoplay muted playsinline loop class="w-100">
                          <source src="<?php echo htmlspecialchars($banner_media); ?>" type="video/<?php echo $ext; ?>">
                          Browser Anda tidak mendukung tag video.
                     </video>
                 <?php else: ?>
                     <?php if (file_exists($banner_media)): ?>
                         <img src="<?php echo htmlspecialchars($banner_media); ?>" alt="Banner Hero Kegiatan">
                     <?php else: ?>
                         <!-- Fallback jika file lokal tidak ada namun tercatat teks/link lain -->
                         <div class="p-4 text-center text-muted">📸 Media banner tidak ditemukan atau format tidak dikenali.</div>
                     <?php endif; ?>
                 <?php endif; ?>
             <?php endif; ?>
         <?php else: ?>
              <div class="d-flex align-items-center justify-content-center text-muted" style="background:#f3f4f6; width:100%; height:380px; border-radius: 28px;">
                   <span>📸 Belum ada foto, video, atau link YouTube banner kegiatan yang di-upload dari panel admin.</span>
              </div>
         <?php endif; ?>
      </div>
 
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
                   <div class="meta-sidebar-title">Kategori Kegiatan</div>
                   <div class="meta-sidebar-value"><?php echo htmlspecialchars($row['kategori']); ?></div>
                   
                   <div class="meta-sidebar-title">Waktu Publikasi</div>
                   <div class="meta-sidebar-value"><?php echo date('d M Y', strtotime($row['terakhir_diperbarui'])); ?></div>
                   
                   <div class="meta-sidebar-title">Pelaksana</div>
                   <div class="meta-sidebar-value">Tim KKN & Warga Desa</div>
 
                   <?php if(!empty($row['file_pdf'])): ?>
                      <div class="mt-2">
                          <a href="<?php echo htmlspecialchars($row['file_pdf']); ?>" target="_blank" class="btn-clean-download">
                             <i class="bi bi-file-earmark-arrow-down"></i> Unduh Laporan PDF
                          </a>
                      </div>
                   <?php endif; ?>
                </div>
 
                <!-- COLUMN KANAN: DETAIL DOKUMENTASI -->
                <div class="col-12 col-md-8 portfolio-media-side" data-aos="fade-up" data-aos-duration="800">
                   
                   <!-- SEKSI 1 -->
                   <div class="mb-5">
                      <h2 class="article-content-title"><?php echo htmlspecialchars($row['judul']); ?></h2>
                      <div class="article-content-body">
                          <?php echo nl2br(htmlspecialchars($row['isi'])); ?>
                      </div>
                      
                      <?php if(!empty($row['foto1'])): ?>
                         <div class="split-image-container my-4" onclick="bukaFullGambar('<?php echo htmlspecialchars($row['foto1']); ?>')">
                            <img src="<?php echo htmlspecialchars($row['foto1']); ?>" alt="Dokumentasi Visual 1" loading="lazy">
                         </div>
                      <?php endif; ?>
                   </div>
 
                   <!-- SEKSI 2 -->
                   <?php if(!empty($row['foto2'])): ?>
                      <div class="mb-5 pt-3">
                         <h4 class="fw-bold text-dark mb-3">Aktivitas & Keterlibatan Warga</h4>
                         <div class="split-image-container my-4" onclick="bukaFullGambar('<?php echo htmlspecialchars($row['foto2']); ?>')">
                            <img src="<?php echo htmlspecialchars($row['foto2']); ?>" alt="Dokumentasi Visual 2" loading="lazy">
                         </div>
                      </div>
                   <?php endif; ?>
 
                   <!-- SEKSI 3 -->
                   <?php if(!empty($row['foto3'])): ?>
                      <div class="mb-4 pt-2">
                         <h4 class="fw-bold text-dark mb-3">Hasil & Dokumentasi Lapangan</h4>
                         <div class="split-image-container my-4" onclick="bukaFullGambar('<?php echo htmlspecialchars($row['foto3']); ?>')">
                            <img src="<?php echo htmlspecialchars($row['foto3']); ?>" alt="Dokumentasi Visual 3" loading="lazy">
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
              <div class="text-center text-muted py-5 bg-white border rounded-4 p-4 mt-5">📭 Belum ada dokumentasi kegiatan yang di-input dari panel admin.</div>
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
        <p class="mb-0">&copy; 2026 Kelompok KKN Informatika. Seluruh Konten Galeri Kegiatan Terintegrasi Otomatis.</p>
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