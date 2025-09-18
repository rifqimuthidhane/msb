<?php
// =========================
// Konfigurasi Database
// =========================
$host = "mysql.railway.internal";
$user = "root";       // ganti sesuai hosting
$pass = "BSdndkcnWAtEJZTTrkprWPnIrPIdAtlb";           // password database
$db   = "railway";     // nama database

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// =========================
// Konfigurasi Global
// =========================
$base_url = "https://msb-production.up.railway.app";  // ganti sesuai hosting
date_default_timezone_set("Asia/Jakarta");
