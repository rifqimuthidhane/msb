<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';

$current_user_id = $_SESSION['user_id'] ?? 0;

// Proses Tambah Admin
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Validasi
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetchColumn() > 0) {
        die("Error: Username sudah digunakan.");
    }
    if (strlen($password) < 8) {
        die("Error: Password harus minimal 8 karakter.");
    }

    // Hash password sebelum disimpan! JANGAN PERNAH SIMPAN PLAIN TEXT.
    $password_hash = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
    $stmt->execute([$username, $password_hash]);

    logActivity($pdo, $current_user_id, 'users', $pdo->lastInsertId(), 'insert', "Tambah admin baru: {$username}");
    header("Location: list.php");
    exit();
}
else if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = $_POST['id'];
    $username = trim($_POST['username']);

    // Validasi: Cek apakah username baru sudah digunakan oleh user LAIN
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? AND id != ?");
    $stmt->execute([$username, $id]);
    if ($stmt->fetchColumn() > 0) {
        die("Error: Username '{$username}' sudah digunakan oleh akun lain.");
    }

    // Update username di database
    $stmt = $pdo->prepare("UPDATE users SET username = ? WHERE id = ?");
    $stmt->execute([$username, $id]);

    logActivity($pdo, $current_user_id, 'users', $id, 'update', "Update username admin ID: {$id} menjadi {$username}");
    header("Location: list.php");
    exit();
}

// Proses Hapus Admin
else if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id_to_delete = (int)$_GET['id'];

    // Keamanan: Pastikan admin tidak menghapus dirinya sendiri
    if ($id_to_delete === $current_user_id) {
        die("Error: Anda tidak bisa menghapus akun Anda sendiri.");
    }

    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id_to_delete]);

    logActivity($pdo, $current_user_id, 'users', $id_to_delete, 'delete', "Hapus admin ID: {$id_to_delete}");
    header("Location: list.php");
    exit();
}

else {
    header("Location: list.php");
    exit();
}