<?php
$judul = "Edit Pengajuan";
$base = "../";
$halaman_aktif = "penyewaan";
include '../includes/header.php';

$id = (int) $_GET['id'];
$row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM penyewaan WHERE id = $id"));
if (!$row) { header("Location: index.php"); exit; }

$gedung_list = mysqli_query($koneksi, "SELECT * FROM gedung ORDER BY nama_gedung");
$penyewa_list = mysqli_query($koneksi, "SELECT * FROM penyewa ORDER BY nama_penyewa");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_gedung = (int) $_POST['id_gedung'];
    $id_penyewa = (int) $_POST['id_penyewa'];
    $jenis_acara = bersihkan($_POST['jenis_acara']);
    $tanggal_acara = bersihkan($_POST['tanggal_acara']);
    $jam_mulai = bersihkan($_POST['jam_mulai']);
    $jam_selesai = bersihkan($_POST['jam_selesai']);
    $jumlah_tamu = (int) $_POST['jumlah_tamu'];
    $status_bayar = bersihkan($_POST['status_bayar']);
    $total_bayar = (float) $_POST['total_bayar'];
    $status_penyewaan = bersihkan($_POST['status_penyewaan']);
    $keterangan = bersihkan($_POST['keterangan']);

    mysqli_query($koneksi, "UPDATE penyewaan SET
        id_gedung=$id_gedung, id_penyewa=$id_penyewa, jenis_acara='$jenis_acara',
        tanggal_acara='$tanggal_acara', jam_mulai='$jam_mulai', jam_selesai='$jam_selesai',
        jumlah_tamu=$jumlah_tamu, status_bayar='$status_bayar', total_bayar=$total_bayar,
        status_penyewaan='$status_penyewaan', keterangan='$keterangan' WHERE id=$id");

    header("Location: index.php?sukses=Pengajuan berhasil diperbarui");
    exit;
}
?>
<div class="sidebar-wrapper">
<?php include '../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar"><h5 class="mb-0">✏️ Edit Pengajuan Sewa</h5></div>
    <div class="card">
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gedung</label>
                        <select name="id_gedung" class="form-select" required>
                            <?php while($g = mysqli_fetch_assoc($gedung_list)): ?>
                                <option value="<?= $g['id'] ?>" <?= $g['id']==$row['id_gedung']?'selected':'' ?>><?= htmlspecialchars($g['nama_gedung']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Penyewa</label>
                        <select name="id_penyewa" class="form-select" required>
                            <?php while($p = mysqli_fetch_assoc($penyewa_list)): ?>
                                <option value="<?= $p['id'] ?>" <?= $p['id']==$row['id_penyewa']?'selected':'' ?>><?= htmlspecialchars($p['nama_penyewa']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jenis Acara</label>
                    <input type="text" name="jenis_acara" class="form-control" value="<?= htmlspecialchars($row['jenis_acara']) ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal Acara</label>
                        <input type="date" name="tanggal_acara" class="form-control" value="<?= $row['tanggal_acara'] ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" value="<?= $row['jam_mulai'] ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" value="<?= $row['jam_selesai'] ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Jumlah Tamu</label>
                        <input type="number" name="jumlah_tamu" class="form-control" value="<?= $row['jumlah_tamu'] ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Status Bayar</label>
                        <select name="status_bayar" class="form-select">
                            <option value="belum" <?= $row['status_bayar']=='belum'?'selected':'' ?>>Belum Bayar</option>
                            <option value="dp" <?= $row['status_bayar']=='dp'?'selected':'' ?>>DP</option>
                            <option value="lunas" <?= $row['status_bayar']=='lunas'?'selected':'' ?>>Lunas</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Total Bayar (Rp)</label>
                        <input type="number" name="total_bayar" class="form-control" value="<?= $row['total_bayar'] ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Status Penyewaan</label>
                        <select name="status_penyewaan" class="form-select">
                            <?php foreach(['menunggu','diproses spk','dijadwalkan','ditolak','selesai'] as $s): ?>
                                <option value="<?= $s ?>" <?= $row['status_penyewaan']==$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2"><?= htmlspecialchars($row['keterangan']) ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
