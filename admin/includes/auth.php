<?php
if (!isset($_SESSION['admin_logged_in'])) {
    // Arahkan ke base_url agar path selalu benar
    header("Location: " . $base_url . "admin/login.php"); 
    exit;
}