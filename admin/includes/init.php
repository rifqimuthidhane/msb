<?php
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);
// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memuat konfigurasi utama (database, base_url)
include_once __DIR__ . '/../../includes/config.php';

// Memuat fungsi-fungsi bantuan untuk admin
include_once __DIR__ . '/functions.php';