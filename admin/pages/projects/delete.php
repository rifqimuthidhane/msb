<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';

// Tidak perlu header/footer karena ini hanya script proses
// include_once __DIR__ . '/../../includes/header.php';
// ...

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$project = getProjectById($pdo, $id);

if (!$project) {
    // Sebaiknya gunakan flash message untuk error
    $_SESSION['error_message'] = "Project tidak ditemukan.";
    header("Location: list.php");
    exit;
}

try {
    // Mulai transaksi
    $pdo->beginTransaction();

    // 1. Hapus folder project terlebih dahulu dari server
    if (!empty($project['slug'])) {
        // Fungsi ini ada di functions.php Anda
        removeProjectFolder($project['slug']);
    }

    // 2. Jika folder berhasil dihapus, baru hapus data dari database
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = :id");
    $stmt->execute([':id' => $id]);

    // 3. Commit transaksi jika semua berhasil
    $pdo->commit();

    // 4. Log aktivitas
    logActivity($pdo, $_SESSION['user_id'] ?? null, 'projects', $id, 'delete', 'Hapus project: ' . $project['name']);

    // 5. Siapkan pesan sukses dan redirect
    $_SESSION['success_message'] = "Project '{$project['name']}' berhasil dihapus.";
} catch (Exception $e) {
    // Jika ada error di mana pun (misal, folder tidak bisa dihapus), batalkan penghapusan dari DB
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    // Siapkan pesan error
    $_SESSION['error_message'] = "Gagal menghapus project: " . $e->getMessage();
}

// 6. Redirect kembali ke halaman daftar
header("Location: list.php");
exit;
