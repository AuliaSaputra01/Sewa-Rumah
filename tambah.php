<?php
$judul = "Tambah Pengajuan";
$base = "../";
$halaman_aktif = "penyewaan";
include '../includes/header.php';

$gedung_list = mysqli_query($koneksi, "SELECT * FROM gedung WHERE status='tersedia' ORDER BY nama_gedung");
$penyewa_list = mysqli_query($koneksi, "SELECT * FROM penyewa ORDER BY nama_penyewa");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = generate_kode($koneksi, 'penyewaan', 'kode_penyewaan', 'SWA0');
    $id_gedung = (int) $_POST['id_gedung'];
    $id_penyewa = (int) $_POST['id_penyewa'];
    $jenis_acara = bersihkan($_POST['jenis_acara']);
    $tanggal_acara = bersihkan($_POST['tanggal_acara']);
    $jam_mulai = bersihkan($_POST['jam_mulai']);
    $jam_selesai = bersihkan($_POST['jam_selesai']);
    $jumlah_tamu = (int) $_POST['jumlah_tamu'];
    $tanggal_pengajuan = date('Y-m-d');
    $status_bayar = bersihkan($_POST['status_bayar']);
    $total_bayar = (float) $_POST['total_bayar'];
    $keterangan = bersihkan($_POST['keterangan']);

    mysqli_query($koneksi, "INSERT INTO penyewaan
        (kode_penyewaan, id_gedung, id_penyewa, jenis_acara, tanggal_acara, jam_mulai, jam_selesai,
         jumlah_tamu, tanggal_pengajuan, status_bayar, total_bayar, status_penyewaan, keterangan)
        VALUES ('$kode', $id_gedung, $id_penyewa, '$jenis_acara', '$tanggal_acara', '$jam_mulai', '$jam_selesai',
         $jumlah_tamu, '$tanggal_pengajuan', '$status_bayar', $total_bayar, 'menunggu', '$keterangan')");

    header("Location: index.php?sukses=Pengajuan berhasil ditambahkan, kode: $kode");
    exit;
}
?>
<div class="sidebar-wrapper">
<?php include '../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar"><h5 class="mb-0">➕ Tambah Pengajuan Sewa</h5></div>
    <div class="card">
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gedung</label>
                        <select name="id_gedung" class="form-select" required>
                            <option value="">-- Pilih Gedung --</option>
                            <?php while($g = mysqli_fetch_assoc($gedung_list)): ?>
                                <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['nama_gedung']) ?> (kap. <?= $g['kapasitas'] ?>, <?= rupiah($g['harga_sewa']) ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Penyewa</label>
                        <select name="id_penyewa" class="form-select" required>
                            <option value="">-- Pilih Penyewa --</option>
                            <?php while($p = mysqli_fetch_assoc($penyewa_list)): ?>
                                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nama_penyewa']) ?></option>
                            <?php endwhile; ?>
                        </select>
                        <div class="form-text">Belum ada di daftar? <a href="../penyewa/tambah.php">Tambah penyewa baru</a></div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jenis Acara</label>
                    <input type="text" name="jenis_acara" class="form-control" placeholder="Contoh: Pernikahan, Seminar, Rapat" required>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal Acara</label>
                        <input type="date" name="tanggal_acara" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jumlah Tamu</label>
                        <input type="number" name="jumlah_tamu" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Status Pembayaran</label>
                        <select name="status_bayar" class="form-select">
                            <option value="belum">Belum Bayar</option>
                            <option value="dp">DP</option>
                            <option value="lunas">Lunas</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Total Bayar (Rp)</label>
                        <input type="number" name="total_bayar" class="form-control" value="0">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Pengajuan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
