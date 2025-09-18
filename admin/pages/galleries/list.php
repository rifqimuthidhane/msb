<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
include_once __DIR__ . '/../../includes/topbar.php';

// Ambil parameter dari URL untuk filter
$project_id = $_GET['project_id'] ?? null;
$category = $_GET['category'] ?? null;



if (!$category) {
    die("Error: Kategori tidak ditemukan.");
}

$pageTitle = ucfirst($category);
$query_params = [$category];

// Siapkan query dasar
$sql = "SELECT * FROM galleries WHERE category = ?";

if ($project_id) {
    // Jika ada project_id, filter berdasarkan itu
    $stmt = $pdo->prepare("SELECT name FROM projects WHERE id = ?");
    $stmt->execute([$project_id]);
    $projectName = $stmt->fetchColumn();
    $pageTitle .= " untuk: <span class='text-primary'>" . htmlspecialchars($projectName) . "</span>";
    
    $sql .= " AND project_id = ?";
    $query_params[] = $project_id;
} else {
    // Jika tidak, tampilkan yang umum (tidak terikat proyek)
    $sql .= " AND project_id IS NULL";
}

$sql .= " ORDER BY created_at DESC";
$galleryStmt = $pdo->prepare($sql);
$galleryStmt->execute($query_params);
$images = $galleryStmt->fetchAll();

// Buat link untuk tombol "Tambah Baru"
$add_link = "add.php?category=" . $category;
if ($project_id) {
    $add_link .= "&project_id=" . $project_id;
}
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Mengelola <?= $pageTitle ?></h1>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="<?= $add_link; ?>" class="btn btn-success">
                <i class="fas fa-plus"></i> Tambah Baru
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Caption</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($images): ?>
                            <?php foreach ($images as $img): ?>
                                <tr>
                                    <td>
                                        <img src="<?= $base_url . htmlspecialchars($img['image_url']); ?>" alt="<?= htmlspecialchars($img['caption']); ?>" style="width: 150px; height: auto;">
                                    </td>
                                    <td><?= htmlspecialchars($img['caption']); ?></td>
                                    <td>
                                        <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#confirmDeleteModal" data-url="process.php?action=delete&id=<?= $img['id']; ?>&category=<?= $category; ?><?= $project_id ? '&project_id='.$project_id : '' ?>">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center">Belum ada gambar untuk kategori ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


<?php include_once __DIR__ . '/../../includes/footer.php'; ?>