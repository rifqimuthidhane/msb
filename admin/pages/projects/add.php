<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
include_once __DIR__ . '/../../includes/topbar.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $map_embed = $_POST['map_embed'] ?? '';
    $description = $_POST['description'] ?? '';
    $price_start = ($_POST['price_start'] ?? '') !== '' ? (float) $_POST['price_start'] : null;
    $installment_info = trim($_POST['installment_info'] ?? '');
    $dp_info = trim($_POST['dp_info'] ?? '');
    $status = in_array($_POST['status'] ?? '', ['available', 'sold']) ? $_POST['status'] : 'available';
    $stock = (int)($_POST['stock'] ?? 0);

    if ($name === '') $errors[] = 'Nama project wajib diisi.';
    if ($location === '') $errors[] = 'Lokasi wajib diisi.';

    if (empty($errors)) {
        $projFolder = createProjectFolder($pdo, $name);
        $coverPath = isset($_FILES['cover_image']) ? uploadProjectCover($projFolder['rel'], $_FILES['cover_image']) : null;

        $slug = $projFolder['slug'];
        $price_start = isset($_POST['price_start'])
            ? (float) str_replace('.', '', $_POST['price_start'])
            : null;
        $stmt = $pdo->prepare("INSERT INTO projects (name, location, map_embed, description, price_start, installment_info, dp_info, cover_image, status, stock, slug) VALUES (:name,:location,:map_embed,:description,:price_start,:installment_info,:dp_info,:cover_image,:status,:stock,:slug)");
        $stmt->execute([
            ':name' => $name,
            ':location' => $location,
            ':map_embed' => $map_embed,
            ':description' => $description,
            ':price_start' => $price_start,
            ':installment_info' => $installment_info,
            ':dp_info' => $dp_info,
            ':cover_image' => $coverPath,
            ':status' => $status,
            ':stock' => $stock,
            ':slug' => $slug
        ]);

        logActivity($pdo, $_SESSION['user_id'] ?? null, 'projects', $pdo->lastInsertId(), 'insert', 'Tambah project: ' . $name);
        echo "<div class='alert alert-success'>Project berhasil ditambahkan.</div><meta http-equiv='refresh' content='1;url=list.php'>";
    }
}
?>


<div class="container py-4">
    <h3 class="fw-bold mb-4">Tambah Project Baru</h3>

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
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
        </div>

        <div class="col-12">
            <label class="form-label">Lokasi</label>
            <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($_POST['location'] ?? '') ?>" required>
        </div>

        <div class="col-12">
            <label class="form-label">Map Embed (iframe HTML)</label>
            <textarea name="map_embed" class="form-control" rows="3"><?= htmlspecialchars($_POST['map_embed'] ?? '') ?></textarea>
        </div>

        <div class="col-12">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="5"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>

        <div class="col-md-4">
            <label class="form-label">Harga Mulai</label>
            <input type="text" id="price_start" name="price_start" class="form-control"
                value="<?= htmlspecialchars($_POST['price_start'] ?? '') ?>">
        </div>


        <div class="col-md-4">
            <label class="form-label">Cicilan (installment_info)</label>
            <input type="text" name="installment_info" class="form-control" value="<?= htmlspecialchars($_POST['installment_info'] ?? 'Cicilan IDR ') ?>">
        </div>

        <div class="col-md-4">
            <label class="form-label">DP Info (dp_info)</label>
            <input type="text" name="dp_info" class="form-control" value="<?= htmlspecialchars($_POST['dp_info'] ?? 'DP ') ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Cover Image</label>
            <input type="file" name="cover_image" accept="image/*" class="form-control">
            <div class="form-text">Format JPG/PNG/WEBP. Max 5MB.</div>
        </div>

        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="available" <?= (($_POST['status'] ?? 'available') === 'available') ? 'selected' : '' ?>>Available</option>
                <option value="sold" <?= (($_POST['status'] ?? '') === 'sold') ? 'selected' : '' ?>>Sold</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Jumlah Stok</label>
            <input type="number" name="stock" class="form-control" value="0" required>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Tambah Project</button>
            <a href="list.php" class="btn btn-secondary">Kembali</a>
        </div>
    </form>


    <?php include_once __DIR__ . '/../../includes/footer.php'; ?>