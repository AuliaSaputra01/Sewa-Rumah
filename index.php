<?php
$judul = "Pengajuan Sewa";
$base = "../";
$halaman_aktif = "penyewaan";
include '../includes/header.php';

$data = mysqli_query($koneksi, "
    SELECT p.*, g.nama_gedung, pn.nama_penyewa
    FROM penyewaan p
    JOIN gedung g ON p.id_gedung = g.id
    JOIN penyewa pn ON p.id_penyewa = pn.id
    ORDER BY p.tanggal_acara DESC
");
?>
<div class="sidebar-wrapper">
<?php include '../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <h5 class="mb-0">📝 Pengajuan Sewa / Booking Acara</h5>
        <a href="tambah.php" class="btn btn-primary btn-sm">+ Tambah Pengajuan</a>
    </div>

    <?php if (isset($_GET['sukses'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['sukses']) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr>
                    <th>Kode</th><th>Gedung</th><th>Penyewa</th><th>Jenis Acara</th>
                    <th>Tgl Acara</th><th>Jam</th><th>Tamu</th><th>Bayar</th><th>Status</th><th width="170">Aksi</th>
                </tr></thead>
                <tbody>
                <?php if (mysqli_num_rows($data) == 0): ?>
                    <tr><td colspan="10" class="text-center text-muted">Belum ada pengajuan</td></tr>
                <?php else: while($row = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $row['kode_penyewaan'] ?></td>
                        <td><?= htmlspecialchars($row['nama_gedung']) ?></td>
                        <td><?= htmlspecialchars($row['nama_penyewa']) ?></td>
                        <td><?= htmlspecialchars($row['jenis_acara']) ?></td>
                        <td><?= tgl_indo($row['tanggal_acara']) ?></td>
                        <td><?= substr($row['jam_mulai'],0,5) ?>-<?= substr($row['jam_selesai'],0,5) ?></td>
                        <td><?= $row['jumlah_tamu'] ?></td>
                        <td>
                            <span class="badge <?= $row['status_bayar']=='lunas'?'bg-success':($row['status_bayar']=='dp'?'bg-info text-dark':'bg-secondary') ?>">
                                <?= ucfirst($row['status_bayar']) ?>
                            </span>
                        </td>
                        <td><span class="badge badge-<?= str_replace(' ','',$row['status_penyewaan']) ?>"><?= ucfirst($row['status_penyewaan']) ?></span></td>
                        <td>
                            <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-info">Detail</a>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus pengajuan ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
