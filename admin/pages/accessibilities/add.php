<?php
include_once __DIR__ . '../../../includes/init.php';
include_once __DIR__ . '../../../includes/auth.php';
include_once __DIR__ . '../../../includes/header.php';
include_once __DIR__ . '../../../includes/sidebar.php';
include_once __DIR__ . '../../../includes/topbar.php';

// Validasi project_id dari URL
$project_id = $_GET['project_id'] ?? null;
if (!$project_id) {
    die("Error: Project ID tidak ditemukan.");
}

// Ambil nama project untuk judul
$stmt = $pdo->prepare("SELECT name FROM projects WHERE id = ?");
$stmt->execute([$project_id]);
$project = $stmt->fetch();
$projectName = $project ? $project['name'] : 'Tidak Dikenal';
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Aksesibilitas untuk: <span class="text-primary"><?= htmlspecialchars($projectName); ?></span></h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="post" action="process.php">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="project_id" value="<?= $project_id; ?>">

                <div id="input-container">
                    <div class="row mb-3 input-row align-items-end">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lokasi</label>
                            <input type="text" name="names[]" class="form-control" placeholder="Contoh: Stasiun Citayam" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Durasi</label>
                            <input type="text" name="durations[]" class="form-control" placeholder="Contoh: 10 Menit" required>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger" onclick="removeInputRow(this)">X</button>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-outline-primary" onclick="addInputRow()">[+] Tambah Baris</button>
                <hr>
                <button type="submit" class="btn btn-success">Simpan Semua</button>
                <a href="list.php?project_id=<?= $project_id; ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>


<?php include_once __DIR__ . '../../../includes/footer.php'; ?>