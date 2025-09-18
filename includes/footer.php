<?php
// pastikan config.php sudah di-include di atas footer.php
require_once __DIR__ . '/config.php';

// Ambil data perusahaan dari tabel companies
$stmt = $pdo->query("SELECT * FROM companies WHERE id = 1 LIMIT 1");
$company = $stmt->fetch(PDO::FETCH_ASSOC);

// Mapping ke variabel
$companyName    = $company['name'];
$companyPhone   = $company['phone'];
$wa_number      = preg_replace('/[^0-9]/', '', $company['phone']); // hapus +, spasi, biar valid di wa.me
$companyEmail   = $company['email'];
$companyAddress = $company['address'];
$linkFacebook   = $company['link_facebook'];
$linkInstagram  = $company['link_instagram'];
$linkTiktok     = $company['link_tiktok'];
?>

<footer class="footer mt-5">
    <div class="container py-4 border-top">
        <div class="row text-center text-md-start">

            <!-- Logo -->
            <div class="col-12 col-md-6 col-lg-3 mb-4 mb-lg-0 text-center">
                <a href="<?= $base_url ?>index.php#home" class="text-decoration-none">
                    <img src="<?= $base_url ?>assets/images/logo/logo.png" alt="Logo MSB" class="img-fluid" style="max-height:80px;">
                    <div class="mt-2">
                        <span class="nama-brand-mini text-warning fw-bold" style="font-size: 0.75rem;">PT. MULQI SEJAHTERA BERSAMA</span>
                    </div>
                </a>
            </div>

            <!-- Contact Us -->
            <div class="col-12 col-md-6 col-lg-3 mb-4 mb-lg-0 text-center text-lg-start">
                <h6 class="fw-bold mb-3">Contact Us</h6>
                
                <!-- WhatsApp -->
                <div class="mb-2">
                    <a href="https://wa.me/<?= $wa_number ?>" target="_blank" class="text-dark text-decoration-none d-flex align-items-center justify-content-center justify-content-lg-start">
                        <i class="fab fa-whatsapp me-2"></i>
                        <span style="font-size: 0.9rem;"><?= $companyPhone ?></span>
                    </a>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <a href="mailto:<?= htmlspecialchars($companyEmail) ?>" target="_blank" class="text-dark text-decoration-none d-flex align-items-center justify-content-center justify-content-lg-start">
                        <i class="fas fa-envelope me-2"></i>
                        <span style="font-size: 0.85rem;"><?= htmlspecialchars($companyEmail) ?></span>
                    </a>
                </div>

                <!-- Social Media -->
                <div class="d-flex justify-content-center justify-content-lg-start gap-3">
                    <?php if (!empty($linkFacebook)): ?>
                        <a href="<?= htmlspecialchars($linkFacebook) ?>" target="_blank" class="text-dark" style="font-size: 1.5rem;">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($linkInstagram)): ?>
                        <a href="<?= htmlspecialchars($linkInstagram) ?>" target="_blank" class="text-dark" style="font-size: 1.5rem;">
                            <i class="fab fa-instagram"></i>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($linkTiktok)): ?>
                        <a href="<?= htmlspecialchars($linkTiktok) ?>" target="_blank" class="text-dark" style="font-size: 1.5rem;">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Address -->
            <div class="col-12 col-md-6 col-lg-3 mb-4 mb-lg-0 text-center text-lg-start">
                <h6 class="fw-bold mb-3">Address</h6>
                <a href="https://maps.google.com/?q=<?= urlencode($companyAddress) ?>" target="_blank" class="text-decoration-none text-dark">
                    <div class="d-flex align-items-start justify-content-center justify-content-lg-start">
                        <i class="fas fa-map-marker-alt me-2 mt-1" style="font-size: 1.2rem;"></i>
                        <small><?= nl2br(htmlspecialchars($companyAddress)) ?></small>
                    </div>
                </a>
            </div>

            <!-- Support By -->
            <div class="col-12 col-md-6 col-lg-3 mb-4 mb-lg-0 text-center">
                <h6 class="fw-bold mb-3">Support By</h6>
                <div class="d-flex justify-content-between align-items-start">
                    <div class="d-block">
                        <a href="https://www.btn.co.id/en/Syariah" target="_blank">
                            <img src="<?= $base_url ?>assets/images/support/Syariah.png" alt="BTN Syariah" class="img-fluid mb-1" style="max-height:60px; display:block;">
                        </a>
                        <a href="https://www.bankbsi.co.id/" target="_blank">
                            <img src="<?= $base_url ?>assets/images/support/BSI.png" alt="BSI" class="img-fluid mb-1" style="max-height:60px; display:block;">
                        </a>
                        <a href="https://www.btn.co.id/id" target="_blank">
                            <img src="<?= $base_url ?>assets/images/support/BTN.png" alt="BTN" class="img-fluid" style="max-height:60px; display:block;">
                        </a>
                    </div>
                    <a href="https://www.gordenbenisonmart.com/" target="_blank">
                        <img src="<?= $base_url ?>assets/images/support/Benison.png" alt="Benison" class="img-fluid" style="max-height:80px;">
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="footer-bottom text-center py-3 bg-dark text-white">
        <small>&copy; <?= date('Y') ?> PT Mulqi Sejahtera Bersama. All rights reserved.</small>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="<?= $base_url ?>assets/js/main.js"></script>
</body>

</html>