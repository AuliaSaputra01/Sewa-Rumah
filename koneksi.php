<?php
// =====================================================================
// KONEKSI DATABASE
// Sesuaikan dengan konfigurasi server MySQL Anda (mis. XAMPP/Laragon)
// =====================================================================
session_start();

$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "sewa_gedung";

$koneksi = mysqli_connect($host, $user, $pass, $dbname);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");

// Fungsi bantu: bersihkan input
function bersihkan($data) {
    global $koneksi;
    return mysqli_real_escape_string($koneksi, trim(htmlspecialchars($data)));
}

// Fungsi bantu: format Rupiah
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Fungsi bantu: format tanggal Indonesia
function tgl_indo($tanggal) {
    $bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $pecah = explode('-', $tanggal);
    if (count($pecah) < 3) return $tanggal;
    return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
}

// Fungsi bantu: generate kode otomatis (SWA0001, dst)
function generate_kode($koneksi, $tabel, $kolom, $prefix) {
    $q = mysqli_query($koneksi, "SELECT $kolom FROM $tabel ORDER BY id DESC LIMIT 1");
    if (mysqli_num_rows($q) > 0) {
        $row = mysqli_fetch_assoc($q);
        $angka = (int) substr($row[$kolom], strlen($prefix)) + 1;
    } else {
        $angka = 1;
    }
    return $prefix . str_pad($angka, 4, '0', STR_PAD_LEFT);
}
?>
