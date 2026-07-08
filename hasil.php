<?php
$judul = "Hasil SPK & Jadwal";
$base = "../";
$halaman_aktif = "hasil";
include '../includes/header.php';

// Aksi: tetapkan jadwal (setujui) atau tolak
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    if ($_GET['aksi'] == 'setujui') {
        mysqli_query($koneksi, "UPDATE penyewaan SET status_penyewaan='dijadwalkan' WHERE id=$id");
    } elseif ($_GET['aksi'] == 'tolak') {
        mysqli_query($koneksi, "UPDATE penyewaan SET status_penyewaan='ditolak' WHERE id=$id");
    }
    header("Location: hasil.php?sukses=Status pengajuan berhasil diperbarui");
    exit;
}

$data = mysqli_query($koneksi, "
    SELECT h.*, p.kode_penyewaan, p.tanggal_acara, p.jenis_acara, p.status_penyewaan,
           g.nama_gedung, pn.nama_penyewa
    FROM hasil_spk h
    JOIN penyewaan p ON h.id_penyewaan = p.id
    JOIN gedung g ON p.id_gedung = g.id
    JOIN penyewa pn ON p.id_penyewa = pn.id
    ORDER BY h.periode_proses DESC, h.ranking ASC
");
?>
<div class="sidebar-wrapper">
<?php include '../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar"><h5 class="mb-0">🏆 Hasil SPK &amp; Penetapan Jadwal</h5></div>

    <?php if (isset($_GET['sukses'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['sukses']) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr>
                    <th>Ranking</th><th>Kode</th><th>Gedung</th><th>Penyewa</th><th>Acara</th>
                    <th>Tanggal</th><th>Nilai (V)</th><th>Periode Proses</th><th>Status</th><th width="220">Aksi</th>
                </tr></thead>
                <tbody>
                <?php if (mysqli_num_rows($data) == 0): ?>
                    <tr><td colspan="10" class="text-center text-muted">Belum ada hasil proses SPK</td></tr>
                <?php else: while($row = mysqli_fetch_assoc($data)): ?>
                    <tr class="<?= $row['ranking']==1 ? 'table-success' : '' ?>">
                        <td>#<?= $row['ranking'] ?></td>
                        <td><?= $row['kode_penyewaan'] ?></td>
                        <td><?= htmlspecialchars($row['nama_gedung']) ?></td>
                        <td><?= htmlspecialchars($row['nama_penyewa']) ?></td>
                        <td><?= htmlspecialchars($row['jenis_acara']) ?></td>
                        <td><?= tgl_indo($row['tanggal_acara']) ?></td>
                        <td><b><?= $row['nilai_akhir'] ?></b></td>
                        <td><?= tgl_indo($row['periode_proses']) ?></td>
                        <td><span class="badge badge-<?= str_replace(' ','',$row['status_penyewaan']) ?>"><?= ucfirst($row['status_penyewaan']) ?></span></td>
                        <td>
                            <?php if ($row['status_penyewaan'] == 'diproses spk'): ?>
                                <a href="?aksi=setujui&id=<?= $row['id_penyewaan'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Tetapkan jadwal untuk pengajuan ini?')">✔ Jadwalkan</a>
                                <a href="?aksi=tolak&id=<?= $row['id_penyewaan'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tolak pengajuan ini?')">✘ Tolak</a>
                            <?php else: ?>
                                <a href="../penyewaan/detail.php?id=<?= $row['id_penyewaan'] ?>" class="btn btn-sm btn-outline-info">Detail</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
            </div>
            <div class="alert alert-secondary mb-0">
                💡 Baris hijau menandakan <b>ranking #1</b> (prioritas tertinggi) pada tiap periode proses. Gunakan nilai V untuk menentukan siapa yang mendapat jadwal lebih dulu jika terjadi bentrok tanggal/gedung.
            </div>
        </div>
    </div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
