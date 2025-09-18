<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
include_once __DIR__ . '/../../includes/topbar.php';

$project_id = $_GET['project_id'] ?? null;
if (!$project_id) { die("Error: Project ID tidak ditemukan."); }
?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Siteplan Baru</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="post" action="process.php" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="project_id" value="<?= $project_id; ?>">
                <div class="mb-3">
                    <label for="image" class="form-label">Pilih File Gambar Siteplan</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*" required>
                </div>
                <div class="mb-3">
                    <label for="caption" class="form-label">Caption (Opsional)</label>
                    <input type="text" id="caption" name="caption" class="form-control">
                </div>
                <hr>
                <button type="submit" class="btn btn-primary">Simpan Siteplan</button>
                <a href="list.php?project_id=<?= $project_id; ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
<?php include_once __DIR__ . '/../../includes/footer.php'; ?>