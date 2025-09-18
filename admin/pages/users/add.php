<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
include_once __DIR__ . '/../../includes/topbar.php';
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Admin Baru</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="post" action="process.php">
                <input type="hidden" name="action" value="add">

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                    <small class="form-text text-muted">Minimal 8 karakter.</small>
                </div>

                <hr>
                <button type="submit" class="btn btn-primary">Simpan Admin</button>
                <a href="list.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>