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

// Ambil semua data aksesibilitas untuk project ini
$accStmt = $pdo->prepare("SELECT * FROM accessibilities WHERE project_id = ? ORDER BY created_at DESC");
$accStmt->execute([$project_id]);
$accessibilities = $accStmt->fetchAll();
?>

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Mengelola Aksesibilitas untuk: <span class="text-primary"><?= htmlspecialchars($projectName); ?></span></h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="add.php?project_id=<?= $project_id; ?>" class="btn btn-success">
                <i class="fas fa-plus"></i> Tambah Aksesibilitas Baru
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lokasi</th>
                            <th>Durasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($accessibilities): ?>
                            <?php $nomor = 1;
                            foreach ($accessibilities as $acc): ?>
                                <tr>
                                    <td><?= $nomor++; ?></td>
                                    <td><?= htmlspecialchars($acc['name']); ?></td>
                                    <td><?= htmlspecialchars($acc['duration']); ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $acc['id']; ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        <a href="#"
                                            class="btn btn-sm btn-danger btn-delete"
                                            data-toggle="modal"
                                            data-target="#confirmDeleteModal"
                                            data-url="process.php?action=delete&id=<?= $acc['id']; ?>&project_id=<?= $project_id; ?>">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data aksesibilitas.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <?php include_once __DIR__ . '../../../includes/footer.php'; ?>