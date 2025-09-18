<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
include_once __DIR__ . '/../../includes/topbar.php';

$project_id = $_GET['project_id'] ?? null;
$category = $_GET['category'] ?? null;

if (!$category) {
    die("Error: Kategori tidak ditemukan.");
}

$pageTitle = "Tambah " . ucfirst($category) . " Baru";
if ($project_id) {
    $stmt = $pdo->prepare("SELECT name FROM projects WHERE id = ?");
    $stmt->execute([$project_id]);
    $projectName = $stmt->fetchColumn();
    $pageTitle .= " untuk: <span class='text-primary'>" . htmlspecialchars($projectName) . "</span>";
}

$back_link = "list.php?category=" . $category;
if ($project_id) {
    $back_link .= "&project_id=" . $project_id;
}
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $pageTitle ?></h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="post" action="process.php" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="category" value="<?= $category; ?>">
                <?php if ($project_id): ?>
                    <input type="hidden" name="project_id" value="<?= $project_id; ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label for="image" class="form-label">Pilih File Gambar</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*" required>
                </div>

                <div class="mb-3">
                    <label for="caption" class="form-label">Caption</label>
                    <input type="text" id="caption" name="caption" class="form-control" required>
                </div>

                <hr>
                <button type="submit" class="btn btn-primary">Simpan Gambar</button>
                <a href="<?= $back_link; ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>