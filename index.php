<?php
include_once __DIR__ . '/includes/header.php';


try {
  $stmtPhone = $pdo->prepare("SELECT phone FROM companies LIMIT 1");
  $stmtPhone->execute();
  $companyPhone = $stmtPhone->fetch(PDO::FETCH_ASSOC);

  // convert ke format angka (628xxx)
  $adminPhone = preg_replace('/[^0-9]/', '', $companyPhone['phone']);
} catch (PDOException $e) {
  $adminPhone = "6289684315134"; // fallback kalau error
}

// Ambil data Company di DB
try {
  $stmt = $pdo->prepare("SELECT * FROM companies LIMIT 1");
  $stmt->execute();
  $company = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  echo "<p class='text-danger'>Error: " . $e->getMessage() . "</p>";
}

// Ambil data testimoni dari database
try {
  $stmt = $pdo->prepare("SELECT * FROM galleries WHERE category = 'testimonial' ORDER BY created_at DESC");
  $stmt->execute();
  $testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  $testimonials = []; // fallback jika error
}

// Ambil data brosur dari database
try {
  $stmt = $pdo->prepare("SELECT * FROM galleries WHERE category = 'brosur' ORDER BY created_at DESC");
  $stmt->execute();
  $brosurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  $brosurs = []; // fallback jika error
}
?>


<!-- Hero Section -->
<section id="home" class="hero d-flex align-items-center justify-content-center text-center text-white">
  <div class="overlay"></div>
  <div class="container position-relative">
    <!-- SVG untuk teks melengkung -->
    <svg viewBox="0 0 800 400" class="w-100" style="max-width:800px;">
      <defs>
        <!-- Path melengkung untuk baris pertama -->
        <path id="curve1" d="M 50 250 Q 400 80 750 250" />
        <!-- Path melengkung untuk baris kedua -->
        <path id="curve2" d="M 70 330 Q 400 160 730 330" />
      </defs>

      <!-- Baris pertama -->
      <text text-anchor="middle" font-size="60" font-weight="900" fill="#dba52f">
        <textPath href="#curve1" startOffset="50%">
          RUMAH 2 LANTAI
        </textPath>
      </text>

      <!-- Baris kedua -->
      <text text-anchor="middle" font-size="60" font-weight="900" fill="#dba52f">
        <textPath href="#curve2" startOffset="50%">
          TANPA DP SIAP HUNI
        </textPath>
      </text>
    </svg>
    <!-- <h1 class="fw-bold display-4 bg-warning text-white px-3 py-2 rounded-3 d-inline-block">
      RUMAH 2 LANTAI<br>TANPA DP SIAP HUNI
    </h1> -->
    <div class="mt-4">
      <a href="<?= $base_url ?>index.php#project" class="btn btn-warning btn-lg fw-bold px-4 py-2">
        <i class="fas fa-rocket me-2 btn-icon"></i>
        <span class="btn-text">LANJUTKAN</span>
        <i class="fas fa-arrow-right ms-2 btn-arrow"></i>
      </a>
    </div>
  </div>
</section>
<!-- Close Hero Section -->



<!-- Section Project -->
<section id="project" class="py-5 bg-light" style="min-height:100vh;">
  <div class="container">
    <div class="row mb-4 text-center">
      <div class="col">
        <h2 class="fw-bold mt-5">Project Kami</h2>
        <p class="text-muted">Beberapa proyek terbaru yang telah kami kerjakan</p>
      </div>
    </div>

    <!-- Swiper Wrapper -->
    <div class="swiper projectSwiper">
      <div class="swiper-wrapper">

        <?php
        try {
          $stmt = $pdo->prepare("
            SELECT id, name, location, price_start, cover_image, stock
            FROM projects
            ORDER BY created_at DESC
          ");
          $stmt->execute();

          $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

          if ($projects) {
            foreach ($projects as $row) {
        ?>
              <div class="swiper-slide">
                <div class="card shadow-sm h-100 position-relative">
                  <!-- Status Label -->
                  <div class="position-absolute end-0 top-0 m-2">
                    <?php
                    $statusClass = $row['stock'] <= 0 ? 'bg-danger' : 'bg-success';
                    $statusText = $row['stock'] <= 0 ? 'Sold Out' : $row['stock'] . ' Available';
                    echo '<div class="badge ' . $statusClass . ' px-3 py-2 fs-6 rounded-pill">' . $statusText . '</div>';
                    ?>
                  </div>
                  <!-- Gambar Project -->
                  <div class="project-img-wrapper">
                    <img src="<?= $base_url . htmlspecialchars($row['cover_image']); ?>"
                      class="card-img-top"
                      alt="<?= htmlspecialchars($row['name']); ?>">
                  </div>

                  <div class="card-body d-flex flex-column">
                    <!-- Nama Project -->
                    <h5 class="card-title fw-bold"><?= htmlspecialchars($row['name']); ?></h5>

                    <!-- Lokasi -->
                    <p class="text-muted mb-2">
                      <i class="fas fa-map-marker-alt text-danger"></i>
                      <?= htmlspecialchars($row['location']); ?>
                    </p>

                    <div class="mt-auto">
                      <!-- Harga -->
                      <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted">Start From</span>
                        <span class="project-price">
                          Rp <?= number_format($row['price_start'], 0, ',', '.'); ?>
                        </span>
                      </div>

                      <!-- Tombol -->
                      <a href="project-detail.php?id=<?= $row['id']; ?>"
                        class="btn btn-warning w-100 fw-bold">
                        <i class="fas fa-info-circle me-2 btn-icon"></i>
                        <span class="btn-text">Detail</span>
                        <i class="fas fa-arrow-right ms-2 btn-arrow"></i>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
        <?php
            }
          } else {
            echo '
            <div class="d-flex justify-content-center align-items-center w-100" style="min-height:200px;">
              <p class="text-muted fw-bold">Belum ada project tersedia.</p>
            </div>
            ';
          }
        } catch (PDOException $e) {
          echo "<p class='text-danger'>Error: " . $e->getMessage() . "</p>";
        }
        ?>
      </div>

      <!-- Navigasi -->
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>

      <!-- Pagination -->
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>
<!-- Close Section Project -->



<!-- Section Visi Misi Sejarah -->
<section id="about" class="py-5 position-relative">
  <div class="overlay"></div>
  <div class="container position-relative">
    <h2 class="text-center fw-bold mb-5 text-white mt-5">
      <?= htmlspecialchars($company['name']); ?>
    </h2>
    <div class="row g-4 mt-4">

      <!-- Visi -->
      <div class="col-md-4">
        <div class="card h-100 shadow-lg border-0 rounded-4 p-4 text-center" style="background: rgba(255,255,255,0.9);">
          <div class="mb-3">
            <i class="fas fa-eye fs-1 text-dark"></i>
          </div>
          <h4 class="fw-bold">Visi</h4>
          <p class="mt-3"><?= nl2br(htmlspecialchars($company['vision'])); ?></p>
        </div>
      </div>

      <!-- Misi -->
      <div class="col-md-4">
        <div class="card h-100 shadow-lg border-0 rounded-4 p-4 text-center" style="background: rgba(255,255,255,0.9);">
          <div class="mb-3">
            <i class="fas fa-rocket fs-1 text-dark"></i>
          </div>
          <h4 class="fw-bold">Misi</h4>
          <p class="text-start mt-3"><?= nl2br(htmlspecialchars($company['mission'])); ?></p>
        </div>
      </div>

      <!-- Sejarah -->
      <div class="col-md-4">
        <div class="card h-100 shadow-lg border-0 rounded-4 p-4 text-center" style="background: rgba(255,255,255,0.9);">
          <div class="mb-3">
            <i class="fas fa-history fs-1 text-dark"></i>
          </div>
          <h4 class="fw-bold">Sejarah</h4>
          <p class="mt-3 text-start"><?= nl2br(htmlspecialchars($company['history'])); ?></p>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- Close Section Visi Misi Sejarah -->



<!-- Akad & Testimoni Section -->
<section id="testimoni" class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="fw-bold mb-3 mt-5">AKAD & TESTIMONI</h2>
    <p class="text-muted mb-5">
      Setiap akad adalah langkah besar menuju mimpi. Di PT. Mulqi Sejahtera Bersama,
      kami percaya bahwa setiap kunci yang kami serahkan bukan hanya sebuah bangunan,
      melainkan awal dari cerita baru bagi keluarga. Proses akad kami berlangsung dengan
      transparan, mudah, dan penuh rasa kekeluargaan, sehingga setiap pelanggan merasa
      nyaman hingga hari penyerahan.
    </p>

    <!-- Swiper -->
    <div class="swiper mySwiper">
      <div class="swiper-wrapper">

        <?php if (!empty($testimonials)): ?>
          <?php foreach ($testimonials as $row): ?>
            <div class="swiper-slide">
              <div class="card border-0 shadow-sm rounded-4">
                <img src="<?= $base_url . htmlspecialchars($row['image_url']); ?>"
                  class="card-img-top rounded-top-4"
                  alt="<?= htmlspecialchars($row['caption'] ?? 'Testimoni'); ?>">
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="swiper-slide">
            <p class="text-muted">Belum ada testimoni tersedia</p>
          </div>
        <?php endif; ?>

      </div>

      <!-- Navigasi -->
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
    </div>
  </div>
</section>



<!-- Brosur Section -->
<section id="brosur" class="py-5 bg-white">
  <div class="container">
    <!-- Swiper -->
    <div class="swiper brosurSwiper">
      <div class="swiper-wrapper">

        <?php if (!empty($brosurs)): ?>
          <?php foreach ($brosurs as $row): ?>
            <div class="swiper-slide">
              <div class="card border-0 shadow-sm rounded-4 brosur-card brosur-show-btn" 
                   data-brosur-src="<?= $base_url . htmlspecialchars($row['image_url']); ?>"
                   data-caption="<?= htmlspecialchars($row['caption'] ?? 'Brosur'); ?>">
                <div class="brosur-image-wrapper">
                  <img src="<?= $base_url . htmlspecialchars($row['image_url']); ?>"
                    class="card-img-top rounded-top-4"
                    alt="<?= htmlspecialchars($row['caption'] ?? 'Brosur'); ?>">
                  <div class="brosur-overlay">
                    <div class="brosur-overlay-content">
                      <i class="fas fa-eye fa-2x mb-2"></i>
                      <p class="fw-bold">SEE BROCHURE</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="swiper-slide">
            <p class="text-muted">Belum ada brosur tersedia</p>
          </div>
        <?php endif; ?>

      </div>

      <!-- Navigasi -->
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
    </div>
  </div>
</section>
<!-- Close Brosur Section -->

<!-- Modal untuk Brosur (same structure as denah) -->
<div id="brosurOverlay" class="modal fade" tabindex="-1" aria-labelledby="brosurTitle" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content bg-transparent border-0">
      <div class="modal-header border-0 text-white">
        <h5 class="modal-title" id="brosurTitle">Brosur</h5>
        <button type="button" class="btn-close btn-close-white" id="closeBrosurBtn" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center p-0">
        <div class="denah-loading" id="brosurLoading" style="display: none;">
          <div class="denah-loading-spinner"></div>
          <span>Memuat brosur...</span>
        </div>
        <img id="brosurImage" src="" alt="" class="img-fluid rounded" style="display: none;">
        
        <!-- Zoom controls (floating) -->
        <div class="zoom-controls" style="display: none;">
          <button class="zoom-btn" id="brosurZoomInBtn">
            <i class="fas fa-search-plus"></i>
          </button>
          <button class="zoom-btn" id="brosurZoomOutBtn">
            <i class="fas fa-search-minus"></i>
          </button>
          <button class="zoom-btn" id="brosurZoomResetBtn">
            <i class="fas fa-undo"></i>
          </button>
          <button class="zoom-btn" id="brosurFullscreenBtn">
            <i class="fas fa-expand"></i>
          </button>
        </div>
        
        <!-- Zoom indicator -->
        <div class="zoom-indicator" style="display: none;"></div>
      </div>
    </div>
  </div>
</div>



<!-- Contact Us Section -->
<section id="contact" class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="fw-bold mb-3 mt-5">CONTACT US</h2>
    <p class="text-muted mb-4">
      Jika anda ingin bertanya lebih lanjut, bisa isi data di bawah ini :
    </p>

    <!-- Contact Form -->
    <div class="contact-box p-4 shadow rounded-4 mx-auto">
      <form id="waForm" class="form-with-label">
        <div class="row mb-3">
          <!-- First Name -->
          <div class="col-md-6">
            <label class="form-label">First Name <span class="text-danger">*</span></label>
            <input type="text" id="firstName" class="form-control" placeholder="First Name..." required>
          </div>

          <!-- Last Name -->
          <div class="col-md-6">
            <label class="form-label">Last Name <span class="text-danger">*</span></label>
            <input type="text" id="lastName" class="form-control" placeholder="Last Name..." required>
          </div>
        </div>

        <!-- Phone -->
        <div class="mb-3">
          <label class="form-label">Phone (Whatsapp) <span class="text-danger">*</span></label>
          <input type="tel" id="phone" class="form-control" placeholder="Mobile Phone..." required>
        </div>

        <!-- Email -->
        <div class="mb-3">
          <label class="form-label">Email <span class="text-danger">*</span></label>
          <input type="email" id="email" class="form-control" placeholder="E-mail address..." required>
        </div>

        <!-- Pesan -->
        <div class="mb-3">
          <label class="form-label">Pesan <span class="text-danger">*</span></label>
          <textarea id="pesan" class="form-control" rows="4" placeholder="Pesan..." required></textarea>
        </div>

        <button type="submit" class="btn btn-success px-5">
          <i class="fas fa-paper-plane me-2 btn-icon"></i>
          <span class="btn-text">Submit</span>
          <i class="fas fa-check-circle ms-2 btn-arrow"></i>
        </button>
      </form>
    </div>
  </div>
</section>

<script>
  // Set admin phone number for WhatsApp form
  window.adminPhone = "<?= $adminPhone ?>";
</script>
<script src="assets/js/whatsapp-form.js"></script>
<script src="assets/js/brosur-overlay.js"></script>




<?php include_once __DIR__ . '/includes/footer.php'; ?>