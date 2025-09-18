<?php
http_response_code(404);
include_once __DIR__ . '/../includes/header.php';
?>

<section class="py-5 text-center error-section">
    <h1 style="font-size:3rem; color:#b8860b;">404</h1>
    <h3>Halaman Tidak Ditemukan</h3>
    <p>Maaf, halaman yang Anda cari tidak tersedia.</p>
    <a href="<?= $base_url ?>" class="btn btn-warning">Kembali ke Beranda</a>
</section>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
