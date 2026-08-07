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
        $notif = "<div class='alert alert-success alert-dismissible fade show rounded-4 shadow-sm' role='alert'>🎉 Sukses! Pengajuan fasilitas Anda berhasil dikirim.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
    }
}
?>
 
<!DOCTYPE html>
<html lang="id" style="scroll-behavior: smooth;">
<head>
  <meta charset="UTF-8" />
  <title>MYfamily - Anggota KKN Desa Sehat</title>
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
         margin: 0;
     }
     
     h1, h2, h3, h4, .navbar-brand {
         font-family: 'Plus Jakarta Sans', sans-serif !important;
     }

     /* NAVBAR SINKRON */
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

     .myfamily-container {
         max-width: 1100px;
         margin: 0 auto;
         padding: 2rem 1.5rem 6rem 1.5rem;
     }
     .hero-title {
         font-size: 3rem;
         font-weight: 800;
         letter-spacing: -1.5px;
         color: #111827;
     }
     .hero-desc {
         font-size: 1.15rem;
         color: #4B5563;
         max-width: 650px;
     }

     .division-section {
         margin-bottom: 4.5rem;
         text-align: center;
     }
     .division-heading {
         font-size: 1.5rem;
         font-weight: 700;
         color: #1F2937;
         display: inline-block;
         padding: 8px 24px;
         background: #FFFFFF;
         border: 1px solid #E5E7EB;
         border-radius: 50px;
         margin-bottom: 2.5rem;
         box-shadow: 0 2px 10px rgba(0,0,0,0.02);
     }

     /* CARD DENGAN BORDER RGB MENYALA */
     .team-card-glow {
         position: relative;
         border-radius: 24px;
         padding: 3px;
         background: linear-gradient(60deg, #FF0055, #7A00FF, #00FFFF, #22C55E);
         background-size: 300% 300%;
         animation: rgbGlowAnimation 6s ease infinite;
         box-shadow: 0 10px 25px rgba(0,0,0,0.04);
         transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s ease;
         cursor: pointer;
         height: 100%;
         text-align: left;
     }
     .team-card-glow:hover {
         transform: translateY(-6px);
         box-shadow: 0 0 20px rgba(34, 197, 94, 0.35), 0 0 30px rgba(0, 255, 255, 0.25);
     }
     @keyframes rgbGlowAnimation {
         0% { background-position: 0% 50%; }
         50% { background-position: 100% 50%; }
         100% { background-position: 0% 50%; }
     }

     .team-card-inner {
         background-color: #FFFFFF;
     }
     
     .team-img-wrapper {
         width: 100%;
         aspect-ratio: 4 / 4.5;
         background-color: #F3F4F6;
         position: relative;
         overflow: hidden;
         border-top-left-radius: 21px;
         border-top-right-radius: 21px;
     }
     .team-img-wrapper img,
     .team-img-wrapper video {
         width: 100%;
         height: 100%;
         object-fit: cover;
         object-position: center top;
         transition: transform 0.5s ease;
     }
     .team-card-glow:hover .team-img-wrapper img,
     .team-card-glow:hover .team-img-wrapper video {
         transform: scale(1.05);
     }
     .team-body {
         padding: 1.25rem;
         display: flex;
         flex-direction: column;
         justify-content: space-between;
     }
     .team-name {
         font-size: 1.1rem;
         font-weight: 700;
         color: #111827;
         margin-bottom: 0.2rem;
         white-space: nowrap;
         overflow: hidden;
         text-overflow: ellipsis;
     }
     .team-role {
         font-size: 0.85rem;
         color: #2E7D32;
         font-weight: 600;
         margin-bottom: 0.5rem;
     }
     .team-quote {
         font-size: 0.82rem;
         color: #6B7280;
         font-style: italic;
         line-height: 1.4;
         display: -webkit-box;
         -webkit-line-clamp: 2;
         -webkit-box-orient: vertical;
         overflow: hidden;
     }

     /* PERBAIKAN MODAL: Menghilangkan warna hitam di samping */
     .modal-media-wrapper {
         width: 100%;
         max-height: 420px;
         background-color: #FFFFFF; /* Diubah menjadi putih bersih agar tidak ada kotak hitam */
         border-radius: 16px;
         overflow: hidden;
         display: flex;
         align-items: center;
         justify-content: center;
         margin-bottom: 1.5rem;
     }
     .modal-media-wrapper img,
     .modal-media-wrapper video {
         width: 100%;
         height: 100%;
         max-height: 420px;
         object-fit: cover; /* Menggunakan cover agar melebar penuh secara rapi */
         object-position: center top;
     }

     .clean-footer {
         border-top: 1px solid #E5E7EB;
         padding: 3rem 0;
         color: #9CA3AF;
         font-size: 0.85rem;
         background-color: #FFFFFF;
         margin-top: 4rem;
     }
  </style>
</head>
<body>
 
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg custom-navbar fixed-top py-3">
    <div class="container">
      <a class="navbar-brand d-inline-flex gap-2 align-items-center lh-1" href="index.php">
        <span class="text-success">
          <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0" /><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0" /><path d="M3 6l0 13" /><path d="M12 6l0 13" /><path d="M21 6l0 13" /></svg>
        </span>
        <span class="fw-bold text-dark" style="font-size: 1.25rem; letter-spacing: -0.5px;">Edukasi Sampah</span>
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-3 row-gap-2 pt-3 pt-lg-0">
          <li class="nav-item"><a href="index.php" class="nav-link fw-semibold"><i class="bi bi-house-door"></i> Beranda</a></li>
          <li class="nav-item"><a href="sampah.php" class="nav-link fw-semibold"><i class="bi bi-trash3"></i> Edukasi Sampah</a></li>
          <li class="nav-item"><a href="pilah.php" class="nav-link fw-semibold"><i class="bi bi-heart-pulse"></i> Pilah Sampah</a></li>
          <li class="nav-item"><a href="myfamily.php" class="nav-link fw-semibold active-page"><i class="bi bi-people"></i> MYfamily</a></li>
        </ul>
      </div>
    </div>
  </nav>
 
  <div class="container"><?php echo $notif; ?></div>
 
  <!-- KONTEN -->
  <main class="myfamily-container">
      <header class="mb-5 text-center" data-aos="fade-up" data-aos-duration="800">
          <h1 class="hero-title mb-3">MYfamily KKN Desa Cikampek Barat</h1>
          <p class="hero-desc mx-auto">Kenali formasi lengkap anggota tim KKN yang dikelompokkan rapi ke dalam sekat divisi pengabdian.</p>
      </header>
 
      <?php
      $daftar_sekat = [
          'Ketua & Wakil Ketua' => '👑 Ketua & Wakil Ketua',
          'Sekretaris' => '📋 Sekretaris',
          'Bendahara' => '💰 Bendahara',
          'Humas' => '🤝 Humas',
          'Acara' => '🎉 Acara',
          'Konsumsi' => '🍲 Konsumsi',
          'Logistik' => '🛠️ Logistik',
          'PDD' => '📸 PDD'
      ];
 
      $cek_tabel = mysqli_query($koneksi, "SHOW TABLES LIKE 'anggota_kkn'");
      $data_anggota = [];
 
      if(mysqli_num_rows($cek_tabel) > 0) {
          $res = mysqli_query($koneksi, "SELECT * FROM anggota_kkn ORDER BY id ASC");
          while($r = mysqli_fetch_assoc($res)) {
              $data_anggota[] = $r;
          }
      }
 
      foreach($daftar_sekat as $key_divisi => $nama_sekat):
          $anggota_divisi = array_filter($data_anggota, function($m) use ($key_divisi) {
              return strcasecmp(trim($m['divisi']), trim($key_divisi)) === 0;
          });
 
          if(count($anggota_divisi) > 0):
      ?>
          <section class="division-section" data-aos="fade-up" data-aos-duration="800">
              <h2 class="division-heading"><?php echo $nama_sekat; ?></h2>
              <div class="row g-4 justify-content-center">
                  <?php foreach($anggota_divisi as $m): 
                        $media_path = !empty($m['foto']) ? $m['foto'] : 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=600';
                        $ext_m = strtolower(pathinfo($media_path, PATHINFO_EXTENSION));
                        $is_vid = in_array($ext_m, ['mp4', 'webm', 'ogg', 'mov']);
                  ?>
                      <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                          <div class="team-card-glow" onclick="bukaModalDetail('<?php echo htmlspecialchars($m['nama']); ?>', '<?php echo htmlspecialchars($m['jabatan']); ?>', '<?php echo htmlspecialchars($m['divisi']); ?>', '<?php echo htmlspecialchars($media_path); ?>', '<?php echo $is_vid ? '1' : '0'; ?>', '<?php echo htmlspecialchars(addslashes($m['quote'] ?? '')); ?>')">
                              <div class="team-card-inner rounded-4 overflow-hidden h-100 d-flex flex-column">
                                  <div class="team-img-wrapper">
                                      <?php if($is_vid): ?>
                                          <video src="<?php echo htmlspecialchars($media_path); ?>" autoplay muted loop playsinline></video>
                                      <?php else: ?>
                                          <img src="<?php echo htmlspecialchars($media_path); ?>" alt="<?php echo htmlspecialchars($m['nama']); ?>" loading="lazy">
                                      <?php endif; ?>
                                  </div>
                                  <div class="team-body flex-grow-1">
                                      <div>
                                          <h3 class="team-name"><?php echo htmlspecialchars($m['nama']); ?></h3>
                                          <div class="team-role"><?php echo htmlspecialchars($m['jabatan']); ?></div>
                                      </div>
                                      <?php if(!empty($m['quote'])): ?>
                                          <p class="team-quote mb-0">"<?php echo htmlspecialchars($m['quote']); ?>"</p>
                                      <?php endif; ?>
                                  </div>
                              </div>
                          </div>
                      </div>
                  <?php endforeach; ?>
              </div>
          </section>
      <?php 
          endif;
      endforeach; 
      ?>
  </main>
 
  <!-- MODAL PREVIEW FULL -->
  <div class="modal fade" id="modalDetailAnggota" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content rounded-4 border-0 shadow-lg p-4 bg-white text-dark">
        <div class="modal-header border-0 pb-0">
          <span class="badge bg-success text-white px-3 py-1 rounded-pill" id="modalDivisiBadge">Divisi</span>
          <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-center pt-2">
            <div class="modal-media-wrapper">
                <img src="" id="modalFotoAnggota" class="w-100 h-100">
                <video src="" id="modalVideoAnggota" class="w-100 h-100 d-none" autoplay muted loop playsinline></video>
            </div>
            <h2 class="fw-bold text-dark fs-3 mb-1" id="modalNamaAnggota">Nama Anggota</h2>
            <p class="text-success fw-semibold fs-6 mb-3" id="modalJabatanAnggota">Jabatan</p>
            <p class="text-muted fst-italic px-3 mb-0" id="modalQuoteAnggota">"Quote anggota..."</p>
        </div>
      </div>
    </div>
  </div>
 
  <footer class="clean-footer text-center">
    <div class="container">
        <p class="mb-0">&copy; 2026 Kelompok KKN Informatika. MYfamily - Bersama Mengabdi Untuk Negeri.</p>
    </div>
  </footer>
 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
    AOS.init({ once: true, duration: 700, easing: 'ease-out-cubic' });
 
    function bukaModalDetail(nama, jabatan, divisi, mediaPath, isVideo, quote) {
        document.getElementById('modalNamaAnggota').innerText = nama;
        document.getElementById('modalJabatanAnggota').innerText = jabatan;
        document.getElementById('modalDivisiBadge').innerText = divisi;
        document.getElementById('modalQuoteAnggota').innerText = quote ? `"${quote}"` : '“Mengabdi dengan sepenuh hati.”';
        
        const imgEl = document.getElementById('modalFotoAnggota');
        const vidEl = document.getElementById('modalVideoAnggota');
 
        if (isVideo === '1') {
            imgEl.classList.add('d-none');
            vidEl.classList.remove('d-none');
            vidEl.src = mediaPath;
        } else {
            vidEl.classList.add('d-none');
            vidEl.src = '';
            imgEl.classList.remove('d-none');
            imgEl.src = mediaPath;
        }
        
        var myModal = new bootstrap.Modal(document.getElementById('modalDetailAnggota'));
        myModal.show();
    }
  </script>
</body>
</html>