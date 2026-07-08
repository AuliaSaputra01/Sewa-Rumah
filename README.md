# Sistem Informasi Manajemen Penyewaan Gedung
## dengan SPK Penjadwalan Acara (Metode SAW)

Aplikasi berbasis **PHP native (procedural) + MySQL**, tanpa framework, menggunakan Bootstrap 5 (CDN) untuk tampilan.

---

## 📁 Struktur Database (7 Tabel)

| No | Tabel | Fungsi |
|----|-------|--------|
| 1 | `users` | Akun login admin/petugas |
| 2 | `gedung` | Master data gedung yang disewakan |
| 3 | `penyewa` | Master data penyewa/customer |
| 4 | `penyewaan` | Transaksi pengajuan sewa / booking acara |
| 5 | `kriteria_spk` | Kriteria penilaian untuk SPK (bobot & jenis benefit/cost) |
| 6 | `penilaian_spk` | Nilai tiap kriteria untuk tiap pengajuan |
| 7 | `hasil_spk` | Hasil akhir perankingan SAW (dasar keputusan jadwal) |

> Sesuai permintaan, jumlah tabel **lebih dari 4** (total 7) agar sistem penyewaan dan SPK terpisah rapi.

---

## ⚙️ Cara Instalasi (XAMPP / Laragon)

1. **Salin folder** `sewa_gedung` ke folder `htdocs` (XAMPP) atau `www` (Laragon).
2. **Buat database**: buka phpMyAdmin → klik tab **Import** → pilih file `database/sewa_gedung.sql` → klik **Go**.
   - Database `sewa_gedung` beserta 7 tabel dan data contoh akan otomatis dibuat.
3. **Cek koneksi**: buka `config/koneksi.php`, sesuaikan jika user/password MySQL Anda berbeda dari default XAMPP (`root` tanpa password).
4. **Jalankan**: buka browser → `http://localhost/sewa_gedung/`
5. **Login default**:
   - Username: `admin`
   - Password: `admin123`
   - ⚠️ Segera ganti password setelah login pertama (lakukan UPDATE manual di tabel `users` dengan `password_hash()` PHP, atau tambahkan fitur ganti password).

---

## 🧭 Alur Penggunaan Sistem

1. **Data Gedung** — Kelola gedung yang tersedia (kapasitas, harga sewa, fasilitas).
2. **Data Penyewa** — Kelola data customer/penyewa.
3. **Pengajuan Sewa** — Input pengajuan booking acara (tanggal, jam, jumlah tamu, dsb). Status awal = `menunggu`.
4. **Kriteria SPK** — Atur kriteria penilaian (default 5 kriteria: C1–C5) beserta bobot (total bobot idealnya = 1) dan jenis (`benefit`/`cost`).
5. **Penilaian SPK** — Untuk setiap pengajuan yang berstatus `menunggu`, admin memberi nilai (skala 1–5) pada tiap kriteria. Setelah disimpan, status berubah jadi `diproses spk`.
6. **Proses SPK (SAW)** — Sistem menghitung otomatis menggunakan metode **Simple Additive Weighting**:
   - Normalisasi: `benefit = nilai / nilai_maks_kolom`, `cost = nilai_min_kolom / nilai`
   - Nilai akhir **V** = Σ (bobot kriteria × nilai ternormalisasi)
   - Hasil diranking dari V tertinggi → prioritas utama penjadwalan.
7. **Hasil & Jadwal** — Admin melihat ranking hasil SPK, lalu menetapkan keputusan akhir: **Jadwalkan** (status → `dijadwalkan`) atau **Tolak** (status → `ditolak`) — terutama penting saat ada beberapa pengajuan bentrok pada gedung & tanggal yang sama.
8. **Laporan** — Cetak laporan penyewaan per bulan beserta total pendapatan.

---

## 📐 Kriteria SPK Default (dapat diubah di menu Kriteria SPK)

| Kode | Kriteria | Bobot | Jenis |
|------|----------|-------|-------|
| C1 | Urutan waktu pengajuan (lebih awal lebih baik) | 0.25 | Cost |
| C2 | Kesesuaian jumlah tamu dengan kapasitas gedung | 0.20 | Benefit |
| C3 | Status pembayaran / DP | 0.30 | Benefit |
| C4 | Lama durasi sewa (jam) | 0.10 | Cost |
| C5 | Prioritas jenis acara | 0.15 | Benefit |

---

## 🔒 Catatan Keamanan

- Password disimpan menggunakan `password_hash()` (bcrypt) dan diverifikasi dengan `password_verify()`.
- Input dibersihkan menggunakan `mysqli_real_escape_string()` + `htmlspecialchars()` untuk mencegah SQL Injection & XSS dasar.
- Untuk produksi, disarankan menambahkan CSRF token, validasi input lebih ketat, dan HTTPS.

---

## 🛠️ Teknologi

- PHP native (procedural, mysqli)
- MySQL / MariaDB
- Bootstrap 5 (CDN)
- Tanpa framework — mudah dipelajari untuk tugas akhir/skripsi
