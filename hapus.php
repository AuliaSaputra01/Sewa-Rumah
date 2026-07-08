<?php
require_once '../config/koneksi.php';
require_once '../config/cek_login.php';

$id = (int) $_GET['id'];
mysqli_query($koneksi, "DELETE FROM penyewaan WHERE id = $id");
header("Location: index.php?sukses=Data pengajuan berhasil dihapus");
exit;
?>
