<?php
// ==========================================================
// BAGIAN 1: LOGIKA PEMROSESAN FORM
// ==========================================================
include_once __DIR__ . '/includes/init.php';
include_once __DIR__ . '/includes/auth.php';

// Ambil data user yang sedang login
$user_id = $_SESSION['user_id'] ?? 0;
$user = getUserById($pdo, $user_id);
if (!$user) {
    // Jika karena alasan tertentu data user tidak ditemukan, logout saja
    header("Location: logout.php");
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validasi 1: Pastikan password lama benar
    if (!password_verify($current_password, $user['password'])) {
        $errors[] = "Password lama yang Anda masukkan salah.";
    }

    // Validasi 2: Pastikan password baru tidak kosong dan cukup panjang
    if (strlen($new_password) < 8) {
        $errors[] = "Password baru harus terdiri dari minimal 8 karakter.";
    }

    // Validasi 3: Pastikan password baru dan konfirmasinya cocok
    if ($new_password !== $confirm_password) {
        $errors[] = "Password baru dan konfirmasi password tidak cocok.";
    }

    if (empty($errors)) {
        // Jika semua validasi lolos, hash password baru
        $new_password_hash = password_hash($new_password, PASSWORD_BCRYPT);

        // Update password di database
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$new_password_hash, $user_id]);

        logActivity($pdo, $user_id, 'users', $user_id, 'update', 'Admin mengubah password sendiri.');
        
        $_SESSION['success_message'] = "Password berhasil diubah.";
        header("Location: profile.php");
        exit;
    } else {
        // Jika ada error, simpan pesan error ke session untuk ditampilkan
        $_SESSION['error_messages'] = $errors;
        header("Location: profile.php");
        exit;
    }
}

// ==========================================================
// BAGIAN 2: TAMPILAN HTML
// ==========================================================
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/sidebar.php';
include_once __DIR__ . '/includes/topbar.php';
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Profil Saya</h1>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <?= $_SESSION['success_message']; ?>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error_messages'])): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($_SESSION['error_messages'] as $error): ?>
                    <li><?= htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php unset($_SESSION['error_messages']); ?>
    <?php endif; ?>


    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ubah Password</h6>
                </div>
                <div class="card-body">
                    <form method="post" action="profile.php">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Lama</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Ubah Password</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Akun</h6>
                </div>
                <div class="card-body">
                    <p><strong>Username:</strong> <?= htmlspecialchars($user['username']); ?></p>
                    <p><strong>Role:</strong> <?= ucfirst(htmlspecialchars($user['role'])); ?></p>
                </div>
            </div>
        </div>
    </div>

<?php
include_once __DIR__ . '/includes/footer.php';
?>