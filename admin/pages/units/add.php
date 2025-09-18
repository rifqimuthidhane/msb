<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
include_once __DIR__ . '/../../includes/topbar.php';

$project_id = $_GET['project_id'] ?? null;
if (!$project_id) die("Error: Project ID tidak ditemukan.");

$stmt = $pdo->prepare("SELECT name FROM projects WHERE id = ?");
$stmt->execute([$project_id]);
$projectName = $stmt->fetchColumn();
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Unit Baru untuk: <span class="text-primary"><?= htmlspecialchars($projectName); ?></span></h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="post" action="process.php" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="project_id" value="<?= $project_id; ?>">

                <div class="mb-3">
                    <label for="type_name" class="form-label">Nama Tipe Unit</label>
                    <input type="text" id="type_name" name="type_name" class="form-control" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="land_area" class="form-label">Luas Tanah (m²)</label>
                        <input type="number" step="0.01" id="land_area" name="land_area" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="building_area" class="form-label">Luas Bangunan (m²)</label>
                        <input type="number" step="0.01" id="building_area" name="building_area" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="bedroom" class="form-label">Kamar Tidur</label>
                        <input type="number" id="bedroom" name="bedroom" class="form-control" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="bathroom" class="form-label">Kamar Mandi</label>
                        <input type="number" id="bathroom" name="bathroom" class="form-control" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="floor" class="form-label">Jumlah Lantai</label>
                        <input type="number" id="floor" name="floor" class="form-control" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="carport" class="form-label">Carport</label>
                        <input type="number" id="carport" name="carport" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="image" class="form-label">Gambar Utama Unit</label>
                        <input type="file" id="image" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="brochure" class="form-label">Gambar Denah</label>
                        <input type="file" id="brochure" name="brochure" class="form-control" accept="image/*,application/pdf">
                    </div>
                </div>

                <hr>
                <button type="submit" class="btn btn-primary">Simpan Unit</button>
                <a href="list.php?project_id=<?= $project_id; ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>


<?php include_once __DIR__ . '/../../includes/footer.php'; ?>