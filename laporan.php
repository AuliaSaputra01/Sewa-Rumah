<?php
$judul = "Laporan";
$base = "";
$halaman_aktif = "laporan";
include 'includes/header.php';

$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

$data = mysqli_query($koneksi, "
    SELECT p.*, g.nama_gedung, pn.nama_penyewa
    FROM penyewaan p
    JOIN gedung g ON p.id_gedung = g.id
    JOIN penyewa pn ON p.id_penyewa = pn.id
    WHERE MONTH(p.tanggal_acara) = '$bulan' AND YEAR(p.tanggal_acara) = '$tahun'
    ORDER BY p.tanggal_acara ASC
");
$rows = [];
$total_pendapatan = 0;
while ($r = mysqli_fetch_assoc($data)) { $rows[] = $r; $total_pendapatan += $r['total_bayar']; }
?>
<div class="sidebar-wrapper">
<?php include 'includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <h5 class="mb-0">🖨️ Laporan Penyewaan Gedung</h5>
        <button onclick="window.print()" class="btn btn-primary btn-sm no-print">Cetak</button>
    </div>

    <div class="card mb-3 no-print">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-select">
                        <?php for($m=1;$m<=12;$m++): ?>
                            <option value="<?= sprintf('%02d',$m) ?>" <?= $bulan==sprintf('%02d',$m)?'selected':'' ?>>
                                <?= date('F', mktime(0,0,0,$m,1)) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tahun</label>
                    <input type="number" name="tahun" class="form-control" value="<?= $tahun ?>">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-secondary">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h6 class="text-center fw-bold mb-1">LAPORAN PENYEWAAN GEDUNG</h6>
            <p class="text-center text-muted mb-3">Periode: <?= date('F', mktime(0,0,0,(int)$bulan,1)) ?> <?= $tahun ?></p>
            <table class="table table-bordered">
                <thead><tr>
                    <th>No</th><th>Kode</th><th>Gedung</th><th>Penyewa</th><th>Jenis Acara</th>
                    <th>Tanggal</th><th>Status Bayar</th><th>Total Bayar</th><th>Status</th>
                </tr></thead>
                <tbody>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="9" class="text-center text-muted">Tidak ada data pada periode ini</td></tr>
                <?php else: $no=1; foreach($rows as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['kode_penyewaan'] ?></td>
                        <td><?= htmlspecialchars($row['nama_gedung']) ?></td>
                        <td><?= htmlspecialchars($row['nama_penyewa']) ?></td>
                        <td><?= htmlspecialchars($row['jenis_acara']) ?></td>
                        <td><?= tgl_indo($row['tanggal_acara']) ?></td>
                        <td><?= ucfirst($row['status_bayar']) ?></td>
                        <td><?= rupiah($row['total_bayar']) ?></td>
                        <td><?= ucfirst($row['status_penyewaan']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
                <?php if (!empty($rows)): ?>
                <tfoot>
                    <tr><td colspan="7" class="text-end fw-bold">Total Pendapatan</td><td colspan="2" class="fw-bold"><?= rupiah($total_pendapatan) ?></td></tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>
</div>
<style>@media print { .sidebar, .no-print, .topbar button { display:none !important; } .main-content { margin-left:0 !important; } }</style>
<?php include 'includes/footer.php'; ?>
