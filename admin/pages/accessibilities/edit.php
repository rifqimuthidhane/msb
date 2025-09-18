<?php
include_once __DIR__ . '../../../includes/init.php';
include_once __DIR__ . '../../../includes/auth.php';
include_once __DIR__ . '../../../includes/header.php';
include_once __DIR__ . '../../../includes/sidebar.php';
include_once __DIR__ . '../../../includes/topbar.php';

// 1. Ambil ID dari URL dan validasi
$id = $_GET['id'] ?? null;
if (!$id) {
    die("Error: ID Aksesibilitas tidak ditemukan.");
}

// 2. Ambil data yang ada dari database berdasarkan ID
$stmt = $pdo->prepare("
    SELECT a.*, p.name as project_name 
    FROM accessibilities a 
    JOIN projects p ON a.project_id = p.id 
    WHERE a.id = ?
");
$stmt->execute([$id]);
$accessibility = $stmt->fetch();

// Jika data tidak ditemukan, hentikan
if (!$accessibility) {
    die("Error: Data tidak ditemukan.");
}
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Aksesibilitas untuk: <span class="text-primary"><?= htmlspecialchars($accessibility['project_name']); ?></span></h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="post" action="process.php">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?= $accessibility['id']; ?>">
                <input type="hidden" name="project_id" value="<?= $accessibility['project_id']; ?>">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nama Lokasi</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($accessibility['name']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="duration" class="form-label">Durasi</label>
                        <input type="text" id="duration" name="duration" class="form-control" value="<?= htmlspecialchars($accessibility['duration']); ?>" required>
                    </div>
                </div>

                <hr>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="list.php?project_id=<?= $accessibility['project_id']; ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>


<?php include_once __DIR__ . '../../../includes/footer.php'; ?>