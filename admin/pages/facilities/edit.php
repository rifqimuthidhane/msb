<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
include_once __DIR__ . '/../../includes/topbar.php';

$id = $_GET['id'] ?? null;
$project_id = $_GET['project_id'] ?? null;

if (!$id || !$project_id) {
    die("Error: ID Fasilitas atau Project tidak ditemukan.");
}

// Ambil data fasilitas yang akan diedit
$stmt = $pdo->prepare("SELECT * FROM facilities WHERE id = ?");
$stmt->execute([$id]);
$facility = $stmt->fetch();

if (!$facility) {
    die("Fasilitas tidak ditemukan.");
}
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Fasilitas</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="process.php" method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?= htmlspecialchars($facility['id']); ?>">
                <input type="hidden" name="project_id" value="<?= htmlspecialchars($project_id); ?>">

                <div class="form-group">
                    <label for="name">Nama Fasilitas</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($facility['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="icon">Nama File Ikon</label>
                    <input type="text" class="form-control" id="icon" name="icon" value="<?= htmlspecialchars($facility['icon']); ?>" required>
                    <small class="form-text text-muted">Contoh: `fa-solid fa-wifi`. Cari nama ikon di <a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a>.</small>
                </div>
                
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="list.php?project_id=<?= htmlspecialchars($project_id); ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>