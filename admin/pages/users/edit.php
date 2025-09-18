<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
include_once __DIR__ . '/../../includes/topbar.php';

$id = $_GET['id'] ?? 0;
$user = getUserById($pdo, $id);

if (!$user) {
    die("User tidak ditemukan.");
}
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Admin: <span class="text-primary"><?= htmlspecialchars($user['username']); ?></span></h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="post" action="process.php">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?= $user['id']; ?>">

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" class="form-control" value="<?= htmlspecialchars($user['username']); ?>" required>
                </div>
                
                <hr>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="list.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>