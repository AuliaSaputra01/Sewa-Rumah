<?php
$judul = "Dashboard";
$base = "";
$halaman_aktif = "dashboard";
include 'includes/header.php';

$total_gedung   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) n FROM gedung"))['n'];
$total_penyewa  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) n FROM penyewa"))['n'];
$total_menunggu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) n FROM penyewaan WHERE status_penyewaan='menunggu'"))['n'];
$total_terjadwal= mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) n FROM penyewaan WHERE status_penyewaan='dijadwalkan'"))['n'];

$acara_terdekat = mysqli_query($koneksi, "
    SELECT p.*, g.nama_gedung, pn.nama_penyewa
    FROM penyewaan p
    JOIN gedung g ON p.id_gedung = g.id
    JOIN penyewa pn ON p.id_penyewa = pn.id
    WHERE p.tanggal_acara >= CURDATE()
    ORDER BY p.tanggal_acara ASC
    LIMIT 5
");

// Cek tanggal yang punya lebih dari 1 pengajuan pada gedung sama (perlu SPK)
$bentrok = mysqli_query($koneksi, "
    SELECT g.nama_gedung, p.tanggal_acara, COUNT(*) jumlah
    FROM penyewaan p JOIN gedung g ON p.id_gedung = g.id
    WHERE p.status_penyewaan IN ('menunggu','diproses spk')
    GROUP BY p.id_gedung, p.tanggal_acara
    HAVING COUNT(*) > 1
");
?>
<div class="sidebar-wrapper">
<?php include 'includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <h5 class="mb-0">📊 Dashboard</h5>
        <div>Halo, <b><?= htmlspecialchars($_SESSION['nama']) ?></b> (<?= $_SESSION['role'] ?>)</div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card card-stat bg-c1"><div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="small">Total Gedung</div><h3 class="mb-0"><?= $total_gedung ?></h3></div>
                <div class="icon">🏢</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat bg-c2"><div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="small">Total Penyewa</div><h3 class="mb-0"><?= $total_penyewa ?></h3></div>
                <div class="icon">👤</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat bg-c3"><div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="small">Menunggu Diproses</div><h3 class="mb-0"><?= $total_menunggu ?></h3></div>
                <div class="icon">⏳</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat bg-c4"><div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="small">Sudah Terjadwal</div><h3 class="mb-0"><?= $total_terjadwal ?></h3></div>
                <div class="icon">📅</div>
            </div></div>
        </div>
    </div>

    <?php if (mysqli_num_rows($bentrok) > 0): ?>
    <div class="alert alert-warning">
        ⚠️ <b>Perhatian:</b> Ditemukan tanggal &amp; gedung dengan pengajuan lebih dari 1 (perlu diproses SPK untuk menentukan prioritas):
        <ul class="mb-0 mt-1">
        <?php while($b = mysqli_fetch_assoc($bentrok)): ?>
            <li><?= htmlspecialchars($b['nama_gedung']) ?> — <?= tgl_indo($b['tanggal_acara']) ?> (<?= $b['jumlah'] ?> pengajuan)</li>
        <?php endwhile; ?>
        </ul>
        <a href="spk/penilaian.php" class="btn btn-sm btn-warning mt-2">Proses SPK Sekarang</a>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <h6 class="fw-bold mb-3">📅 Acara Terdekat</h6>
            <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Kode</th><th>Gedung</th><th>Penyewa</th><th>Tanggal</th><th>Jenis Acara</th><th>Status</th></tr></thead>
                <tbody>
                <?php if (mysqli_num_rows($acara_terdekat) == 0): ?>
                    <tr><td colspan="6" class="text-center text-muted">Belum ada acara mendatang</td></tr>
                <?php else: while($a = mysqli_fetch_assoc($acara_terdekat)): ?>
                    <tr>
                        <td><?= $a['kode_penyewaan'] ?></td>
                        <td><?= htmlspecialchars($a['nama_gedung']) ?></td>
                        <td><?= htmlspecialchars($a['nama_penyewa']) ?></td>
                        <td><?= tgl_indo($a['tanggal_acara']) ?></td>
                        <td><?= htmlspecialchars($a['jenis_acara']) ?></td>
                        <td><span class="badge badge-<?= str_replace(' ','',$a['status_penyewaan']) ?>"><?= ucfirst($a['status_penyewaan']) ?></span></td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
</div>
<?php include 'includes/footer.php'; ?>
