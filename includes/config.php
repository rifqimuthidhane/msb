<?php
// =========================
// Konfigurasi Database
// =========================
$host = "localhost";
$user = "root";       // ganti sesuai hosting
$pass = "";           // password database
$db   = "msb_db";     // nama database

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// =========================
// Konfigurasi Global
// =========================
$base_url = "http://localhost/msb/";  // ganti sesuai hosting
date_default_timezone_set("Asia/Jakarta");
