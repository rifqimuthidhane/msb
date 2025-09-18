<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';

// Proses Penambahan Gambar
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $category = $_POST['category'];
    $caption = $_POST['caption'];
    $project_id = !empty($_POST['project_id']) ? $_POST['project_id'] : null;
    
    $imagePath = null;
    if ($project_id) {
        // Jika terikat proyek (banner), gunakan uploadGalleryImage
        $imagePath = uploadGalleryImage($_FILES['image'], $project_id, $pdo);
    } else {
        // Jika umum (testimoni/brosur), gunakan uploadGeneralImage
        $imagePath = uploadGeneralImage($_FILES['image'], $category);
    }

    if ($imagePath) {
        $stmt = $pdo->prepare(
            "INSERT INTO galleries (project_id, category, image_url, caption) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$project_id, $category, $imagePath, $caption]);
        logActivity($pdo, $_SESSION['user_id'], 'galleries', $pdo->lastInsertId(), 'insert', "Tambah gambar {$category}", "Caption: {$caption}");
        $_SESSION['success_message'] = "Gambar berhasil ditambahkan.";
    } else {
        $_SESSION['error_message'] = "Gagal mengupload gambar.";
    }
    
    $redirect_url = "list.php?category=" . $category . ($project_id ? "&project_id=" . $project_id : "");
    header("Location: " . $redirect_url);
    exit();
}

// Proses Hapus Gambar
else if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = $_GET['id'];
    $category = $_GET['category'];
    $project_id = $_GET['project_id'] ?? null;
    $caption = $_GET['caption'] ?? '';

    $stmt = $pdo->prepare("SELECT image_url FROM galleries WHERE id = ?");
    $stmt->execute([$id]);
    $image_url = $stmt->fetchColumn();

    // Hapus file fisik dari server
    if ($image_url && file_exists(__DIR__ . '/../../../' . $image_url)) {
        unlink(__DIR__ . '/../../../' . $image_url);
    }
    
    // Hapus record dari database
    $deleteStmt = $pdo->prepare("DELETE FROM galleries WHERE id = ?");
    $deleteStmt->execute([$id]);

    logActivity($pdo, $_SESSION['user_id'], 'galleries', $id, 'delete', "Hapus gambar ID {$id}", "Caption: {$caption}");
    $_SESSION['success_message'] = "Gambar berhasil dihapus.";
    
    $redirect_url = "list.php?category=" . $category . ($project_id ? "&project_id=" . $project_id : "");
    header("Location: " . $redirect_url);
    exit();
}

else {
    header("Location: ../../index.php");
    exit();
}