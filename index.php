<?php
// Hubhubung ke database MySQL
$host = "localhost"; $user = "root";
$pass = ""; $db = "db_desa_sehat";
$koneksi = mysqli_connect($host, $user, $pass, $db);
 
if (!$koneksi) {
    die("Gagal terhubung ke database: " . mysqli_connect_error());
}
 
$notif = "";
 
// 1. PROSES WARGA MENGIRIMKAN FORM PENGAJUAN FASILITAS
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
 
// Mengatur status filter halaman berdasarkan menu navigasi
$filter_kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($koneksi, $_GET['kategori']) : '';
 
// 2. OPTIMALISASI: Ambil semua pengaturan website sekaligus dalam satu query (Batch Load)
$keys_pengaturan = [
    'hero_judul', 'hero_deskripsi', 'video_beranda',
    'hero_judul_sampah', 'hero_desk_sampah', 'video_sampah',
    'hero_judul_stunting', 'hero_desk_stunting', 'video_stunting',
    'stat_dusun', 'stat_rw', 'stat_rt', 'stat_program',
    'marquee_judul', 'marquee_desk', 'sidescroll_judul', 'sidescroll_desk',
    'footer_cta', 'footer_button', 'footer_creator'
];
$quoted_keys = "'" . implode("','", $keys_pengaturan) . "'";
$query_settings = mysqli_query($koneksi, "SELECT kunci_pengaturan, nilai_pengaturan FROM pengaturan_website WHERE kunci_pengaturan IN ($quoted_keys)");
 
$settings = [];
while ($row_setting = mysqli_fetch_assoc($query_settings)) {
    $settings[$row_setting['kunci_pengaturan']] = $row_setting['nilai_pengaturan'];
}
 
/*
==========================================================================
  LOGIKA KHUSUS: MEMBEDAKAN BANNER, MEDIA HERO, & KONTEN TIAP FITUR Halaman
==========================================================================
*/
if ($filter_kategori == 'Sampah') {
    $banner_judul = isset($settings['hero_judul_sampah']) ? $settings['hero_judul_sampah'] : 'Edukasi Pengelolaan Sampah';
    $banner_desk = isset($settings['hero_desk_sampah']) ? $settings['hero_desk_sampah'] : 'Sistem pengelolaan dan pemilahan sampah modern kelurahan.';
    $path_media = isset($settings['video_sampah']) ? $settings['video_sampah'] : 'assets/videos/profil_desa.mp4';
      
    // Konten Edukasi Spesifik Sampah (Kategori: Lingkungan)
    $query_edukasi = mysqli_query($koneksi, "SELECT * FROM konten_edukasi WHERE kategori='Lingkungan' AND jenis_konten='sorotan' ORDER BY id DESC");
    $judul_section = "Sorotan Informasi & Edukasi Sampah";
    $deskripsi_section = "Kumpulan panduan praktis pengelolaan lingkungan desa, sistem pemilahan sampah mandiri, dan jadwal kerja bakti berkala.";
 
} elseif ($filter_kategori == 'Stunting') {
    $banner_judul = isset($settings['hero_judul_stunting']) ? $settings['hero_judul_stunting'] : 'Pencegahan & Penanganan Stunting';
    $banner_desk = isset($settings['hero_desk_stunting']) ? $settings['hero_desk_stunting'] : 'Upaya pemenuhan gizi seimbang masyarakat demi masa depan sehat.';
    $path_media = isset($settings['video_stunting']) ? $settings['video_stunting'] : 'assets/videos/profil_desa.mp4';
      
    // Konten Edukasi Spesifik Stunting (Kategori: Kesehatan)
    $query_edukasi = mysqli_query($koneksi, "SELECT * FROM konten_edukasi WHERE kategori='Kesehatan' AND jenis_konten='sorotan' ORDER BY id DESC");
    $judul_section = "Sorotan Informasi & Pilah Sampah";
    $deskripsi_section = "Informasi berkala pemenuhan gizi seimbang balita, catatan tumbuh kembang anak, dan panduan agenda posyandu kelurahan.";
 
} else {
    $banner_judul = isset($settings['hero_judul']) ? $settings['hero_judul'] : 'Sistem Informasi Kelurahan';
    $banner_desk = isset($settings['hero_deskripsi']) ? $settings['hero_deskripsi'] : 'Transformasi Pelayanan Digital Kelurahan';
    $path_media = isset($settings['video_beranda']) ? $settings['video_beranda'] : 'assets/videos/profil_desa.mp4';
      
    // GABUNGAN HIGHLIGHT: Menampilkan konten dari sampah.php (Lingkungan), pilah.php (Kesehatan), dan kegiatan.php (Kegiatan) secara bersamaan
    $query_edukasi = mysqli_query($koneksi, "
        (SELECT * FROM konten_edukasi WHERE jenis_konten='sorotan' AND kategori='Lingkungan' ORDER BY id DESC LIMIT 1)
        UNION ALL
        (SELECT * FROM konten_edukasi WHERE jenis_konten='sorotan' AND kategori='Kesehatan' ORDER BY id DESC LIMIT 1)
        UNION ALL
        (SELECT * FROM konten_edukasi WHERE kategori='Kegiatan' ORDER BY id DESC LIMIT 1)
    ");
    $judul_section = "Sorotan Informasi & Edukasi Warga";
    $deskripsi_section = "Akses modul literasi digital kesehatan masyarakat, kelestarian lingkungan hidup, dan galeri kegiatan desa garapan program KKN Informatika.";
}
 
// Deteksi Ekstensi File Media Banner Hero
$ekstensi = strtolower(pathinfo($path_media, PATHINFO_EXTENSION));
$is_video = in_array($ekstensi, ['mp4', 'webm', 'ogg']);
 
// DATA STATISTIK DARI ARRAY BATCH SETTINGS
$db_dusun = isset($settings['stat_dusun']) ? $settings['stat_dusun'] : '120+';
$db_rw = isset($settings['stat_rw']) ? $settings['stat_rw'] : '35';
$db_rt = isset($settings['stat_rt']) ? $settings['stat_rt'] : '250+';
$db_program = isset($settings['stat_program']) ? $settings['stat_program'] : '15';
 
// DATA DOKUMENTASI & FOOTER DARI ARRAY BATCH SETTINGS
$marquee_judul = isset($settings['marquee_judul']) ? $settings['marquee_judul'] : '⚙️ Process & Gallery Documentation';
$marquee_desk = isset($settings['marquee_desk']) ? $settings['marquee_desk'] : 'Alur framework pengerjaan program, dokumentasi tinjauan lapangan...';
$sidescroll_judul = isset($settings['sidescroll_judul']) ? $settings['sidescroll_judul'] : '📖 Featured Insights & Case Content';
$sidescroll_desk = isset($settings['sidescroll_desk']) ? $settings['sidescroll_desk'] : 'Geser ke samping untuk melihat detail rangkuman...';
$footer_cta = isset($settings['footer_cta']) ? $settings['footer_cta'] : 'Upgrade your Web presence with Framer';
$footer_button = isset($settings['footer_button']) ? $settings['footer_button'] : 'Book a discovery call';
$footer_creator = isset($settings['footer_creator']) ? $settings['footer_creator'] : 'Get in contact with template creator';
?>
<!DOCTYPE html>
<html lang="id" style="scroll-behavior: smooth;">
<head>
  <meta charset="UTF-8" />
  <title>Desa Sehat & Bersih - KKN Informatika 2026</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
  
  <style>
     :root {
         --primary-color: #2E7D32;
         --secondary-color: #4CAF50;
         --bg-light: #F8FAFC;
         --text-main: #1E293B;
         --border-color: #E2E8F0;
     }
 
     body { 
         background-color: var(--bg-light); 
         font-family: 'Inter', sans-serif;
         overflow-x: hidden;
         color: var(--text-main);
     }
     h1, h2, h3, h4, .navbar-brand {
         font-family: 'Plus Jakarta Sans', sans-serif !important;
     }
 
     /* NAVBAR REFINEMENT */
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
     .nav-link:hover::after,
     .nav-link.active-page::after {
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
 
     /* HERO RESPONSIF */
     .hero-video-section {
         position: relative;
         width: 100%;
         height: auto; 
         overflow: hidden;
         display: flex;
         align-items: center;
         justify-content: center;
         background-color: #0f172a;
         margin-top: 80px; 
     }
     .hero-media-wrapper {
         width: 100%;
         height: 100%;
         line-height: 0;
     }
     .hero-video-section video,
     .hero-video-section .hero-bg-img {
         width: 100%;
         height: auto;
         object-fit: contain; 
     }
     .video-overlay {
         position: absolute;
         top: 0;
         left: 0;
         width: 100%;
         height: 100%;
         background: linear-gradient(180deg, rgba(15, 23, 42, 0.4) 0%, rgba(15, 23, 42, 0.7) 100%);
         z-index: 2;
     }
     .video-content-overlay {
         position: absolute;
         z-index: 3;
         text-align: center;
         color: #ffffff;
         padding: 0 20px;
         max-width: 850px;
         width: 100%;
     }
     .btn-premium-video {
         background: var(--primary-color);
         color: white;
         border: none;
         padding: 12px 28px;
         font-weight: 700;
         border-radius: 50px;
         box-shadow: 0 4px 14px rgba(46, 125, 50, 0.4);
         transition: all 0.3s ease;
     }
     .btn-premium-video:hover {
         background: #1b5e20;
         transform: translateY(-2px);
     }
 
     /* STATS SECTION */
     .stat-box {
         background: #ffffff;
         border-radius: 20px;
         border: 1px solid var(--border-color);
         padding: 2rem 1.5rem;
         text-align: center;
         box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.02);
         transition: transform 0.3s ease;
     }
     .stat-box:hover {
         transform: translateY(-5px);
     }
     .stat-number {
         font-size: 2.5rem;
         font-weight: 800;
         color: #0f172a;
         line-height: 1;
         margin-bottom: 0.5rem;
         letter-spacing: -1px;
     }
 
     /* HEADER TITLE REFINEMENT */
     .section-title-wrapper {
         position: relative;
         padding-left: 16px;
         border-left: 5px solid var(--primary-color);
     }
     .header-line-decorator {
         width: 80px;
         height: 4px;
         background: linear-gradient(90deg, var(--primary-color) 0%, var(--secondary-color) 100%);
         border-radius: 2px;
         margin-top: 12px;
     }
 
     /* STICKY STACK CARDS SYSTEM */
     .sticky-cards-stack-wrapper {
         display: flex;
         flex-direction: column;
         gap: 60px; 
         padding-bottom: 50px;
     }
     .split-portfolio-card {
         position: sticky; 
         top: 130px;    
         border-radius: 28px;
         overflow: hidden;
         border: none;
         box-shadow: 0 15px 35px -5px rgba(15, 23, 42, 0.04);
         transition: transform 300ms ease, box-shadow 300ms ease;
         height: 100%;
     }
     .split-portfolio-card:hover {
         transform: translateY(-2px);
         box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.08);
     }
 
     .pastel-green-card { background-color: #EAF4E8; }
     .pastel-orange-card { background-color: #FBF4E9; }
     .pastel-purple-card { background-color: #F1ECF7; }
     .pastel-blue-card { background-color: #EAF2F9; }
 
     .portfolio-text-side {
         padding: 4rem 3.5rem;
         display: flex;
         flex-direction: column;
         justify-content: space-between;
         height: 100%;
     }
     .portfolio-media-side {
         padding: 3.5rem;
         display: flex;
         flex-direction: column;
         justify-content: center;
         align-items: center;
         height: 100%;
     }
 
     .portfolio-img-box {
         width: 100%;
         border-radius: 20px;
         overflow: hidden;
         background-color: transparent; 
         cursor: pointer;
         display: flex;
         justify-content: center;
         align-items: center;
     }
     .portfolio-img-box img {
         width: 100%;
         height: auto;
         max-height: 360px;
         object-fit: contain;
         border-radius: 20px;
         transition: transform 400ms ease;
     }
 
     .mini-stat-label {
         font-size: 0.8rem;
         font-weight: 600;
         color: #7F8C8D;
         margin-bottom: 2px;
         text-transform: uppercase;
         letter-spacing: 0.5px;
     }
     .mini-stat-value {
         font-size: 1.1rem;
         font-weight: 700;
         color: #1A252C;
         letter-spacing: -0.3px;
     }
 
     .btn-case-study {
         background-color: #111827;
         color: #FFFFFF !important;
         font-weight: 600;
         font-size: 0.85rem;
         padding: 10px 24px;
         border-radius: 50px;
         border: none;
         display: inline-flex;
         align-items: center;
         justify-content: center;
         transition: background-color 200ms ease;
         width: max-content;
         text-decoration: none;
     }
 
     /* INFINITE MARQUEE SLIDER */
     .marquee-container {
         width: 100%;
         overflow: hidden;
         padding: 2rem 0;
         position: relative;
         background-color: #FFFFFF;
     }
     .marquee-track {
         display: flex;
         width: max-content;
         animation: scrollMarquee 25s linear infinite; 
     }
     .marquee-track:hover {
         animation-play-state: paused; 
     }
     .marquee-card-wrapper {
         display: flex;
         flex-direction: column;
         margin-right: 24px;
         width: 320px;
         flex-shrink: 0;
     }
     .marquee-card {
         width: 100%;
         height: 200px;
         border-radius: 24px;
         overflow: hidden;
         background-color: #F8FAFC;
         border: 1px solid rgba(0,0,0,0.02);
         box-shadow: 0 4px 15px rgba(15, 23, 42, 0.01);
         cursor: pointer;
     }
     .marquee-card img {
         width: 100%;
         height: 100%;
         object-fit: cover;
         transition: transform 0.3s ease;
     }
     .marquee-card:hover img {
         transform: scale(1.03);
     }
     .marquee-card-caption {
         font-size: 0.85rem;
         font-weight: 600;
         color: #475569;
         margin-top: 8px;
         padding: 0 4px;
         text-align: center;
     }
 
     @keyframes scrollMarquee {
         0% { transform: translateX(0); }
         100% { transform: translateX(calc(-344px * 4)); } 
     }
 
     /* SIDE-SCROLL SLIDESHOW (DISESUAIKAN AGAR LEBIH RESPONSIF & TIDAK TERPOTONG) */
     .sidescroll-scroll-container {
         position: relative;
         width: 100%;
         height: 250vh; 
         background-color: #FAFAFA;
     }
     .sidescroll-sticky-box {
         position: sticky;
         top: 0;
         width: 100%;
         height: 100vh;
         display: flex;
         flex-direction: column;
         justify-content: center;
         overflow: hidden; 
     }
     .sidescroll-wrapper {
         display: flex;
         flex-wrap: nowrap;
         gap: 2rem;
         padding: 0 5vw; 
         width: max-content;
         will-change: transform;
         transition: transform 0.1s ease-out; 
     }
     .sidescroll-card-item {
         flex: 0 0 380px; 
         width: 380px;
         max-width: 90vw;
         background: #FFFFFF;
         border-radius: 20px;
         border: 1px solid #E5E7EB;
         overflow: hidden;
         box-shadow: 0 8px 30px rgba(15, 23, 42, 0.03);
         display: flex;
         flex-direction: column;
     }
     .sidescroll-img-container {
         width: 100%;
         height: 200px;
         background-color: #111827;
         position: relative;
         display: flex;
         align-items: center;
         justify-content: center;
         overflow: hidden;
     }
     .sidescroll-img-container img {
         width: 100%;
         height: 100%;
         object-fit: contain;
     }
     .sidescroll-body {
         padding: 1.25rem;
         display: flex;
         flex-direction: column;
         flex-grow: 1;
         justify-content: space-between;
     }
     .sidescroll-title {
         font-size: 1.15rem;
         font-weight: 700;
         color: #111827;
         letter-spacing: -0.3px;
         margin-bottom: 0.5rem;
         display: -webkit-box;
         -webkit-line-clamp: 2;
         -webkit-box-orient: vertical;
         overflow: hidden;
     }
     .sidescroll-text {
         font-size: 0.875rem;
         line-height: 1.5;
         color: #4B5563;
         text-align: justify;
         margin-bottom: 1rem;
         display: -webkit-box;
         -webkit-line-clamp: 3;
         -webkit-box-orient: vertical;
         overflow: hidden;
     }
 
     /* ULTRA-SLIM COMPACT DARK FOOTER */
     .premium-dark-footer {
         background: radial-gradient(circle at top center, #142314 0%, #090E09 100%);
         color: #FFFFFF;
         padding: 2.5rem 0 1.5rem 0;
         position: relative;
         z-index: 10; 
     }
     .footer-cta-title {
         font-size: 1.75rem;
         font-weight: 700;
         line-height: 1.3;
         letter-spacing: -0.5px;
         color: #FFFFFF;
         max-width: 450px;
     }
     .btn-footer-pill {
         background-color: #FFFFFF;
         color: #0F172A !important;
         font-weight: 600;
         font-size: 0.8rem;
         padding: 8px 18px;
         border-radius: 50px;
         border: none;
         display: inline-flex;
         align-items: center;
         justify-content: center;
         text-decoration: none;
         transition: opacity 0.2s ease;
         width: max-content;
     }
     .btn-footer-pill:hover {
         opacity: 0.9;
     }
     .footer-creator-box {
         display: flex;
         align-items: center;
         gap: 8px;
         color: rgba(255, 255, 255, 0.4);
         font-size: 0.8rem;
     }
     .footer-bottom-bar {
         margin-top: 2.5rem;
         padding-top: 1rem;
         border-top: 1px solid rgba(255, 255, 255, 0.05);
         font-size: 0.8rem;
     }
     .footer-copyright-link {
         color: rgba(255, 255, 255, 0.4);
         text-decoration: underline;
         transition: color 0.2s ease;
     }
     .footer-copyright-link:hover {
         color: #FFFFFF;
     }
     .footer-social-links {
         display: flex;
         gap: 16px;
         justify-content: flex-end;
     }
     .footer-social-links a {
         color: rgba(255, 255, 255, 0.4);
         text-decoration: none;
         transition: color 0.2s ease;
     }
     .footer-social-links a:hover {
         color: #FFFFFF;
     }

     .pdf-embed-box {
         width: 100%;
         height: 75vh;
         background: #2b2b2e;
         border-radius: 8px;
         overflow: hidden;
     }
 
     @media (max-width: 991.98px) {
         .portfolio-text-side { padding: 2rem; }
         .portfolio-media-side { padding: 1.5rem 2rem 2rem 2rem; }
         .portfolio-title { font-size: 1.5rem; }
         .footer-social-links { justify-content: flex-start; margin-top: 0.75rem; }
         .premium-dark-footer { padding: 2rem 0 1rem 0; }
         .sidescroll-img-container { height: 160px; }
         .sidescroll-card-item { flex: 0 0 82vw; width: 82vw; }
     }
     @media (max-width: 767.98px) {
         .portfolio-text-side { padding: 2rem; }
         .portfolio-media-side { padding: 1.5rem 1.5rem 0 1.5rem; }
         .split-portfolio-card { top: 90px; }
         .footer-cta-title { font-size: 1.45rem; }
         .pdf-embed-box { height: 80vh; }
     }
  </style>
</head>
<body>
 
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
            <a href="index.php" class="nav-link fw-semibold d-flex align-items-center gap-2 <?php echo ($filter_kategori == '') ? 'text-success' : ''; ?>">
              <i class="bi bi-house-door"></i> Beranda
            </a>
          </li>
          <li class="nav-item">
            <a href="sampah.php" class="nav-link fw-semibold d-flex align-items-center gap-2 <?php echo ($filter_kategori == 'Sampah') ? 'text-success' : ''; ?>">
              <i class="bi bi-trash3"></i> Edukasi Sampah
            </a>
          </li>
          <li class="nav-item">
            <a href="pilah.php" class="nav-link fw-semibold d-flex align-items-center gap-2 <?php echo ($filter_kategori == 'Stunting') ? 'text-success' : ''; ?>">
              <i class="bi bi-heart-pulse"></i> Pilah Sampah
            </a>
          </li>

        </ul>

      </div>
    </div>
  </nav>
 
  <section class="hero-video-section" id="hero">
    <div class="hero-media-wrapper">
        <?php if ($is_video): ?>
            <video autoplay muted loop playsinline key="<?php echo $path_media; ?>">
              <source src="<?php echo htmlspecialchars($path_media); ?>" type="video/mp4">
            </video>
        <?php else: ?>
            <img src="<?php echo htmlspecialchars($path_media); ?>" class="hero-bg-img" alt="Latar Belakang Desa">
        <?php endif; ?>
    </div>
    
    <div class="video-overlay"></div>
    <div class="video-content-overlay">
      <h1 class="fw-bold mb-3" data-aos="fade-up" data-aos-duration="800" style="font-size: 2.8rem; letter-spacing: -0.5px;"> <?php echo htmlspecialchars($banner_judul); ?></h1>
      <p class="mx-auto mb-4" data-aos="fade-up" data-aos-duration="1000" style="font-size: 1.15rem; max-width: 650px; opacity: 0.95;"><?php echo htmlspecialchars($banner_desk); ?></p>
      <div data-aos="fade-up" data-aos-duration="1200">
         <button class="btn-premium-video btn-nav-action" data-bs-toggle="modal" data-bs-target="#formFasilitasModal">Mulai Pengajuan Online 🚀</button>
      </div>
    </div>
  </section>
 
  <div class="container" style="margin-top: 2rem;"><?php echo $notif; ?></div>
 
  <section class="py-5">
      <div class="container">
          <div class="row g-4 justify-content-center">
              <div class="col-6 col-lg-3" data-aos="slide-up" data-aos-delay="100">
                 <div class="stat-box">
                     <div class="stat-number text-success"><?php echo htmlspecialchars($db_dusun); ?></div>
                     <div class="text-muted small fw-semibold text-uppercase tracking-wider">Dusun</div>
                 </div>
              </div>
              <div class="col-6 col-lg-3" data-aos="slide-up" data-aos-delay="200">
                 <div class="stat-box">
                     <div class="stat-number text-primary"><?php echo htmlspecialchars($db_rw); ?></div>
                     <div class="text-muted small fw-semibold text-uppercase tracking-wider">RW</div>
                 </div>
              </div>
              <div class="col-6 col-lg-3" data-aos="slide-up" data-aos-delay="300">
                 <div class="stat-box">
                     <div class="stat-number text-warning"><?php echo htmlspecialchars($db_rt); ?></div>
                     <div class="text-muted small fw-semibold text-uppercase tracking-wider">RT</div>
                 </div>
              </div>
              <div class="col-6 col-lg-3" data-aos="slide-up" data-aos-delay="400">
                 <div class="stat-box">
                     <div class="stat-number text-danger"><?php echo htmlspecialchars($db_program); ?></div>
                     <div class="text-muted small fw-semibold text-uppercase tracking-wider">Program KKN</div>
                 </div>
              </div>
          </div>
      </div>
  </section>
 
  <!-- SECTION ARTIKEL BERANDA -->
  <section class="py-5 bg-white" id="courses" style="border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
    <div class="container py-2">
      <div class="row mb-5">
        <div class="col-12 col-lg-8 section-title-wrapper">
          <h2 class="fw-extrabold text-dark m-0 d-flex align-items-center gap-2" style="font-size: 2.25rem; letter-spacing: -1px; font-weight:800;">
            💡 <?php echo $judul_section; ?>
          </h2>
          <p class="text-muted mt-2 mb-0" style="font-size: 1rem; max-width: 720px; line-height: 1.5;">
            <?php echo $deskripsi_section; ?>
          </p>
          <div class="header-line-decorator"></div>
        </div>
      </div>
 
      <div class="sticky-cards-stack-wrapper">
        <?php 
        if (mysqli_num_rows($query_edukasi) > 0): 
            $index_counter = 0;
            $pastel_classes = ['pastel-green-card', 'pastel-orange-card', 'pastel-purple-card', 'pastel-blue-card'];
            
            while($row = mysqli_fetch_assoc($query_edukasi)): 
                $isi_bersih = strip_tags($row['isi']);
                $jumlah_kata = str_word_count($isi_bersih);
                $estimasi_baca = ceil($jumlah_kata / 200); 
                if($estimasi_baca < 1) $estimasi_baca = 1;
                $gambar_thumbnail = $row['foto1']; 
                $highlight_konten = mb_strimwidth($isi_bersih, 0, 160, "...");
                $current_pastel = $pastel_classes[$index_counter % count($pastel_classes)];
        ?>
            <div class="split-portfolio-card <?php echo $current_pastel; ?>">
              <div class="row g-0 align-items-center">
                
                <!-- Sisi Media / Foto (Tampil di atas pada Mobile) -->
                <div class="col-12 col-md-6 order-1 order-md-2">
                  <div class="portfolio-media-side">
                    <div class="portfolio-img-box">
                      <?php if (!empty($gambar_thumbnail) && file_exists($gambar_thumbnail)): ?>
                          <img src="<?php echo htmlspecialchars($gambar_thumbnail); ?>" alt="Thumbnail" loading="lazy">
                      <?php else: ?>
                          <div class="edu-placeholder-svg d-flex align-items-center justify-content-center bg-secondary-subtle rounded-4 p-5" style="width: 100%; height: 250px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2z"/><circle cx="9.5" cy="9.5" r="2.5"/><path d="m22 13-4-4-5 5-3-3-6 6"/></svg>
                          </div>
                      <?php endif; ?>
                    </div>
                    
                    <!-- Info Meta khusus Desktop -->
                    <div class="row text-start px-1 mt-3 d-none d-md-flex w-100">
                      <div class="col-6">
                        <div class="mini-stat-label">Kategori</div>
                        <div class="mini-stat-value">
                          <?php echo htmlspecialchars($row['kategori'] == 'Lingkungan' ? 'Lingkungan Hidup' : ($row['kategori'] == 'Kesehatan' ? 'Kesehatan Masyarakat' : $row['kategori'])); ?>
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="mini-stat-label">Waktu Baca</div>
                        <div class="mini-stat-value"><?php echo $estimasi_baca; ?> <span style="font-size: 0.9rem; font-weight: 500; color: #7f8c8d;">min</span></div>
                      </div>
                    </div>
                  </div>
                </div>
 
                <!-- Sisi Teks / Konten (Tampil di bawah pada Mobile) -->
                <div class="col-12 col-md-6 order-2 order-md-1">
                  <div class="portfolio-text-side">
                    <div>
                      <h3 class="portfolio-title mb-3"><?php echo htmlspecialchars($row['judul']); ?></h3>
                      <p class="portfolio-desc mb-4"><?php echo $highlight_konten; ?></p>
                    </div>
 
                    <!-- Info Meta khusus Mobile -->
                    <div class="row text-start g-2 mb-4 d-md-none">
                      <div class="col-6">
                        <div class="mini-stat-label">Kategori</div>
                        <div class="mini-stat-value" style="font-size: 0.95rem; font-weight: 700;">
                          <?php echo htmlspecialchars($row['kategori'] == 'Lingkungan' ? 'Lingkungan Hidup' : ($row['kategori'] == 'Kesehatan' ? 'Kesehatan Masyarakat' : $row['kategori'])); ?>
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="mini-stat-label">Waktu Baca</div>
                        <div class="mini-stat-value" style="font-size: 0.95rem; font-weight: 700;"><?php echo $estimasi_baca; ?> min</div>
                      </div>
                    </div>
 
                    <?php if ($row['kategori'] == 'Lingkungan'): ?>
                        <a href="index.php?kategori=Sampah#courses" class="btn-case-study shadow-sm">View Case Study</a>
                    <?php elseif ($row['kategori'] == 'Kesehatan'): ?>
                        <a href="pilah.php" class="btn-case-study shadow-sm">View Case Study</a>
                    <?php else: ?>
                        <a href="kegiatan.php" class="btn-case-study shadow-sm">View Case Study</a>
                    <?php endif; ?>
                  </div>
                </div>
 
              </div>
            </div>
        <?php 
            $index_counter++;
            endwhile; 
        else: 
        ?>
            <div class="w-100 text-center text-muted py-5 fw-medium bg-light rounded-4">📭 Belum ada materi kegiatan pada kategori menu ini.</div>
        <?php endif; ?>
      </div>
    </div>
  </section>
 
  <!-- MARQUEE SLIDER DOKUMENTASI -->
  <?php 
  $q_marquee = mysqli_query($koneksi, "SELECT * FROM konten_edukasi WHERE jenis_konten='marquee' ORDER BY id DESC");
  if(mysqli_num_rows($q_marquee) > 0): 
  ?>
  <section class="py-5 bg-white">
      <div class="container py-2">
          <div class="row mb-4">
              <div class="col-12 section-title-wrapper">
                  <h2 class="fw-extrabold text-dark m-0" style="font-size: 2.25rem; letter-spacing: -1px; font-weight:800;"><?php echo htmlspecialchars($marquee_judul); ?></h2>
                  <p class="text-muted mt-2 mb-0" style="max-width:700px; line-height:1.6;"><?php echo htmlspecialchars($marquee_desk); ?></p>
                  <div class="header-line-decorator"></div>
              </div>
          </div>
      </div>
      <div class="marquee-container">
          <div class="marquee-track">
              <?php 
              while($item = mysqli_fetch_assoc($q_marquee)) {
                  echo '<div class="marquee-card-wrapper">
                            <div class="marquee-card"><img src="'.htmlspecialchars($item['foto1']).'" alt="Dokumentasi" loading="lazy"></div>
                            <div class="marquee-card-caption">'.htmlspecialchars($item['judul']).'</div>
                        </div>';
              }
              ?>
          </div>
      </div>
  </section>
  <?php endif; ?>
 
  <!-- SIDE-SCROLL SLIDESHOW ON SCROLL (DISESUAIKAN AGAR TIDAK TERLALU BESAR & TIDAK TERPOTONG) -->
  <?php 
  $q_sidescroll = mysqli_query($koneksi, "SELECT * FROM konten_edukasi WHERE jenis_konten='sidescroll' ORDER BY id DESC");
  if(mysqli_num_rows($q_sidescroll) > 0): 
  ?>
  <section class="sidescroll-scroll-container" id="sidescrollTriggerArea">
      <div class="sidescroll-sticky-box">
          <div class="container mb-4">
              <div class="row">
                  <div class="col-12 section-title-wrapper">
                      <h2 class="fw-extrabold text-dark m-0" style="font-size: 2.25rem; letter-spacing: -1px; font-weight:800;"><?php echo htmlspecialchars($sidescroll_judul); ?></h2>
                      <p class="text-muted mt-2 mb-0" style="max-width:700px; line-height:1.6;"><?php echo htmlspecialchars($sidescroll_desk); ?></p>
                      <div class="header-line-decorator"></div>
                  </div>
              </div>
          </div>
          <div class="sidescroll-wrapper" id="horizontalMarqueeTrack">
              <?php 
              while($ss_row = mysqli_fetch_assoc($q_sidescroll)):
                  $isi_text = strip_tags($ss_row['isi']);
                  $cover_path = isset($ss_row['foto1']) ? $ss_row['foto1'] : '';
                  $file_pdf   = isset($ss_row['file_pdf']) ? $ss_row['file_pdf'] : '';
                  
                  $has_cover = (!empty($cover_path) && file_exists($cover_path));
                  $has_pdf   = (!empty($file_pdf) && file_exists($file_pdf));
              ?>
                  <div class="sidescroll-card-item">
                      <div class="sidescroll-img-container position-relative">
                          <?php if ($has_cover): ?>
                              <!-- Tampilkan Gambar Cover yang Diunggah Admin secara Responsif Utuh -->
                              <img src="<?php echo htmlspecialchars($cover_path); ?>" alt="Cover Artikel" loading="lazy">
                          <?php else: ?>
                              <!-- Tampilan Default Jika Tanpa Gambar Cover -->
                              <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-white bg-dark p-4">
                                  <i class="bi bi-file-earmark-pdf text-danger display-3 mb-2"></i>
                                  <span class="badge bg-danger mb-2">Dokumen Artikel PDF</span>
                                  <small class="text-white-50 text-center text-truncate max-w-100 px-3"><?php echo basename($file_pdf); ?></small>
                              </div>
                          <?php endif; ?>
                      </div>
                      <div class="sidescroll-body">
                          <div>
                              <h3 class="sidescroll-title"><?php echo htmlspecialchars($ss_row['judul']); ?></h3>
                              <p class="sidescroll-text"><?php echo nl2br(htmlspecialchars($isi_text)); ?></p>
                          </div>
                          <div class="pt-2 d-flex flex-wrap gap-2 align-items-center">
                              <?php if ($has_pdf): ?>
                                  <button type="button" 
                                          class="btn-case-study bg-dark text-white rounded-pill px-4 py-2 text-decoration-none fw-semibold border-0" 
                                          onclick="bukaKontenArtikel('<?php echo htmlspecialchars($file_pdf); ?>', 'pdf', '<?php echo htmlspecialchars(addslashes($ss_row['judul'])); ?>')">
                                      <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Buka Full PDF
                                  </button>
                                  <a href="<?php echo htmlspecialchars($file_pdf); ?>" target="_blank" download class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold small">
                                      <i class="bi bi-download"></i> Unduh
                                  </a>
                              <?php elseif ($has_cover): ?>
                                  <button type="button" 
                                          class="btn-case-study bg-dark text-white rounded-pill px-4 py-2 text-decoration-none fw-semibold border-0" 
                                          onclick="bukaKontenArtikel('<?php echo htmlspecialchars($cover_path); ?>', 'image', '<?php echo htmlspecialchars(addslashes($ss_row['judul'])); ?>')">
                                      <i class="bi bi-eye-fill me-1"></i> Buka Full Artikel
                                  </button>
                              <?php endif; ?>
                          </div>
                      </div>
                  </div>
              <?php endwhile; ?>
          </div>
      </div>
  </section>
  <?php endif; ?>
 
  <!-- ULTRA-SLIM PREMIUM DARK CTA FOOTER -->
  <footer class="premium-dark-footer">
      <div class="container">
          <div class="row align-items-center g-3">
              <div class="col-12 col-md-7 text-start">
                  <h2 class="footer-cta-title m-0"><?php echo htmlspecialchars($footer_cta); ?></h2>
              </div>
              <div class="col-12 col-md-5 text-md-end d-flex flex-column align-items-md-end gap-2">
                  <div>
                      <a href="#" class="btn-footer-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#formFasilitasModal"><?php echo htmlspecialchars($footer_button); ?></a>
                  </div>
                  <div class="footer-creator-box">
                      <i class="bi bi-person-circle"></i>
                      <span><?php echo htmlspecialchars($footer_creator); ?></span>
                  </div>
              </div>
          </div>
          <div class="row footer-bottom-bar">
              <div class="col-12 col-md-6 text-start">
                  <span style="color: rgba(255,255,255,0.35);">Edukasi Sampah  &copy; 2026. Designed by </span>
                  <a href="#" class="footer-copyright-link">Kelompok KKN Informatika</a>
              </div>
              <div class="col-12 col-md-6">
                  <div class="footer-social-links">
                      <a href="https://linkedin.com" target="_blank">LinkedIn</a>
                      <a href="https://instagram.com" target="_blank">Instagram</a>
                      <a href="https://twitter.com" target="_blank">Twitter</a>
                      <a href="mailto:kkn@desa.id">Mail</a>
                  </div>
              </div>
          </div>
      </div>
  </footer>
 
  <!-- MODAL VIEWER MULTIMEDIA & DOKUMEN PDF FULL -->
  <div class="modal fade" id="modalArtikelViewer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-fullscreen-sm-down">
      <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
        <div class="modal-header bg-dark text-white border-bottom-0 py-3 px-4 d-flex justify-content-between align-items-center">
          <h5 class="modal-title fs-6 fw-bold d-flex align-items-center gap-2 m-0" id="modalArtikelJudul">
            <i class="bi bi-file-earmark-text text-success"></i> Detail Artikel / Dokumen
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-0 bg-secondary-subtle">
          <!-- AREA VIEWPORT EMBED DOKUMEN PDF NATIVE -->
          <div id="pdfViewerContainer" class="pdf-embed-box d-none"></div>
          
          <!-- Kontainer Tampilan Gambar Full -->
          <div id="imageViewerBox" class="w-100 d-none text-center p-4" style="min-height: 60vh;">
            <img src="" id="imageViewerSrc" class="img-fluid rounded-4 shadow-sm" style="max-height: 75vh; object-fit: contain;">
          </div>
        </div>
        <div class="modal-footer bg-white border-top-0 py-2 px-4 justify-content-between align-items-center">
          <small class="text-muted"><i class="bi bi-shield-check text-success me-1"></i> Dokumen Resmi Edukasi Sampah </small>
          <a href="" id="btnDownloadPDFModal" target="_blank" download class="btn btn-sm btn-success rounded-pill px-4 fw-bold d-none">
            <i class="bi bi-download me-1"></i> Unduh Berkas
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL FORM FASILITAS -->
  <div class="modal fade" id="formFasilitasModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 shadow border-0">
        <div class="modal-header border-bottom-0 p-4 pb-0"><h1 class="modal-title fs-5 fw-bold" style="color: #0f172a;">Form Pengajuan Fasilitas</h1><button type="button" class="btn-close" data-bs-dismiss='modal'></button></div>
        <div class="modal-body p-4">
          <form action="" method="POST">
            <div class="mb-3"><label class="form-label small text-secondary fw-bold">Nama Lengkap Warga / RT:</label><input type="text" name="nama_pengaju" class="form-control" placeholder="Contoh: Pak RT Suherman" required></div>
            <div class="mb-3"><label class="form-label small text-secondary fw-bold">Nomor Wilayah RT/RW:</label><input type="text" name="wilayah_rw" class="form-control" placeholder="Contoh: RT 02 / RW 05" required></div>
            <div class="mb-3"><label class="form-label small text-secondary fw-bold">Sarana yang Diminta:</label><select name="fasilitas" class="form-select"><option value="Tempat Sampah Pilah">🗑️ Kotak Tong Sampah Pilah Organik</option><option value="Gerobak Sampah Keliling">🛒 Alat Gerobak Sampah Motor</option><option value="Alat Fogging Pestisida">💨 Alat Fogging Nyamuk DBD</option><option value="Bahan PMT Nutrisi Balita">🍼 Paket Nutrisi PMT Posyandu Balita</option></select></div>
            <div class="mb-4"><label class="form-label small text-secondary fw-bold">Alasan Urgensi Pengadaan:</label><textarea name="alasan" class="form-control" rows="4" placeholder="Jelaskan kondisi lapangan..." required></textarea></div>
            <div class="d-grid"><button type="submit" name="kirim_laporan" class="btn btn-success py-2.5 fw-bold btn-nav-action rounded-3 shadow-sm">Kirim Laporan Ke Kelurahan 🚀</button></div>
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
      
      const scrollContainer = document.getElementById('sidescrollTriggerArea');
      const horizontalTrack = document.getElementById('horizontalMarqueeTrack');
      
      if(scrollContainer && horizontalTrack) {
          const containerTop = scrollContainer.offsetTop;
          const containerHeight = scrollContainer.offsetHeight;
          const windowHeight = window.innerHeight;
          const currentScroll = window.scrollY;
          
          if (currentScroll >= containerTop && currentScroll <= (containerTop + containerHeight - windowHeight)) {
              const scrolledPixels = currentScroll - containerTop;
              const maxScrollablePixels = containerHeight - windowHeight;
              const maxHorizontalMove = horizontalTrack.scrollWidth - window.innerWidth;
              
              const scrollPercentage = scrolledPixels / maxScrollablePixels;
              const translateX = scrollPercentage * maxHorizontalMove;
              
              horizontalTrack.style.transform = `translateX(-${translateX}px)`;
          }
      }
    });

    // FUNGSI UTAMA UNTUK RENDERING KONTEN ARTIKEL/PDF (LOGIKA DETEKSI SMART RESPONSIF HP/DESKTOP)
    function bukaKontenArtikel(filePath, type, judul) {
      const pdfContainer = document.getElementById('pdfViewerContainer');
      const imgBox = document.getElementById('imageViewerBox');
      const imgSrc = document.getElementById('imageViewerSrc');
      const btnDownload = document.getElementById('btnDownloadPDFModal');
      const titleEl = document.getElementById('modalArtikelJudul');

      titleEl.innerHTML = '<i class="bi bi-file-earmark-text text-success me-2"></i>' + judul;

      if (type === 'pdf') {
        // DETEKSI LAYAR HP (Mobile Width < 768px)
        const isMobile = window.innerWidth < 768;
        
        if (isMobile) {
            // Khusus HP: Buka langsung di tab browser agar pembaca PDF Android/iOS menangani scroll 100% mulus
            window.open(filePath, '_blank');
            return;
        }

        // Untuk Desktop/Laptop: Tampilkan modal iframe utuh
        pdfContainer.classList.remove('d-none');
        imgBox.classList.add('d-none');

        pdfContainer.innerHTML = '<iframe src="' + filePath + '#toolbar=0&navpanes=0&view=FitH" class="w-100 h-100" style="min-height:75vh; border:none;"></iframe>';

        btnDownload.href = filePath;
        btnDownload.classList.remove('d-none');

        const modal = new bootstrap.Modal(document.getElementById('modalArtikelViewer'));
        modal.show();
      } else {
        imgSrc.src = filePath;
        imgBox.classList.remove('d-none');
        pdfContainer.classList.add('d-none');
        btnDownload.classList.add('d-none');

        const modal = new bootstrap.Modal(document.getElementById('modalArtikelViewer'));
        modal.show();
      }
    }
  </script>
</body>
</html>