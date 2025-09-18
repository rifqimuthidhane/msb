<?php
http_response_code(500);
include_once __DIR__ . '/../includes/header.php';
?>

<section class="py-5 text-center error-section">
    <h1 style="font-size:3rem; color:#b8860b;">500</h1>
    <h3>Internal Server Error</h3>
    <p>Terjadi kesalahan pada server. Silakan coba lagi nanti.</p>
    <a href="<?= $base_url ?>" class="btn btn-warning">Kembali ke Beranda</a>
</section>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
