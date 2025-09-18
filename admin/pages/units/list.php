<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
include_once __DIR__ . '/../../includes/topbar.php';

// Validasi project_id dari URL
$project_id = $_GET['project_id'] ?? null;
if (!$project_id) {
    die("Error: Project ID tidak ditemukan.");
}

// Ambil nama project untuk judul
$stmt = $pdo->prepare("SELECT name FROM projects WHERE id = ?");
$stmt->execute([$project_id]);
$projectName = $stmt->fetchColumn();

// Ambil semua data unit untuk project ini
$unitStmt = $pdo->prepare("SELECT * FROM units WHERE project_id = ? ORDER BY type_name ASC");
$unitStmt->execute([$project_id]);
$units = $unitStmt->fetchAll();
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Mengelola Unit untuk: <span class="text-primary"><?= htmlspecialchars($projectName); ?></span></h1>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="add.php?project_id=<?= $project_id; ?>" class="btn btn-success">
                <i class="fas fa-plus"></i> Tambah Tipe Unit Baru
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Tipe Unit</th>
                            <th>LT / LB (m²)</th>
                            <th>Spek</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($units): ?>
                            <?php foreach ($units as $unit): ?>
                                <tr>
                                    <td><?= htmlspecialchars($unit['type_name']); ?></td>
                                    <td><?= (int)$unit['land_area']; ?> / <?= (int)$unit['building_area']; ?></td>
                                    <td><?= $unit['bedroom']; ?> KT, <?= $unit['bathroom']; ?> KM, <?= $unit['carport']; ?> Carport</td>
                                    <td>
                                        <a href="edit.php?id=<?= $unit['id']; ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#confirmDeleteModal" data-url="process.php?action=delete&id=<?= $unit['id']; ?>&project_id=<?= $project_id; ?>">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data unit.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php include_once __DIR__ . '/../../includes/footer.php'; ?>