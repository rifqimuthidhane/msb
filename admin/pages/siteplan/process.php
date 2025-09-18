<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';

// Proses Tambah
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $project_id = $_POST['project_id'];
    $caption = $_POST['caption'];
    
    $imagePath = uploadSiteplanImage($_FILES['image'], $project_id, $pdo);

    if ($imagePath) {
        $stmt = $pdo->prepare("INSERT INTO siteplan (project_id, image, caption) VALUES (?, ?, ?)");
        $stmt->execute([$project_id, $imagePath, $caption]);
        logActivity($pdo, $_SESSION['user_id'], 'siteplan', $pdo->lastInsertId(), 'insert', "Tambah siteplan ke project ID {$project_id}");
        $_SESSION['success_message'] = "Siteplan berhasil ditambahkan.";
    } else {
        $_SESSION['error_message'] = "Gagal mengupload gambar siteplan.";
    }
    header("Location: list.php?project_id=" . $project_id);
    exit();
}

// Proses Hapus
else if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = $_GET['id'];
    $project_id = $_GET['project_id'];

    $stmt = $pdo->prepare("SELECT image FROM siteplan WHERE id = ?");
    $stmt->execute([$id]);
    $image_url = $stmt->fetchColumn();

    if ($image_url && file_exists(__DIR__ . '/../../../' . $image_url)) {
        unlink(__DIR__ . '/../../../' . $image_url);
    }
    
    $deleteStmt = $pdo->prepare("DELETE FROM siteplan WHERE id = ?");
    $deleteStmt->execute([$id]);

    logActivity($pdo, $_SESSION['user_id'], 'siteplan', $id, 'delete', "Hapus siteplan ID {$id}");
    $_SESSION['success_message'] = "Siteplan berhasil dihapus.";
    header("Location: list.php?project_id=" . $project_id);
    exit();
}
?>