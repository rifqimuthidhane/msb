<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
include_once __DIR__ . '/../../includes/topbar.php';

// 1. Ambil ID unit dari URL
$id = $_GET['id'] ?? null;
if (!$id) {
    die("Error: ID Unit tidak ditemukan.");
}

// 2. Ambil data unit yang ada dari database, join ke project untuk dapat nama project
$stmt = $pdo->prepare("SELECT u.*, p.name as project_name FROM units u JOIN projects p ON u.project_id = p.id WHERE u.id = ?");
$stmt->execute([$id]);
$unit = $stmt->fetch();

if (!$unit) {
    die("Error: Data unit tidak ditemukan.");
}
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Unit Tipe: <span class="text-primary"><?= htmlspecialchars($unit['type_name']); ?></span></h1>
    <p>Untuk Proyek: <?= htmlspecialchars($unit['project_name']); ?></p>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="post" action="process.php" enctype="multipart/form-data">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?= $unit['id']; ?>">
                <input type="hidden" name="project_id" value="<?= $unit['project_id']; ?>">
                <input type="hidden" name="old_image" value="<?= htmlspecialchars($unit['image']); ?>">
                <input type="hidden" name="old_brochure" value="<?= htmlspecialchars($unit['brochure']); ?>">

                <div class="mb-3">
                    <label for="type_name" class="form-label">Nama Tipe Unit</label>
                    <input type="text" id="type_name" name="type_name" class="form-control" value="<?= htmlspecialchars($unit['type_name']); ?>" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="land_area" class="form-label">Luas Tanah (m²)</label>
                        <input type="number" step="0.01" id="land_area" name="land_area" class="form-control" value="<?= $unit['land_area']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="building_area" class="form-label">Luas Bangunan (m²)</label>
                        <input type="number" step="0.01" id="building_area" name="building_area" class="form-control" value="<?= $unit['building_area']; ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="bedroom" class="form-label">Kamar Tidur</label>
                        <input type="number" id="bedroom" name="bedroom" class="form-control" value="<?= $unit['bedroom']; ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="bathroom" class="form-label">Kamar Mandi</label>
                        <input type="number" id="bathroom" name="bathroom" class="form-control" value="<?= $unit['bathroom']; ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="floor" class="form-label">Jumlah Lantai</label>
                        <input type="number" id="floor" name="floor" class="form-control" value="<?= $unit['floor']; ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="carport" class="form-label">Carport</label>
                        <input type="number" id="carport" name="carport" class="form-control" value="<?= $unit['carport']; ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="image" class="form-label">Ganti Gambar Utama Unit</label>
                        <input type="file" id="image" name="image" class="form-control" accept="image/*">
                        <?php if ($unit['image']): ?>
                            <small class="form-text text-muted">Gambar saat ini: <a href="<?= $base_url . $unit['image']; ?>" target="_blank">Lihat Gambar</a></small>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="brochure" class="form-label">Ganti Gambar Denah Unit</label>
                        <input type="file" id="brochure" name="brochure" class="form-control" accept="image/*">
                        <?php if ($unit['brochure']): ?>
                             <small class="form-text text-muted">Denah saat ini: <a href="<?= $base_url . $unit['brochure']; ?>" target="_blank">Lihat Denah</a></small>
                        <?php endif; ?>
                    </div>
                </div>

                <hr>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="list.php?project_id=<?= $unit['project_id']; ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>


<?php include_once __DIR__ . '/../../includes/footer.php'; ?>