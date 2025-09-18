<?php
// =========================
// Fungsi untuk membuat slug
// =========================
function createSlug($string) {
    $slug = strtolower($string);                       // lowercase
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug); // hapus karakter non alfanumerik
    $slug = preg_replace('/[\s-]+/', '-', $slug);      // ganti spasi & tanda - ganda menjadi satu -
    return trim($slug, '-');                            // hapus tanda - di awal/akhir
}

// =========================
// Fungsi format harga ke Rupiah
// =========================
function formatRupiah($number) {
    return 'Rp ' . number_format($number, 0, ',', '.');
}

// =========================
// Fungsi aman untuk menampilkan teks di HTML
// =========================
function esc($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// =========================
// Fungsi untuk mengambil tanggal Indonesia
// =========================
function tanggalIndo($tanggal) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $tgl = date('d', strtotime($tanggal));
    $bln = $bulan[(int)date('m', strtotime($tanggal))];
    $thn = date('Y', strtotime($tanggal));
    return "$tgl $bln $thn";
}

// =========================
// Fungsi untuk redirect
// =========================
function redirect($url) {
    header("Location: $url");
    exit;
}

// =========================
// Fungsi validasi email
// =========================
function validEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// =========================
// Tambahan helper lain jika diperlukan
// =========================

// Contoh: ambil first N karakter
function limitText($text, $limit = 100) {
    if (strlen($text) <= $limit) return $text;
    return substr($text, 0, $limit) . '...';
}
