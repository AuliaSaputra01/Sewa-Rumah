<?php
$judul = "Detail Pengajuan";
$base = "../";
$halaman_aktif = "penyewaan";
include '../includes/header.php';

$id = (int) $_GET['id'];
$row = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT p.*, g.nama_gedung, g.kapasitas, g.harga_sewa, pn.nama_penyewa, pn.alamat, pn.no_telp, pn.email
    FROM penyewaan p
    JOIN gedung g ON p.id_gedung = g.id
    JOIN penyewa pn ON p.id_penyewa = pn.id
    WHERE p.id = $id
"));
if (!$row) { header("Location: index.php"); exit; }

// Ambil nilai SPK jika sudah dinilai
$nilai_spk = mysqli_query($koneksi, "
    SELECT k.nama_kriteria, k.kode_kriteria, ps.nilai
    FROM penilaian_spk ps JOIN kriteria_spk k ON ps.id_kriteria = k.id
    WHERE ps.id_penyewaan = $id ORDER BY k.kode_kriteria
");
$hasil = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM hasil_spk WHERE id_penyewaan = $id ORDER BY id DESC LIMIT 1"));
?>
<div class="sidebar-wrapper">
<?php include '../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <h5 class="mb-0">📄 Detail Pengajuan - <?= $row['kode_penyewaan'] ?></h5>
        <a href="index.php" class="btn btn-secondary btn-sm">← Kembali</a>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="fw-bold">Informasi Gedung</h6>
                    <table class="table table-sm mb-0">
                        <tr><td width="150">Nama Gedung</td><td>: <?= htmlspecialchars($row['nama_gedung']) ?></td></tr>
                        <tr><td>Kapasitas</td><td>: <?= $row['kapasitas'] ?> orang</td></tr>
                        <tr><td>Harga Sewa</td><td>: <?= rupiah($row['harga_sewa']) ?></td></tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="fw-bold">Informasi Penyewa</h6>
                    <table class="table table-sm mb-0">
                        <tr><td width="150">Nama</td><td>: <?= htmlspecialchars($row['nama_penyewa']) ?></td></tr>
                        <tr><td>Alamat</td><td>: <?= htmlspecialchars($row['alamat']) ?></td></tr>
                        <tr><td>No. Telp</td><td>: <?= htmlspecialchars($row['no_telp']) ?></td></tr>
                        <tr><td>Email</td><td>: <?= htmlspecialchars($row['email']) ?></td></tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold">Detail Acara</h6>
                    <table class="table table-sm mb-0">
                        <tr><td width="200">Jenis Acara</td><td>: <?= htmlspecialchars($row['jenis_acara']) ?></td></tr>
                        <tr><td>Tanggal Acara</td><td>: <?= tgl_indo($row['tanggal_acara']) ?></td></tr>
                        <tr><td>Jam</td><td>: <?= substr($row['jam_mulai'],0,5) ?> - <?= substr($row['jam_selesai'],0,5) ?></td></tr>
                        <tr><td>Jumlah Tamu</td><td>: <?= $row['jumlah_tamu'] ?> orang</td></tr>
                        <tr><td>Tanggal Pengajuan</td><td>: <?= tgl_indo($row['tanggal_pengajuan']) ?></td></tr>
                        <tr><td>Status Bayar</td><td>: <?= ucfirst($row['status_bayar']) ?> (<?= rupiah($row['total_bayar']) ?>)</td></tr>
                        <tr><td>Status Penyewaan</td><td>: <span class="badge badge-<?= str_replace(' ','',$row['status_penyewaan']) ?>"><?= ucfirst($row['status_penyewaan']) ?></span></td></tr>
                        <tr><td>Keterangan</td><td>: <?= htmlspecialchars($row['keterangan']) ?></td></tr>
                    </table>
                </div>
            </div>
        </div>

        <?php if (mysqli_num_rows($nilai_spk) > 0): ?>
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold">Penilaian Kriteria SPK</h6>
                    <table class="table table-sm">
                        <thead><tr><th>Kode</th><th>Kriteria</th><th>Nilai</th></tr></thead>
                        <tbody>
                        <?php while($n = mysqli_fetch_assoc($nilai_spk)): ?>
                            <tr><td><?= $n['kode_kriteria'] ?></td><td><?= htmlspecialchars($n['nama_kriteria']) ?></td><td><?= $n['nilai'] ?></td></tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                    <?php if ($hasil): ?>
                        <div class="alert alert-info mb-0">
                            🏆 Nilai Akhir SAW: <b><?= $hasil['nilai_akhir'] ?></b> — Ranking: <b>#<?= $hasil['ranking'] ?></b>
                            (Diproses: <?= tgl_indo($hasil['periode_proses']) ?>)
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
