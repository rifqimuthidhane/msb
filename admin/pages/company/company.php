<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';


// Ambil data perusahaan (default id = 1)
$company = getCompany($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vision  = trim($_POST['vision'] ?? '');
    $mission = trim($_POST['mission'] ?? '');
    $history = trim($_POST['history'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $link_facebook = $_POST['link_facebook'] ?? '';
    $link_instagram = $_POST['link_instagram'] ?? '';
    $link_tiktok = $_POST['link_tiktok'] ?? '';

    if (updateCompany($pdo, 1, $vision, $mission, $history, $address, $phone, $email, $link_facebook, $link_instagram, $link_tiktok)) {
        if (!empty($_SESSION['user_id'])) {
            logActivity($pdo, $_SESSION['user_id'], 'companies', 1, 'update', 'Update profil perusahaan');
        }
        header("Location: company.php?success=1");
        exit;
    }
}
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
include_once __DIR__ . '/../../includes/topbar.php';
?>

<div class="container-fluid p-4 pb-0">
    <h1 class="h3 mb-4">Profil Perusahaan</h1>

    <?php if (isset($_GET['success'])): ?>
        <div id="success-alert" class="alert alert-success alert-dismissible fade show" role="alert">
            Profil perusahaan berhasil diperbarui!
            <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="POST" class="card shadow-sm border-0 p-4">
        <div class="mb-3">
            <label class="form-label">Nama Perusahaan</label>
            <input type="text" class="form-control"
                value="<?= htmlspecialchars($company['name'] ?? '') ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Visi</label>
            <textarea name="vision" class="form-control" rows="3"><?= htmlspecialchars($company['vision'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Misi</label>
            <textarea name="mission" class="form-control" rows="4"><?= htmlspecialchars($company['mission'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Sejarah</label>
            <textarea name="history" class="form-control" rows="4"><?= htmlspecialchars($company['history'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <input type="text" name="address" class="form-control"
                value="<?= htmlspecialchars($company['address'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Telepon ( Pakai +62 )</label>
            <input type="tel" name="phone" class="form-control" placeholder="+62 000000000"
                value="<?= htmlspecialchars($company['phone'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                value="<?= htmlspecialchars($company['email'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label for="link_facebook" class="form-label">Link Facebook</label>
            <input type="url" id="link_facebook" name="link_facebook" class="form-control"
                value="<?= htmlspecialchars($company['link_facebook'] ?? '') ?>"
                placeholder="https://www.facebook.com/nama_halaman">
        </div>

        <div class="mb-3">
            <label for="link_instagram" class="form-label">Link Instagram</label>
            <input type="url" id="link_instagram" name="link_instagram" class="form-control"
                value="<?= htmlspecialchars($company['link_instagram'] ?? '') ?>"
                placeholder="https://www.instagram.com/nama_akun">
        </div>

        <div class="mb-3">
            <label for="link_tiktok" class="form-label">Link TikTok</label>
            <input type="url" id="link_tiktok" name="link_tiktok" class="form-control"
                value="<?= htmlspecialchars($company['link_tiktok'] ?? '') ?>"
                placeholder="https://www.tiktok.com/@nama_akun">
        </div>

        <button type="submit" class="btn btn-dark">
            <i class="fas fa-save"></i> Simpan Perubahan
        </button>
    </form>


    <?php include_once __DIR__ . '/../../includes/footer.php'; ?>