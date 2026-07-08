<?php
$judul = "Penilaian SPK";
$base = "../";
$halaman_aktif = "penilaian";
include '../includes/header.php';

$kriteria_list = mysqli_query($koneksi, "SELECT * FROM kriteria_spk ORDER BY kode_kriteria");
$kriteria_arr = [];
while ($k = mysqli_fetch_assoc($kriteria_list)) { $kriteria_arr[] = $k; }

// Simpan penilaian (bisa banyak baris sekaligus)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['nilai'] as $id_penyewaan => $nilai_kriteria) {
        $id_penyewaan = (int) $id_penyewaan;
        foreach ($nilai_kriteria as $id_kriteria => $nilai) {
            $id_kriteria = (int) $id_kriteria;
            $nilai = (float) $nilai;
            mysqli_query($koneksi, "INSERT INTO penilaian_spk (id_penyewaan, id_kriteria, nilai)
                VALUES ($id_penyewaan, $id_kriteria, $nilai)
                ON DUPLICATE KEY UPDATE nilai = $nilai");
        }
        // update status jadi "diproses spk"
        mysqli_query($koneksi, "UPDATE penyewaan SET status_penyewaan='diproses spk' WHERE id=$id_penyewaan AND status_penyewaan='menunggu'");
    }
    header("Location: penilaian.php?sukses=Penilaian berhasil disimpan");
    exit;
}

// Ambil pengajuan yang masih perlu dinilai (menunggu / diproses spk)
$data = mysqli_query($koneksi, "
    SELECT p.*, g.nama_gedung, g.kapasitas, pn.nama_penyewa
    FROM penyewaan p
    JOIN gedung g ON p.id_gedung = g.id
    JOIN penyewa pn ON p.id_penyewa = pn.id
    WHERE p.status_penyewaan IN ('menunggu','diproses spk')
    ORDER BY p.tanggal_acara ASC
");

// Ambil nilai yang sudah ada
function ambil_nilai($koneksi, $id_penyewaan, $id_kriteria) {
    $q = mysqli_query($koneksi, "SELECT nilai FROM penilaian_spk WHERE id_penyewaan=$id_penyewaan AND id_kriteria=$id_kriteria");
    if (mysqli_num_rows($q) > 0) return mysqli_fetch_assoc($q)['nilai'];
    return '';
}

$rows = [];
while ($r = mysqli_fetch_assoc($data)) { $rows[] = $r; }
?>
<div class="sidebar-wrapper">
<?php include '../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar"><h5 class="mb-0">📋 Penilaian Kriteria SPK</h5></div>

    <?php if (isset($_GET['sukses'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['sukses']) ?></div>
    <?php endif; ?>

    <div class="alert alert-secondary">
        💡 Isi nilai (skala <b>1 - 5</b>) untuk tiap kriteria pada setiap pengajuan. Semakin sesuai kriteria "benefit", beri nilai tinggi. Untuk kriteria "cost" (misal urutan waktu pengajuan/lama durasi), beri nilai rendah jika kondisinya baik (mis. diajukan lebih dulu = nilai kecil = lebih diprioritaskan setelah normalisasi cost).
    </div>

    <?php if (empty($kriteria_arr)): ?>
        <div class="alert alert-warning">Belum ada kriteria SPK. Silakan <a href="kriteria.php">tambah kriteria</a> terlebih dahulu.</div>
    <?php elseif (empty($rows)): ?>
        <div class="alert alert-info">Tidak ada pengajuan yang perlu dinilai saat ini.</div>
    <?php else: ?>
    <form method="POST">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th><th>Gedung</th><th>Penyewa</th><th>Tanggal</th>
                            <?php foreach ($kriteria_arr as $k): ?>
                                <th><?= $k['kode_kriteria'] ?><br><small class="fw-normal"><?= htmlspecialchars($k['nama_kriteria']) ?></small></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= $row['kode_penyewaan'] ?></td>
                            <td><?= htmlspecialchars($row['nama_gedung']) ?></td>
                            <td><?= htmlspecialchars($row['nama_penyewa']) ?></td>
                            <td><?= tgl_indo($row['tanggal_acara']) ?></td>
                            <?php foreach ($kriteria_arr as $k): ?>
                                <td>
                                    <input type="number" step="0.1" min="1" max="5"
                                        name="nilai[<?= $row['id'] ?>][<?= $k['id'] ?>]"
                                        value="<?= ambil_nilai($koneksi, $row['id'], $k['id']) ?>"
                                        class="form-control form-control-sm" style="width:80px" required>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <button type="submit" class="btn btn-primary mt-2">💾 Simpan Semua Penilaian</button>
                <a href="proses.php" class="btn btn-success mt-2">⚡ Lanjut Proses SPK →</a>
            </div>
        </div>
    </form>
    <?php endif; ?>
</div>
</div>
<?php include '../includes/footer.php'; ?>
