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

$facStmt = $pdo->prepare("SELECT * FROM facilities WHERE project_id = ? ORDER BY name ASC");
$facStmt->execute([$project_id]);
$facilities = $facStmt->fetchAll();
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Mengelola Fasilitas untuk: <span class="text-primary"><?= htmlspecialchars($projectName); ?></span></h1>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="add.php?project_id=<?= $project_id; ?>" class="btn btn-success">
                <i class="fas fa-plus"></i> Tambah Fasilitas Baru
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Nama Fasilitas</th>
                            <th>Nama File Ikon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($facilities): ?>
                            <?php foreach ($facilities as $fac): ?>
                                <tr>
                                    <td><?= htmlspecialchars($fac['name']); ?></td>
                                    <td><?= htmlspecialchars($fac['icon']); ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $fac['id']; ?>&project_id=<?= $project_id; ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#confirmDeleteModal" data-url="process.php?action=delete&id=<?= $fac['id']; ?>&project_id=<?= $project_id; ?>">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center">Belum ada data fasilitas.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php include_once __DIR__ . '/../../includes/footer.php'; ?>