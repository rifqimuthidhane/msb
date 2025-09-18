<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';

// Proses Penambahan Data
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $project_id = $_POST['project_id'];
    $name = $_POST['name'];
    $icon = $_POST['icon'];

    $stmt = $pdo->prepare(
        "INSERT INTO facilities (project_id, name, icon) VALUES (?, ?, ?)"
    );
    $stmt->execute([$project_id, $name, $icon]);
    
    logActivity($pdo, $_SESSION['user_id'], 'facilities', $pdo->lastInsertId(), 'insert', "Tambah fasilitas {$name}");
    header("Location: list.php?project_id=" . $project_id);
    exit();
}

// Proses Edit Data
else if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = $_POST['id'];
    $project_id = $_POST['project_id'];
    $name = $_POST['name'];
    $icon = $_POST['icon'];

    $stmt = $pdo->prepare(
        "UPDATE facilities SET name = ?, icon = ? WHERE id = ?"
    );
    $stmt->execute([$name, $icon, $id]);
    
    logActivity($pdo, $_SESSION['user_id'], 'facilities', $id, 'update', "Update fasilitas {$name}");
    header("Location: list.php?project_id=" . $project_id);
    exit();
}

// Proses Hapus Data
else if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = $_GET['id'];
    $project_id = $_GET['project_id'];

    $deleteStmt = $pdo->prepare("DELETE FROM facilities WHERE id = ?");
    $deleteStmt->execute([$id]);

    logActivity($pdo, $_SESSION['user_id'], 'facilities', $id, 'delete', "Hapus fasilitas ID {$id}");
    header("Location: list.php?project_id=" . $project_id);
    exit();
}

else {
    header("Location: ../projects/list.php");
    exit();
}