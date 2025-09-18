<?php
require_once __DIR__ . "/includes/init.php";
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/sidebar.php";
require_once __DIR__ . "/includes/topbar.php";


// Ambil data statistik
$project_count   = getCount($pdo, "projects");
$unit_count      = getCount($pdo, "units");
$facility_count  = getCount($pdo, "facilities");
$gallery_count   = getCount($pdo, "galleries");

// Ambil aktivitas terbaru (5 item)
$activities = getLatestActivities($pdo, 5);
?>



<!-- Begin Page Content -->
<div class="container-fluid">
        <h1 class="h3 mb-4">Dashboard Admin</h1>

    <!-- Content Row -->
    <div class="row mb-4">

        <!-- Earnings (Monthly) Card Example -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-3">
                <h5 class="text-muted">Projects</h5>
                <h2 class="fw-bold text-dark"><?= $project_count; ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-3">
                <h5 class="text-muted">Units</h5>
                <h2 class="fw-bold text-dark"><?= $unit_count; ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-3">
                <h5 class="text-muted">Facilities</h5>
                <h2 class="fw-bold text-dark"><?= $facility_count; ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-3">
                <h5 class="text-muted">Galleries</h5>
                <h2 class="fw-bold text-dark"><?= $gallery_count; ?></h2>
            </div>
        </div>
    </div>

 <!-- Aktivitas Terbaru -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0">Aktivitas Terbaru</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($activities)): ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($activities as $act): ?>
                        <li class="list-group-item">
                            📌 <b><?= htmlspecialchars($act['description']); ?></b>
                            <small class="text-muted float-end">
                                <?= date("d M Y H:i", strtotime($act['created_at'])); ?>
                            </small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted">Belum ada aktivitas terbaru.</p>
            <?php endif; ?>
        </div>
    </div>

    <?php require_once __DIR__ . "/includes/footer.php"; ?>