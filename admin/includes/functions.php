<?php
if (!function_exists('getUserById')) {
    function getUserById(PDO $pdo, int $id): ?array {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;
    }
}
// Fungsi-fungsi bantuan untuk admin panel
function createSlug($string) {
    $slug = strtolower($string);                       // lowercase
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug); // hapus karakter non alfanumerik
    $slug = preg_replace('/[\s-]+/', '-', $slug);      // ganti spasi & tanda - ganda menjadi satu -
    return trim($slug, '-');                            // hapus tanda - di awal/akhir
}

// Hitung jumlah record (sanitize table name)
if (!function_exists('getCount')) {
    function getCount(PDO $pdo, string $table): int {
        $table = preg_replace('/[^a-z0-9_]/i', '', $table);
        $stmt = $pdo->query("SELECT COUNT(*) FROM `$table`");
        return (int) $stmt->fetchColumn();
    }
}

// Ambil aktivitas terbaru (join ke users agar tahu siapa yang melakukan)
if (!function_exists('getLatestActivities')) {
    function getLatestActivities(PDO $pdo, int $limit = 5): array {
        $limit = max(1, (int)$limit);
        $sql = "
            SELECT a.id, a.user_id, a.table_name, a.record_id, a.action, a.description, a.created_at, u.username
            FROM activities a
            LEFT JOIN users u ON a.user_id = u.id
            ORDER BY a.created_at DESC
            LIMIT :lim
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Ambil data perusahaan
if (!function_exists('getCompany')) {
    function getCompany(PDO $pdo, $id = 1) {
        $stmt = $pdo->prepare("SELECT * FROM companies WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

// Update data perusahaan
if (!function_exists('updateCompany')) {
    function updateCompany(PDO $pdo, $id, $vision, $mission, $history, $address, $phone, $email, $link_facebook, $link_instagram , $link_tiktok) {
        $stmt = $pdo->prepare("
            UPDATE companies 
            SET vision = ?, mission = ?, history = ?, address = ?, phone = ?, email = ?,link_facebook = ?, link_instagram = ?, link_tiktok = ?, updated_at = NOW()
            WHERE id = ?
        ");
        return $stmt->execute([$vision, $mission, $history, $address, $phone, $email,$link_facebook, $link_instagram, $link_tiktok, $id]);
    }
}

// Ambil data project berdasarkan ID
if (!function_exists('getProjectById')) {
    function getProjectById(PDO $pdo, int $id): ?array {
        $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
}

// Cek apakah halaman aktif untuk sidebar (sederhana)
if (!function_exists('isActive')) {
    function isActive(string $target): string {
        $current = $_SERVER['SCRIPT_NAME'] ?? ($_SERVER['REQUEST_URI'] ?? '');
        return (strpos($current, $target) !== false) ? "active bg-secondary" : "";
    }
}

// Log aktivitas ke tabel activities
if (!function_exists('logActivity')) {
    /**
     * @param PDO $pdo
     * @param int|null $userId  -- nullable, kalau guest/unknown
     * @param string $table
     * @param int|null $recordId
     * @param string $action   -- 'insert'|'update'|'delete'
     * @param string|null $description
     * @return bool
     */
    function logActivity(PDO $pdo, $userId, string $table, $recordId = null, string $action = 'update', $description = null): bool {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO activities (user_id, table_name, record_id, action, description)
                VALUES (:uid, :tname, :rid, :act, :desc)
            ");
            return (bool) $stmt->execute([
                ':uid'   => $userId,
                ':tname' => $table,
                ':rid'   => $recordId,
                ':act'   => $action,
                ':desc'  => $description
            ]);
        } catch (PDOException $e) {
            // jangan tampilkan error ini di production — log ke file jika perlu
            error_log("logActivity failed: " . $e->getMessage());
            return false;
        }
    }
}
// ===========================
// Project Folder Utilities
// ===========================

// Buat folder project baru beserta subfolder banner, cover, units
if (!function_exists('createProjectFolder')) {
    function createProjectFolder(PDO $pdo, string $name): array {
        $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower(trim($name)));
        $slug = trim($slug, '-');

        // pastikan slug unik di database
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM projects WHERE slug = :slug");
        $stmt->execute([':slug' => $slug]);
        if ($stmt->fetchColumn() > 0) {
            $slug .= '-' . time();
        }

        $projFolderRel = 'uploads/projects/' . $slug . '/';
        $projFolderAbs = __DIR__ . '/../../' . str_replace('/', DIRECTORY_SEPARATOR, $projFolderRel);

        // buat folder utama project
        if (!is_dir($projFolderAbs) && !mkdir($projFolderAbs, 0755, true)) {
            throw new Exception("Gagal membuat folder: $projFolderAbs");
        }

        // buat subfolder banner, cover, units
        foreach (['banner', 'cover', 'units'] as $sub) {
            $subFolder = $projFolderAbs . DIRECTORY_SEPARATOR . $sub;
            if (!is_dir($subFolder)) mkdir($subFolder, 0755, true);
        }

        return ['slug' => $slug, 'rel' => $projFolderRel, 'abs' => $projFolderAbs];
    }
}

// Upload cover project ke folder cover
if (!function_exists('uploadProjectCover')) {
    function uploadProjectCover(string $projFolderRel, array $file, ?string $oldCover = null): ?string {
        // Jika tidak ada file baru yang diupload, kembalikan path yang lama
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return $oldCover;
        }

        // Validasi tipe & ukuran file
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file['type'], $allowed) || $file['size'] > 5 * 1024 * 1024) {
            // Jika validasi gagal, jangan hapus file lama dan kembalikan path lama
            error_log("Upload failed: Invalid file type or size.");
            return $oldCover;
        }

        // Path absolut ke folder tujuan (misal: C:/xampp/htdocs/msb/uploads/projects/slug/cover/)
        $coverFolderAbs = __DIR__ . '/../../' . $projFolderRel . 'cover/';
        if (!is_dir($coverFolderAbs)) {
            mkdir($coverFolderAbs, 0755, true);
        }

        // Hapus cover lama jika ada
        if ($oldCover) {
            // PERBAIKAN: Buat path absolut ke file lama dengan lebih aman
            // trim() untuk menghapus spasi atau garis miring yang tidak perlu dari path di DB
            $oldCoverPath = __DIR__ . '/../../' . trim($oldCover, '/');

            if (file_exists($oldCoverPath)) {
                unlink($oldCoverPath);
            } else {
                // Log jika file lama tidak ditemukan, untuk debugging
                error_log("Old cover file not found at: " . $oldCoverPath);
            }
        }

        // Buat nama file baru dan pindahkan
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('cover_') . '.' . $ext;
        $destAbs = $coverFolderAbs . $filename;

        if (move_uploaded_file($file['tmp_name'], $destAbs)) {
            // Jika berhasil, kembalikan path RELATIF yang baru
            return $projFolderRel . 'cover/' . $filename;
        } else {
            // Jika gagal memindahkan, kembalikan path yang lama
            error_log("Failed to move uploaded file to: " . $destAbs);
            return $oldCover;
        }
    }
}



// Hapus folder project beserta isinya
if (!function_exists('removeProjectFolder')) {
    if (!function_exists('removeProjectFolder')) {
    function removeProjectFolder(string $slugOrFolder) {
        $folder = __DIR__ . '/../../uploads/projects/' . $slugOrFolder; // path absolut

        if (!is_dir($folder)) {
            error_log("Folder project tidak ditemukan: $folder");
            return;
        }

        $items = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($folder, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($items as $item) {
            if ($item->isDir()) {
                rmdir($item->getPathname());
            } else {
                unlink($item->getPathname());
            }
        }

        rmdir($folder);
    }
}

}

// Fungsi bantuan untuk upload file
if (!function_exists('uploadUnitFile')) {
    /**
     * Menangani upload file untuk unit dan menempatkannya di subfolder sendiri.
     * @param array $file - Data dari $_FILES['nama_input']
     * @param int $projectId - ID dari project induk
     * @param string $unitTypeName - Nama tipe unit untuk membuat slug folder
     * @param string $fileType - Jenis file ('cover' atau 'denah') untuk nama file
     * @param PDO $pdo - Koneksi PDO
     * @return string|null - Mengembalikan path relatif jika berhasil, null jika gagal.
     */
    function uploadUnitFile(array $file, int $projectId, string $unitTypeName, string $fileType, PDO $pdo): ?string {
        if (isset($file) && $file['error'] === UPLOAD_ERR_OK) {
            // Ambil slug project
            $stmt = $pdo->prepare("SELECT slug FROM projects WHERE id = ?");
            $stmt->execute([$projectId]);
            $projectSlug = $stmt->fetchColumn();
            if (!$projectSlug) return null;

            // Buat slug untuk folder unit dari nama tipenya
            $unitSlug = createSlug($unitTypeName);

            // Buat path folder tujuan yang baru
            $uploadDir = __DIR__ . "/../../uploads/projects/{$projectSlug}/units/{$unitSlug}/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Buat nama file standar (cover.jpg atau denah.jpg)
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fileName = $fileType . '.' . $ext;
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                return "uploads/projects/{$projectSlug}/units/{$unitSlug}/" . $fileName;
            }
        }
        return null;
    }
}
if (!function_exists('removeUnitFolder')) {
    function removeUnitFolder(string $projectSlug, string $unitSlug) {
        $folder = __DIR__ . '/../../uploads/projects/' . $projectSlug . '/units/' . $unitSlug;
        if (!is_dir($folder)) return;

        // Logika untuk menghapus folder dan isinya
        $items = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($folder, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($items as $item) {
            if ($item->isDir()) rmdir($item->getPathname());
            else unlink($item->getPathname());
        }
        rmdir($folder);
    }
}
if (!function_exists('uploadGalleryImage')) {
    /**
     * Menangani upload file untuk galeri (termasuk banner).
     * @param array $file - Data dari $_FILES['nama_input']
     * @param int $projectId - ID dari project induk
     * @param PDO $pdo - Koneksi PDO
     * @return string|null - Mengembalikan path relatif jika berhasil, null jika gagal.
     */
    function uploadGalleryImage(array $file, int $projectId, PDO $pdo): ?string {
        if (isset($file) && $file['error'] === UPLOAD_ERR_OK) {
            // Ambil slug project untuk nama folder
            $stmt = $pdo->prepare("SELECT slug FROM projects WHERE id = ?");
            $stmt->execute([$projectId]);
            $projectSlug = $stmt->fetchColumn();
            if (!$projectSlug) return null;

            // PERUBAHAN DI SINI: Path folder diubah ke '/banner/'
            $uploadDir = __DIR__ . "/../../uploads/projects/{$projectSlug}/banner/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $fileName = uniqid() . '-' . basename($file['name']);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                // Return path relatif untuk disimpan di DB
                return "uploads/projects/{$projectSlug}/banner/" . $fileName;
            }
        }
        return null;
    }
}   
if (!function_exists('uploadGeneralImage')) {
    /**
     * Menangani upload file umum seperti testimoni (akad) atau brosur.
     * @param array $file - Data dari $_FILES['nama_input']
     * @param string $category - Kategori gambar ('testimonial', 'brosur')
     * @return string|null - Mengembalikan path relatif jika berhasil, null jika gagal.
     */
    function uploadGeneralImage(array $file, string $category): ?string {
        if (isset($file) && $file['error'] === UPLOAD_ERR_OK) {
            
            // PERUBAHAN DI SINI: Sesuaikan nama folder
            $subFolder = ($category === 'testimonial') ? 'akad' : 'brosur';
            $uploadDir = __DIR__ . "/../../uploads/{$subFolder}/";

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $fileName = uniqid() . '-' . basename($file['name']);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                // Return path relatif untuk disimpan di DB
                return "uploads/{$subFolder}/" . $fileName;
            }
        }
        return null;
    }
}
if (!function_exists('uploadSiteplanImage')) {
    function uploadSiteplanImage(array $file, int $projectId, PDO $pdo): ?string {
        if (isset($file) && $file['error'] === UPLOAD_ERR_OK) {
            $stmt = $pdo->prepare("SELECT slug FROM projects WHERE id = ?");
            $stmt->execute([$projectId]);
            $projectSlug = $stmt->fetchColumn();
            if (!$projectSlug) return null;

            $uploadDir = __DIR__ . "/../../uploads/projects/{$projectSlug}/siteplan/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $fileName = uniqid('siteplan_') . '-' . basename($file['name']);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                return "uploads/projects/{$projectSlug}/siteplan/" . $fileName;
            }
        }
        return null;
    }
}