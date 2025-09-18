<?php
http_response_code(403);
include_once __DIR__ . '/../includes/header.php';
?>

<section class="py-5 text-center error-section">
    <h1 style="font-size:5rem; color:#b8860b;">403</h1>
    <h3>Access Forbidden</h3>
    <p>Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.</p>
    <a href="<?= $base_url ?>" class="btn btn-warning">Kembali ke Beranda</a>
</section>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
