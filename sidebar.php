<?php $b = $base ?? ''; $halaman = $halaman_aktif ?? ''; ?>
<div class="sidebar">
    <div class="brand">🏛️ SI Sewa Gedung</div>
    <a href="<?= $b ?>dashboard.php" class="<?= $halaman=='dashboard'?'active':'' ?>">📊 Dashboard</a>
    <a href="<?= $b ?>gedung/index.php" class="<?= $halaman=='gedung'?'active':'' ?>">🏢 Data Gedung</a>
    <a href="<?= $b ?>penyewa/index.php" class="<?= $halaman=='penyewa'?'active':'' ?>">👤 Data Penyewa</a>
    <a href="<?= $b ?>penyewaan/index.php" class="<?= $halaman=='penyewaan'?'active':'' ?>">📝 Pengajuan Sewa</a>
    <hr style="border-color: rgba(255,255,255,.1); margin: 8px 20px;">
    <a href="<?= $b ?>spk/kriteria.php" class="<?= $halaman=='kriteria'?'active':'' ?>">⚙️ Kriteria SPK</a>
    <a href="<?= $b ?>spk/penilaian.php" class="<?= $halaman=='penilaian'?'active':'' ?>">📋 Penilaian SPK</a>
    <a href="<?= $b ?>spk/proses.php" class="<?= $halaman=='proses'?'active':'' ?>">⚡ Proses SPK (SAW)</a>
    <a href="<?= $b ?>spk/hasil.php" class="<?= $halaman=='hasil'?'active':'' ?>">🏆 Hasil &amp; Jadwal</a>
    <hr style="border-color: rgba(255,255,255,.1); margin: 8px 20px;">
    <a href="<?= $b ?>laporan.php" class="<?= $halaman=='laporan'?'active':'' ?>">🖨️ Laporan</a>
    <a href="<?= $b ?>logout.php" onclick="return confirm('Yakin ingin logout?')">🚪 Logout</a>
</div>
