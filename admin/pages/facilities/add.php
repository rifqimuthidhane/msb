<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
include_once __DIR__ . '/../../includes/topbar.php';

$project_id = $_GET['project_id'] ?? null;
if (!$project_id) {
    die("Error: Project ID tidak ditemukan.");
}

$stmt = $pdo->prepare("SELECT name FROM projects WHERE id = ?");
$stmt->execute([$project_id]);
$projectName = $stmt->fetchColumn();
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Fasilitas Baru untuk: <span class="text-primary"><?= htmlspecialchars($projectName); ?></span></h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="post" action="process.php">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="project_id" value="<?= $project_id; ?>">

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Fasilitas</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Contoh: Masjid" required>
                </div>
                <div class="mb-3">
                    <label for="icon" class="form-label">Kelas Ikon Font Awesome</label>
                    <input type="text" id="icon" name="icon" class="form-control" placeholder="Contoh: fas fa-mosque" required>
                    <small class="form-text text-muted">
                        Cari ikon di <a href="https://fontawesome.com/icons" target="_blank">fontawesome.com</a> dan salin kelasnya.
                    </small>
                </div>

                <hr>
                <button type="submit" class="btn btn-primary">Simpan Fasilitas</button>
                <a href="list.php?project_id=<?= $project_id; ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

    <?php include_once __DIR__ . '/../../includes/footer.php'; ?>