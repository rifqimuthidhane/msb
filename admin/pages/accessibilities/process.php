<?php
include_once __DIR__ . '../../../includes/init.php';
include_once __DIR__ . '../../../includes/auth.php';

// Proses Penambahan Data
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $project_id = $_POST['project_id'];
    $names = $_POST['names'];
    $durations = $_POST['durations'];

    // Ambil nama project untuk log
    $stmt = $pdo->prepare("SELECT name FROM projects WHERE id = ?");
    $stmt->execute([$project_id]);
    $projectName = $stmt->fetchColumn();

    foreach ($names as $key => $name) {
        if (!empty($name)) {
            $duration = $durations[$key];
            
            $insertStmt = $pdo->prepare("INSERT INTO accessibilities (project_id, name, duration) VALUES (?, ?, ?)");
            $insertStmt->execute([$project_id, $name, $duration]);
            
            $recordId = $pdo->lastInsertId();
            $desc = "Tambah aksesibilitas '{$name}' ke project '{$projectName}'";
            logActivity($pdo, $_SESSION['user_id'], 'accessibilities', $recordId, 'insert', $desc);
        }
    }
    
    header("Location: list.php?project_id=" . $project_id);
    exit();
}
else if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    // 1. Ambil semua data dari form
    $id = $_POST['id'];
    $project_id = $_POST['project_id'];
    $name = trim($_POST['name']);
    $duration = trim($_POST['duration']);
    
    // 2. Lakukan query UPDATE ke database
    $stmt = $pdo->prepare("UPDATE accessibilities SET name = ?, duration = ? WHERE id = ?");
    $stmt->execute([$name, $duration, $id]);

    // 3. Catat aktivitas (log)
    $desc = "Ubah aksesibilitas '{$name}' pada project ID {$project_id}";
    logActivity($pdo, $_SESSION['user_id'], 'accessibilities', $id, 'update', $desc);
    
    // 4. Arahkan kembali ke halaman daftar
    header("Location: list.php?project_id=" . $project_id);
    exit();
}

// Proses Hapus Data (sudah ada)
else if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    // ... (kode 'delete' Anda yang sudah ada, jangan diubah)
}

// Redirect jika tidak ada aksi
else {
    header("Location: ../projects/list.php");
    exit();
}


// Proses Hapus Data
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = $_GET['id'];
    $project_id = $_GET['project_id']; // Dibutuhkan untuk redirect

    // Ambil data sebelum dihapus untuk log
    $stmt = $pdo->prepare("SELECT a.name as acc_name, p.name as proj_name FROM accessibilities a JOIN projects p ON a.project_id = p.id WHERE a.id = ?");
    $stmt->execute([$id]);
    $logData = $stmt->fetch();

    $deleteStmt = $pdo->prepare("DELETE FROM accessibilities WHERE id = ?");
    $deleteStmt->execute([$id]);

    if ($logData) {
        $desc = "Hapus aksesibilitas '{$logData['acc_name']}' dari project '{$logData['proj_name']}'";
        logActivity($pdo, $_SESSION['user_id'], 'accessibilities', $id, 'delete', $desc);
    }
    
    header("Location: list.php?project_id=" . $project_id);
    exit();
}

// Redirect jika tidak ada aksi
header("Location: ../projects/list.php");
exit();