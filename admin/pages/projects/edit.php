<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
include_once __DIR__ . '/../../includes/topbar.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$project = getProjectById($pdo, $id);
if (!$project) {
    echo "<div class='alert alert-danger'>Project tidak ditemukan.</div>";
    include_once __DIR__ . '/../../includes/footer.php';
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $map_embed = $_POST['map_embed'] ?? '';
    $description = $_POST['description'] ?? '';
    $installment_info = trim($_POST['installment_info'] ?? '');
    $dp_info = trim($_POST['dp_info'] ?? '');
    $status = in_array($_POST['status'] ?? '', ['available', 'sold']) ? $_POST['status'] : 'available';
    $stock = (int)($_POST['stock'] ?? 0);

    if ($name === '') $errors[] = 'Nama project wajib diisi.';
    if ($location === '') $errors[] = 'Lokasi wajib diisi.';

    // PERBAIKAN UPLOAD: Gunakan slug LAMA ($project['slug']) untuk path folder.
    $newCoverPath = $project['cover_image'];
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
        $newCoverPath = uploadProjectCover(
            'uploads/projects/' . $project['slug'] . '/', // <-- Menggunakan slug dari database
            $_FILES['cover_image'],
            $project['cover_image'] // <-- Memberikan path lama untuk dihapus
        );
        if ($newCoverPath === $project['cover_image'] && $_FILES['cover_image']['size'] > 0) {
            $errors[] = 'Gagal upload cover. Pastikan format dan ukuran file sesuai.';
        }
    }

    if (empty($errors)) {
        $price_start = isset($_POST['price_start'])
            ? (float) str_replace('.', '', $_POST['price_start'])
            : null;

        // PERBAIKAN QUERY: Hapus "slug=:slug" dari query UPDATE.
        $stmt = $pdo->prepare(
            "UPDATE projects SET 
                name=:name, location=:location, map_embed=:map_embed, 
                description=:description, price_start=:price_start, 
                installment_info=:installment_info, dp_info=:dp_info, 
                cover_image=:cover_image, status=:status, stock=:stock
            WHERE id=:id"
        );
        $stmt->execute([
            ':name' => $name,
            ':location' => $location,
            ':map_embed' => $map_embed,
            ':description' => $description,
            ':price_start' => $price_start,
            ':installment_info' => $installment_info,
            ':dp_info' => $dp_info,
            ':cover_image' => $newCoverPath,
            ':status' => $status,
            ':stock' => $stock,
            ':id' => $id
        ]);

        logActivity($pdo, $_SESSION['user_id'] ?? null, 'projects', $id, 'update', 'Update project: ' . $name);

        // Baris di bawah ini akan menyebabkan error "headers already sent"
        // Tapi sesuai permintaan Anda, kita fokus pada perbaikan slug
        echo "<div class='alert alert-success'>Project berhasil diupdate.<meta http-equiv='refresh' content='1;url=list.php'>";
        include_once __DIR__ . '/../../includes/footer.php';
        exit;
    }
}
?>


<div class="container py-4">
    <h3 class="fw-bold mb-4">Edit Project</h3>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="row g-3">
        <div class="col-12">
            <label class="form-label">Nama Project</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? $project['name']) ?>" required>
        </div>

        <div class="col-12">
            <label class="form-label">Lokasi</label>
            <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($_POST['location'] ?? $project['location']) ?>" required>
        </div>

        <div class="col-12">
            <label class="form-label">Map Embed (iframe HTML)</label>
            <textarea name="map_embed" class="form-control" rows="3"><?= htmlspecialchars($_POST['map_embed'] ?? $project['map_embed']) ?></textarea>
        </div>

        <div class="col-12">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="5"><?= htmlspecialchars($_POST['description'] ?? $project['description']) ?></textarea>
        </div>

        <div class="col-md-4">
            <label class="form-label">Harga Mulai</label>
            <input type="text" id="price_start" name="price_start" class="form-control"
                value="<?= htmlspecialchars(number_format($_POST['price_start'] ?? $project['price_start'], 2, ',', '.')) ?>">
        </div>


        <div class="col-md-4">
            <label class="form-label">Cicilan (installment_info)</label>
            <input type="text" name="installment_info" class="form-control" value="<?= htmlspecialchars($_POST['installment_info'] ?? $project['installment_info']) ?>">
        </div>

        <div class="col-md-4">
            <label class="form-label">DP Info (dp_info)</label>
            <input type="text" name="dp_info" class="form-control" value="<?= htmlspecialchars($_POST['dp_info'] ?? $project['dp_info']) ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Cover Image</label>
            <?php if (!empty($project['cover_image'])): ?>
                <div class="mb-2">
                    <img src="<?= htmlspecialchars($base_url . $project['cover_image']) ?>" alt="cover" style="max-width:200px; height:auto;">
                </div>
            <?php endif; ?>
            <input type="file" name="cover_image" accept="image/*" class="form-control">
            <div class="form-text">Format JPG/PNG/WEBP. Max 5MB. Kosongkan untuk tidak mengubah.</div>
        </div>

        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="available" <?= (($_POST['status'] ?? $project['status']) === 'available') ? 'selected' : '' ?>>Available</option>
                <option value="sold" <?= (($_POST['status'] ?? $project['status']) === 'sold') ? 'selected' : '' ?>>Sold</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Jumlah Stok</label>
            <input type="number" name="stock" class="form-control" value="<?= htmlspecialchars($_POST['stock'] ?? $project['stock']) ?>" required>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="list.php" class="btn btn-secondary">Kembali</a>
        </div>
    </form>


    <?php
    include_once __DIR__ . '/../../includes/footer.php';
    ?>