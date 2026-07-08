<?php
$judul = "Proses SPK";
$base = "../";
$halaman_aktif = "proses";
include '../includes/header.php';

$pesan = "";
$hasil_preview = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses'])) {

    // 1. Ambil semua kriteria
    $kriteria = [];
    $q = mysqli_query($koneksi, "SELECT * FROM kriteria_spk");
    while ($k = mysqli_fetch_assoc($q)) { $kriteria[$k['id']] = $k; }

    // 2. Ambil semua pengajuan yang sudah dinilai (status = diproses spk)
    $alternatif = [];
    $q2 = mysqli_query($koneksi, "
        SELECT p.id, p.kode_penyewaan, p.tanggal_acara, g.nama_gedung, pn.nama_penyewa
        FROM penyewaan p
        JOIN gedung g ON p.id_gedung = g.id
        JOIN penyewa pn ON p.id_penyewa = pn.id
        WHERE p.status_penyewaan = 'diproses spk'
    ");
    while ($a = mysqli_fetch_assoc($q2)) { $alternatif[$a['id']] = $a; }

    if (empty($alternatif) || empty($kriteria)) {
        $pesan = "Tidak ada data pengajuan (berstatus 'diproses spk') atau kriteria yang bisa dihitung.";
    } else {
        // 3. Ambil matriks nilai
        $matriks = []; // matriks[id_penyewaan][id_kriteria] = nilai
        foreach ($alternatif as $id_p => $a) {
            foreach ($kriteria as $id_k => $k) {
                $nq = mysqli_query($koneksi, "SELECT nilai FROM penilaian_spk WHERE id_penyewaan=$id_p AND id_kriteria=$id_k");
                $matriks[$id_p][$id_k] = mysqli_num_rows($nq) > 0 ? (float) mysqli_fetch_assoc($nq)['nilai'] : 0;
            }
        }

        // 4. Cari nilai max & min tiap kriteria (kolom)
        $max_val = []; $min_val = [];
        foreach ($kriteria as $id_k => $k) {
            $kolom = array_column($matriks, $id_k);
            $max_val[$id_k] = max($kolom);
            $min_val[$id_k] = min($kolom);
        }

        // 5. Normalisasi (SAW) + hitung nilai akhir (V)
        $skor = [];
        foreach ($matriks as $id_p => $baris) {
            $total = 0;
            foreach ($kriteria as $id_k => $k) {
                $nilai = $baris[$id_k];
                if ($k['jenis'] == 'benefit') {
                    $r = $max_val[$id_k] > 0 ? $nilai / $max_val[$id_k] : 0;
                } else { // cost
                    $r = $nilai > 0 ? $min_val[$id_k] / $nilai : 0;
                }
                $total += $r * $k['bobot'];
            }
            $skor[$id_p] = round($total, 4);
        }

        // 6. Ranking (descending, nilai tertinggi = prioritas utama)
        arsort($skor);
        $ranking = 1;
        $periode = date('Y-m-d');
        foreach ($skor as $id_p => $nilai_akhir) {
            mysqli_query($koneksi, "INSERT INTO hasil_spk (id_penyewaan, nilai_akhir, ranking, periode_proses)
                VALUES ($id_p, $nilai_akhir, $ranking, '$periode')");
            $hasil_preview[] = [
                'kode' => $alternatif[$id_p]['kode_penyewaan'],
                'gedung' => $alternatif[$id_p]['nama_gedung'],
                'penyewa' => $alternatif[$id_p]['nama_penyewa'],
                'tanggal' => $alternatif[$id_p]['tanggal_acara'],
                'nilai' => $nilai_akhir,
                'ranking' => $ranking,
            ];
            $ranking++;
        }
        $pesan = "Proses SPK berhasil! " . count($skor) . " pengajuan telah diranking. Lihat hasil lengkap di menu Hasil & Jadwal.";
    }
}

$jumlah_siap = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) n FROM penyewaan WHERE status_penyewaan='diproses spk'"))['n'];
?>
<div class="sidebar-wrapper">
<?php include '../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar"><h5 class="mb-0">⚡ Proses SPK - Metode SAW (Simple Additive Weighting)</h5></div>

    <div class="card mb-3">
        <div class="card-body">
            <h6 class="fw-bold">Alur Metode SAW:</h6>
            <ol class="mb-3">
                <li>Menyusun matriks keputusan (nilai tiap pengajuan pada tiap kriteria)</li>
                <li>Normalisasi matriks: <b>benefit</b> = nilai / nilai_max_kolom, <b>cost</b> = nilai_min_kolom / nilai</li>
                <li>Menghitung nilai preferensi (V) = Σ (bobot kriteria × nilai ternormalisasi)</li>
                <li>Perankingan berdasarkan nilai V tertinggi = prioritas penjadwalan utama</li>
            </ol>
            <p>Jumlah pengajuan siap diproses (sudah dinilai): <b><?= $jumlah_siap ?></b> pengajuan.</p>
            <form method="POST">
                <button type="submit" name="proses" class="btn btn-success" <?= $jumlah_siap==0?'disabled':'' ?>>
                    ⚡ Jalankan Proses SPK Sekarang
                </button>
                <a href="penilaian.php" class="btn btn-outline-secondary">← Kembali ke Penilaian</a>
            </form>
        </div>
    </div>

    <?php if ($pesan): ?>
        <div class="alert alert-info"><?= $pesan ?></div>
    <?php endif; ?>

    <?php if (!empty($hasil_preview)): ?>
    <div class="card">
        <div class="card-body">
            <h6 class="fw-bold mb-3">🏆 Hasil Perankingan Terbaru</h6>
            <table class="table table-hover">
                <thead><tr><th>Ranking</th><th>Kode</th><th>Gedung</th><th>Penyewa</th><th>Tanggal</th><th>Nilai (V)</th></tr></thead>
                <tbody>
                <?php foreach ($hasil_preview as $h): ?>
                    <tr class="<?= $h['ranking']==1?'table-success':'' ?>">
                        <td>#<?= $h['ranking'] ?></td>
                        <td><?= $h['kode'] ?></td>
                        <td><?= htmlspecialchars($h['gedung']) ?></td>
                        <td><?= htmlspecialchars($h['penyewa']) ?></td>
                        <td><?= tgl_indo($h['tanggal']) ?></td>
                        <td><b><?= $h['nilai'] ?></b></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <a href="hasil.php" class="btn btn-primary">Lihat &amp; Kelola Hasil Lengkap →</a>
        </div>
    </div>
    <?php endif; ?>
</div>
</div>
<?php include '../includes/footer.php'; ?>
