<?php
include_once __DIR__ . '/includes/header.php';

// Pastikan ada parameter id di URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $project_id = (int) $_GET['id'];
} else {
    die("<p class='text-danger'>Project ID tidak ditemukan.</p>");
}

// Ambil data project
try {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$project_id]);
    $project = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$project) {
        die("<p class='text-danger'>Project tidak ditemukan.</p>");
    }
} catch (PDOException $e) {
    die("<p class='text-danger'>Error DB: " . $e->getMessage() . "</p>");
}

// Ambil gallery khusus project ini
$stmt = $pdo->prepare("
    SELECT image_url, caption 
    FROM galleries 
    WHERE project_id = ? AND category = 'project'
");
$stmt->execute([$project_id]);
$galleries = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil siteplan khusus project ini
$stmt = $pdo->prepare("
    SELECT image, caption 
    FROM siteplan 
    WHERE project_id = ?
");
$stmt->execute([$project_id]);
$siteplan = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<link rel="stylesheet" href="assets/css/project-detail.css">

<!-- Project Header (emas) -->
<section class="project-header text-white py-4">
    <div class="container d-flex flex-column flex-md-row align-items-md-center justify-content-between">
        <div>
            <h2 class="fw-bold mb-1"><?= htmlspecialchars($project['name']) ?></h2>
            <p class="mb-0">
                <i class="fas fa-map-marker-alt"></i>
                <?= htmlspecialchars($project['location']) ?>
            </p>
        </div>
    </div>
</section>

<!-- Project Detail -->
<section id="project-detail" class="py-5">
    <div class="container">

        <div class="row g-4">
            <!-- Kiri -->
            <div class="col-lg-7">
                <!-- Gallery Project -->
                <div class="swiper gallerySwiper mb-4">
                    <div class="swiper-wrapper">
                        <?php if ($galleries): ?>
                            <?php foreach ($galleries as $g): ?>
                                <div class="swiper-slide">
                                    <img src="<?= $base_url . htmlspecialchars($g['image_url']) ?>"
                                        class="img-fluid rounded-3"
                                        alt="<?= htmlspecialchars($g['caption']) ?>">
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- fallback kalau belum ada gallery -->
                            <div class="swiper-slide">
                                <img src="<?= $base_url . htmlspecialchars($project['cover_image']) ?>"
                                    class="img-fluid rounded-3"
                                    alt="<?= htmlspecialchars($project['name']) ?>">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>

                <!-- Box harga sticky -->
                <div class="price-box sticky-box p-3 rounded-3">
                    <div class="row align-items-baseline g-0">
                        <div class="col-6">
                            <h5 class="fw-bold text-white mb-0">Start From</h5>
                        </div>
                        <div class="col-6 text-end">
                            <p class="text-white mb-0"><?= htmlspecialchars($project['dp_info']) ?></p>
                        </div>
                    </div>
                    <div class="row align-items-baseline g-0 mt-2">
                        <div class="col-6">
                            <h3 class="fw-bold text-white display-6 mb-0">
                                IDR <?= number_format($project['price_start'], 0, ',', '.') ?>
                            </h3>
                        </div>
                        <div class="col-6 text-end">
                            <p class="text-white mb-0"><?= htmlspecialchars($project['installment_info']) ?></p>
                        </div>
                    </div>
                    <?php
                    try {
                        $stmtPhone = $pdo->prepare("SELECT phone FROM companies LIMIT 1");
                        $stmtPhone->execute();
                        $companyPhone = $stmtPhone->fetch(PDO::FETCH_ASSOC);
                        $contactPhone = preg_replace('/[^0-9]/', '', $companyPhone['phone']);
                    } catch (PDOException $e) {
                        $contactPhone = "6289684315134"; // fallback kalau error
                    }
                    ?>
                    <a href="https://www.tiktok.com/link/v2?aid=1988&lang=id-ID&scene=bio_url&target=https%3A%2F%2Fwa.me%2F6289684315134%3Ftext%3Dinfoselengkapnya%253F"
                        target="_blank"
                        class="btn btn-gradient w-100 mt-3 animated-btn">
                        <i class="fab fa-whatsapp me-2 btn-icon"></i>
                        <span class="btn-text">Contact Us</span>
                        <i class="fas fa-arrow-right ms-2 btn-arrow"></i>
                    </a>
                </div>
            </div>

            <!-- Kanan -->
            <div class="col-lg-5">
                <h4 class="fw-bold">Tentang <?= htmlspecialchars($project['name']) ?></h4>
                <p>
                    <?= !empty($project['description'])
                        ? nl2br(htmlspecialchars($project['description']))
                        : "Deskripsi project belum tersedia." ?>
                </p>

                <h5 class="fw-bold mt-4">Fasilitas</h5>
                <div class="row g-2">
                    <?php
                    $stmt = $pdo->prepare("SELECT * FROM facilities WHERE project_id = ?");
                    $stmt->execute([$project_id]);
                    $fasilitas = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if ($fasilitas) {
                        foreach ($fasilitas as $f) { 
                            // Support both Bootstrap Icons and FontAwesome
                            $iconClass = htmlspecialchars($f['icon']);
                            // If icon doesn't start with 'fa', assume it's FontAwesome and add 'fas fa-' prefix
                            if (!str_starts_with($iconClass, 'fa')) {
                                $iconClass = 'fas fa-' . $iconClass;
                            }
                            ?>
                            <div class="col-6">
                                <i class="<?= $iconClass ?>"></i>
                                <?= htmlspecialchars($f['name']) ?>
                            </div>
                    <?php }
                    } else {
                        echo '<p class="text-muted">Fasilitas belum tersedia.</p>';
                    }
                    ?>
                </div>

                <h5 class="fw-bold mt-4">Akses Strategis</h5>
                <div class="row g-3 akses-strategis">
                    <?php
                    $stmt = $pdo->prepare("SELECT * FROM accessibilities WHERE project_id = ?");
                    $stmt->execute([$project_id]);
                    $akses = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if ($akses) {
                        foreach ($akses as $a) {
                    ?>
                            <div class="col-6">
                                <div class="akses-item">
                                    <div class="akses-name"><?= htmlspecialchars($a['name']) ?></div>
                                    <div class="akses-time"><?= htmlspecialchars($a['duration']) ?></div>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                        echo '<p class="text-muted">Data akses strategis belum tersedia.</p>';
                    }
                    ?>
                </div>

                <!-- Siteplan Section -->
                <h5 class="fw-bold mt-4">Siteplan</h5>
                <?php if ($siteplan && !empty($siteplan['image'])): ?>
                    <div class="siteplan-container text-center mb-4">
                        <img src="<?= htmlspecialchars($siteplan['image']) ?>" 
                             alt="<?= htmlspecialchars($siteplan['caption']) ?>" 
                             class="img-fluid rounded shadow-sm siteplan-image"
                             style="max-height: 400px; cursor: pointer;">
                        <p class="text-muted mt-2 small"><?= htmlspecialchars($siteplan['caption']) ?></p>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Siteplan belum tersedia.</p>
                <?php endif; ?>

                <h5 class="fw-bold mt-4">Lokasi</h5>
                <?php if (!empty($project['map_embed'])): ?>
                    <iframe
                        src="<?= htmlspecialchars($project['map_embed']) ?>"
                        width="100%" height="250"
                        style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>
                <?php else: ?>
                    <p class="text-muted">Peta lokasi belum tersedia.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Type Unit Section -->
        <div class="type-unit-section mt-5">
            <h4 class="fw-bold mb-4">Type Unit</h4>

            <?php
            $stmt = $pdo->prepare("SELECT * FROM units WHERE project_id = ?");
            $stmt->execute([$project_id]);
            $units = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($units) {
                foreach ($units as $unit) {
                    $images = explode(',', $unit['image']);
            ?>
                    <div class="card shadow-sm border-0 type-unit mb-4">
                        <div class="row g-0 align-items-center">

                            <!-- Gambar -->
                            <div class="col-md-6">
                                <div class="swiper typeSwiper">
                                    <div class="swiper-wrapper">
                                        <?php foreach ($images as $img) { ?>
                                            <div class="swiper-slide">
                                                <img src="<?= $base_url . htmlspecialchars(trim($img)) ?>"
                                                    class="img-fluid rounded-start"
                                                    alt="<?= htmlspecialchars($unit['type_name']) ?>">
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Detail -->
                            <div class="col-md-6 p-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="fw-bold mb-0"><?= htmlspecialchars($unit['type_name']) ?></h5>
                                    <span class="text-muted small"><?= htmlspecialchars($project['name']) ?></span>
                                </div>

                                <hr>

                                <div class="row g-3">
                                    <div class="col-6"><i class="fas fa-ruler-combined"></i> LT <?= $unit['land_area'] ?> m²</div>
                                    <div class="col-6"><i class="fas fa-home"></i> LB <?= $unit['building_area'] ?> m²</div>
                                    <div class="col-6"><i class="fas fa-building"></i> <?= $unit['floor'] ?> Lantai</div>
                                    <div class="col-6"><i class="fas fa-bed"></i> <?= $unit['bedroom'] ?> Kamar Tidur</div>
                                    <div class="col-6"><i class="fas fa-bath"></i> <?= $unit['bathroom'] ?> Kamar Mandi</div>
                                    <div class="col-6"><i class="fas fa-car"></i> <?= $unit['carport'] ?> Carport</div>
                                </div>

                                <?php if (!empty($unit['brochure'])) { ?>
                                    <!-- Tombol lihat denah -->
                                    <button type="button"
                                        class="btn btn-warning text-white w-100 mt-4 denah-show-btn animated-denah-btn"
                                        data-unit-id="<?= $unit['id'] ?>"
                                        data-unit-name="<?= htmlspecialchars($unit['type_name']) ?>"
                                        data-denah-src="<?= $base_url . htmlspecialchars($unit['brochure']) ?>">
                                        <i class="fas fa-search-plus me-2 denah-icon"></i>
                                        <span class="denah-text">Denah Type</span>
                                        <i class="fas fa-arrow-right ms-2 denah-arrow"></i>
                                    </button>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "<p class='text-muted'>Belum ada unit untuk project ini.</p>";
            }
            ?>
        </div>
        <!-- Close Type Unit Section -->
    </div>
</section>

<!-- Siteplan Modal -->
<div class="modal fade" id="siteplanModal" tabindex="-1" aria-labelledby="siteplanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-header border-0 text-white">
                <h5 class="modal-title" id="siteplanModalLabel">Siteplan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="siteplanModalImage" src="" alt="" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<!-- Denah Modal (same structure as siteplan) -->
<div id="denahOverlay" class="modal fade" tabindex="-1" aria-labelledby="denahTitle" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content bg-transparent border-0">
      <div class="modal-header border-0 text-white">
        <h5 class="modal-title" id="denahTitle">Denah Type</h5>
        <button type="button" class="btn-close btn-close-white" id="closeDenahBtn" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center p-0">
        <div class="denah-loading" id="denahLoading" style="display: none;">
          <div class="denah-loading-spinner"></div>
          <span>Memuat denah...</span>
        </div>
        <img id="denahImage" src="" alt="" class="img-fluid rounded" style="display: none;">
        
        <!-- Zoom controls (floating) -->
        <div class="zoom-controls" style="display: none;">
          <button class="zoom-btn" id="zoomInBtn">
            <i class="fas fa-search-plus"></i>
          </button>
          <button class="zoom-btn" id="zoomOutBtn">
            <i class="fas fa-search-minus"></i>
          </button>
          <button class="zoom-btn" id="zoomResetBtn">
            <i class="fas fa-undo"></i>
          </button>
          <button class="zoom-btn" id="fullscreenBtn">
            <i class="fas fa-expand"></i>
          </button>
        </div>
        
        <!-- Zoom indicator -->
        <div class="zoom-indicator" style="display: none;"></div>
      </div>
    </div>
  </div>
</div>


<script src="assets/js/zoom.js"></script>
<script src="assets/js/siteplan.js"></script>
<script src="assets/js/denah-overlay.js"></script>
<?php include_once __DIR__ . '/includes/footer.php'; ?>