<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
include_once __DIR__ . '/../../includes/topbar.php';


// Ambil data project dari database
$stmt = $pdo->query("SELECT id, name, location, price_start, status, stock FROM projects ORDER BY created_at DESC");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Daftar Project</h3>
        <a href="add.php" class="btn btn-primary">+ Tambah Project</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Project</th>
                    <th>Lokasi</th>
                    <th>Harga Mulai</th>
                    <th>Status</th>
                    <th>Stok</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($projects): $no = 1;
                    foreach ($projects as $p): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td><?= htmlspecialchars($p['location']) ?></td>
                            <td><?= number_format($p['price_start'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge bg-<?= $p['status'] == 'available' ? 'success' : 'danger' ?>">
                                    <?= ucfirst($p['status']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($p['stock']) ?></td>
                            <td class="text-nowrap">
                                <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-warning" title="Edit Proyek">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <a href="#" class="btn btn-sm btn-danger" title="Hapus Proyek"
                                    data-toggle="modal"
                                    data-target="#confirmDeleteModal"
                                    data-url="delete.php?id=<?= $p['id'] ?>">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>

                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Aksi Lainnya">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item" href="../units/list.php?project_id=<?= $p['id']; ?>">
                                            <i class="fas fa-home fa-fw mr-2 text-gray-400"></i> Kelola Unit
                                        </a>
                                        <a class="dropdown-item" href="../accessibilities/list.php?project_id=<?= $p['id']; ?>">
                                            <i class="fas fa-map-marked-alt fa-fw mr-2 text-gray-400"></i> Kelola Aksesibilitas
                                        </a>
                                        <a class="dropdown-item" href="../galleries/list.php?project_id=<?= $p['id']; ?>&category=project">
                                            <i class="fas fa-images fa-fw mr-2 text-gray-400"></i> Kelola Banner
                                        </a>
                                        <a class="dropdown-item" href="../facilities/list.php?project_id=<?= $p['id']; ?>">
                                            <i class="fas fa-tree fa-fw mr-2 text-gray-400"></i> Kelola Fasilitas
                                        </a>
                                        <a class="dropdown-item" href="../siteplan/list.php?project_id=<?= $p['id']; ?>">
                                            <i class="fas fa-sitemap fa-fw mr-2 text-gray-400"></i> Kelola Siteplan
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach;
                else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada project.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>


    <?php include_once __DIR__ . '/../../includes/footer.php'; ?>