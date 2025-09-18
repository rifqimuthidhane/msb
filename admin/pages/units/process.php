<?php
include_once __DIR__ . '/../../includes/init.php';
include_once __DIR__ . '/../../includes/auth.php';


// Proses Penambahan Data
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $project_id = $_POST['project_id'];
    $type_name = $_POST['type_name']; 

    // Handle upload file
    $imagePath = uploadUnitFile($_FILES['image'], $project_id, $type_name, 'cover', $pdo);
    $brochurePath = uploadUnitFile($_FILES['brochure'], $project_id, $type_name, 'denah', $pdo);

    // Simpan ke database
    $stmt = $pdo->prepare(
        "INSERT INTO units (project_id, type_name, land_area, building_area, bedroom, bathroom, floor, carport, image, brochure) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([
        $project_id, $_POST['type_name'], $_POST['land_area'], $_POST['building_area'], 
        $_POST['bedroom'], $_POST['bathroom'], $_POST['floor'], $_POST['carport'], $imagePath, $brochurePath
    ]);
    
    // Log & Redirect
    logActivity($pdo, $_SESSION['user_id'], 'units', $pdo->lastInsertId(), 'insert', "Tambah unit {$_POST['type_name']}");
    header("Location: list.php?project_id=" . $project_id);
    exit();
}

// Proses Edit Data
else if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = $_POST['id'];
    $project_id = $_POST['project_id'];
    $new_type_name = $_POST['type_name'];

    // 1. Ambil data unit saat ini dari database (termasuk nama lama)
    $stmt = $pdo->prepare("SELECT * FROM units WHERE id = ?");
    $stmt->execute([$id]);
    $currentUnit = $stmt->fetch(PDO::FETCH_ASSOC);
    $old_type_name = $currentUnit['type_name'];
    $old_image = $currentUnit['image'];
    $old_brochure = $currentUnit['brochure'];
    
    // 2. Cek apakah nama unit berubah
    $nameHasChanged = ($new_type_name !== $old_type_name);

    if ($nameHasChanged) {
        // 3. Jika nama berubah, rename folder dan update path di DB
        
        // Ambil slug project untuk membangun path
        $projStmt = $pdo->prepare("SELECT slug FROM projects WHERE id = ?");
        $projStmt->execute([$project_id]);
        $projectSlug = $projStmt->fetchColumn();

        // Buat slug lama dan baru
        $oldUnitSlug = createSlug($old_type_name);
        $newUnitSlug = createSlug($new_type_name);

        // Definisikan path folder lama dan baru
        $oldFolderPath = __DIR__ . "/../../../uploads/projects/{$projectSlug}/units/{$oldUnitSlug}";
        $newFolderPath = __DIR__ . "/../../../uploads/projects/{$projectSlug}/units/{$newUnitSlug}";
        
        // Rename folder fisik jika ada
        if (is_dir($oldFolderPath)) {
            rename($oldFolderPath, $newFolderPath);
        }

        // Update path di database untuk semua file terkait unit ini
        $oldPathSegment = "uploads/projects/{$projectSlug}/units/{$oldUnitSlug}";
        $newPathSegment = "uploads/projects/{$projectSlug}/units/{$newUnitSlug}";

        // Update di tabel units
        $updatePathsStmt = $pdo->prepare(
            "UPDATE units SET 
                image = REPLACE(image, ?, ?), 
                brochure = REPLACE(brochure, ?, ?) 
             WHERE id = ?"
        );
        $updatePathsStmt->execute([$oldPathSegment, $newPathSegment, $oldPathSegment, $newPathSegment, $id]);

        // Update di tabel galleries
        $updateGalleryPathsStmt = $pdo->prepare(
            "UPDATE galleries SET image_url = REPLACE(image_url, ?, ?) WHERE unit_id = ?"
        );
        $updateGalleryPathsStmt->execute([$oldPathSegment, $newPathSegment, $id]);
        
        // Refresh variabel path lama setelah di-update
        $old_image = str_replace($oldPathSegment, $newPathSegment, $old_image);
        $old_brochure = str_replace($oldPathSegment, $newPathSegment, $old_brochure);
    }

    // 4. Proses upload file baru (jika ada)
    // Fungsi uploadUnitFile akan menggunakan nama BARU, yang foldernya sudah siap (baik folder lama yang di-rename atau folder yang sudah ada)
    $imagePath = uploadUnitFile($_FILES['image'], $project_id, $new_type_name, 'cover', $pdo) ?? $old_image;
    $brochurePath = uploadUnitFile($_FILES['brochure'], $project_id, $new_type_name, 'denah', $pdo) ?? $old_brochure;

    // 5. Hapus file fisik LAMA hanya jika file BARU berhasil diupload
    if ($imagePath !== $old_image && !empty($old_image) && file_exists(__DIR__ . '/../../../' . $old_image)) {
        unlink(__DIR__ . '/../../../' . $old_image);
    }
    if ($brochurePath !== $old_brochure && !empty($old_brochure) && file_exists(__DIR__ . '/../../../' . $old_brochure)) {
        unlink(__DIR__ . '/../../../' . $old_brochure);
    }

    // 6. Lakukan UPDATE utama ke database dengan semua data baru
    $stmt = $pdo->prepare(
        "UPDATE units SET 
            type_name = ?, land_area = ?, building_area = ?, bedroom = ?, bathroom = ?, 
            floor = ?, carport = ?, image = ?, brochure = ?
         WHERE id = ?"
    );
    $stmt->execute([
        $new_type_name, $_POST['land_area'], $_POST['building_area'], 
        $_POST['bedroom'], $_POST['bathroom'], $_POST['floor'], $_POST['carport'], $imagePath, $brochurePath, $id
    ]);
    
    logActivity($pdo, $_SESSION['user_id'], 'units', $id, 'update', "Update unit {$new_type_name}");
    $_SESSION['success_message'] = "Unit berhasil diupdate.";
    header("Location: list.php?project_id=" . $project_id);
    exit();
}


// Proses Hapus Data
else if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = $_GET['id'];
    $project_id = $_GET['project_id'];

    // 1. Ambil info unit dan project untuk path folder
    $stmt = $pdo->prepare("
        SELECT u.type_name, p.slug AS project_slug 
        FROM units u 
        JOIN projects p ON u.project_id = p.id 
        WHERE u.id = ?
    ");
    $stmt->execute([$id]);
    $unitInfo = $stmt->fetch();

    if ($unitInfo) {
        // 2. Buat slug unit dari type_name
        $unitSlug = createSlug($unitInfo['type_name']);
        
        // 3. Panggil fungsi untuk menghapus seluruh folder unit
        // Pastikan fungsi ini sudah ada di functions.php
        removeUnitFolder($unitInfo['project_slug'], $unitSlug);
    }
    
    // 4. Hapus record dari DB (ini juga akan menghapus galeri terkait karena ON DELETE CASCADE)
    $deleteStmt = $pdo->prepare("DELETE FROM units WHERE id = ?");
    $deleteStmt->execute([$id]);

    logActivity($pdo, $_SESSION['user_id'], 'units', $id, 'delete', "Hapus unit ID {$id}");
    $_SESSION['success_message'] = "Unit berhasil dihapus.";
    header("Location: list.php?project_id=" . $project_id);
    exit();
}

else {
    header("Location: ../projects/list.php");
    exit();
}