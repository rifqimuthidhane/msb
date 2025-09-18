<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
include_once __DIR__ . '/../../includes/topbar.php';

// Ambil semua user, KECUALI password
$stmt = $pdo->query("SELECT id, username, role, created_at, updated_at FROM users ORDER BY username ASC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$current_user_id = $_SESSION['user_id'] ?? 0;
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Kelola Pengguna Admin</h1>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="add.php" class="btn btn-success"><i class="fas fa-plus"></i> Tambah Admin Baru</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Terdaftar Sejak</th>
                            <th>Terakhir Diubah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['username']); ?></td>
                                <td><?= ucfirst(htmlspecialchars($user['role'])); ?></td>
                                <td><?= date("d M Y H:i", strtotime($user['created_at'])); ?></td>
                                <td>
                                    <?php if ($user['updated_at']): ?>
                                        <?= date("d M Y H:i", strtotime($user['updated_at'])); ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="edit.php?id=<?= $user['id']; ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>

                                    <?php if ($user['id'] !== $current_user_id): ?>
                                        <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#confirmDeleteModal" data-url="process.php?action=delete&id=<?= $user['id']; ?>">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    <?php endif; ?>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <?php include_once __DIR__ . '/../../includes/footer.php'; ?>