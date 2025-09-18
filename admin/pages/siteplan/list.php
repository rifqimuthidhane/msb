<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
include_once __DIR__ . '/../../includes/topbar.php';

$project_id = $_GET['project_id'] ?? null;
if (!$project_id) { die("Error: Project ID tidak ditemukan."); }

$stmt = $pdo->prepare("SELECT name FROM projects WHERE id = ?");
$stmt->execute([$project_id]);
$projectName = $stmt->fetchColumn();

$siteplanStmt = $pdo->prepare("SELECT * FROM siteplan WHERE project_id = ?");
$siteplanStmt->execute([$project_id]);
$siteplans = $siteplanStmt->fetchAll();
?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Mengelola Siteplan untuk: <span class="text-primary"><?= htmlspecialchars($projectName); ?></span></h1>
    <div class="card shadow mb-4">
        <div class="card-header py-3"><a href="add.php?project_id=<?= $project_id; ?>" class="btn btn-success"><i class="fas fa-plus"></i> Tambah Siteplan</a></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead><tr><th>Gambar Siteplan</th><th>Caption</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php if ($siteplans): ?>
                            <?php foreach ($siteplans as $item): ?>
                                <tr>
                                    <td><img src="<?= $base_url . htmlspecialchars($item['image']); ?>" alt="..." style="max-width: 200px;"></td>
                                    <td><?= htmlspecialchars($item['caption']); ?></td>
                                    <td>
                                        <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#confirmDeleteModal" data-url="process.php?action=delete&id=<?= $item['id']; ?>&project_id=<?= $project_id; ?>">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center">Belum ada siteplan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php include_once __DIR__ . '/../../includes/footer.php'; ?>