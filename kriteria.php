<?php
$judul = "Kriteria SPK";
$base = "../";
$halaman_aktif = "kriteria";
include '../includes/header.php';

// Tambah kriteria
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $kode = bersihkan($_POST['kode_kriteria']);
    $nama = bersihkan($_POST['nama_kriteria']);
    $bobot = (float) $_POST['bobot'];
    $jenis = bersihkan($_POST['jenis']);
    mysqli_query($koneksi, "INSERT INTO kriteria_spk (kode_kriteria, nama_kriteria, bobot, jenis)
        VALUES ('$kode', '$nama', $bobot, '$jenis')");
    header("Location: kriteria.php?sukses=Kriteria berhasil ditambahkan");
    exit;
}

// Hapus kriteria
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM kriteria_spk WHERE id = $id");
    header("Location: kriteria.php?sukses=Kriteria berhasil dihapus");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM kriteria_spk ORDER BY kode_kriteria");
$total_bobot = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(bobot) t FROM kriteria_spk"))['t'];
?>
<div class="sidebar-wrapper">
<?php include '../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar"><h5 class="mb-0">⚙️ Kriteria SPK (Metode SAW)</h5></div>

    <?php if (isset($_GET['sukses'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['sukses']) ?></div>
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">+ Tambah Kriteria</h6>
                    <form method="POST">
                        <div class="mb-2">
                            <label class="form-label">Kode Kriteria</label>
                            <input type="text" name="kode_kriteria" class="form-control" placeholder="C6" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Nama Kriteria</label>
                            <input type="text" name="nama_kriteria" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Bobot (0 - 1)</label>
                            <input type="number" step="0.01" min="0" max="1" name="bobot" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis</label>
                            <select name="jenis" class="form-select">
                                <option value="benefit">Benefit (makin besar makin baik)</option>
                                <option value="cost">Cost (makin kecil makin baik)</option>
                            </select>
                        </div>
                        <button type="submit" name="tambah" class="btn btn-primary w-100">Simpan Kriteria</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Daftar Kriteria</h6>
                    <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead><tr><th>Kode</th><th>Nama Kriteria</th><th>Bobot</th><th>Jenis</th><th>Aksi</th></tr></thead>
                        <tbody>
                        <?php while($row = mysqli_fetch_assoc($data)): ?>
                            <tr>
                                <td><?= $row['kode_kriteria'] ?></td>
                                <td><?= htmlspecialchars($row['nama_kriteria']) ?></td>
                                <td><?= $row['bobot'] ?></td>
                                <td><span class="badge <?= $row['jenis']=='benefit'?'bg-success':'bg-warning text-dark' ?>"><?= ucfirst($row['jenis']) ?></span></td>
                                <td><a href="?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus kriteria ini?')">Hapus</a></td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                        <tfoot>
                            <tr class="<?= abs($total_bobot-1) > 0.001 ? 'table-warning' : 'table-success' ?>">
                                <td colspan="2" class="text-end fw-bold">Total Bobot</td>
                                <td class="fw-bold"><?= $total_bobot ?></td>
                                <td colspan="2">
                                    <?= abs($total_bobot-1) > 0.001 ? '⚠️ Sebaiknya total = 1' : '✔️ Total sudah 1' ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
