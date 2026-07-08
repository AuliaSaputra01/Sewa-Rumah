-- =====================================================================
-- DATABASE: sewa_gedung
-- Sistem Informasi Manajemen Penyewaan Gedung
-- dengan SPK Penjadwalan Acara (Metode SAW - Simple Additive Weighting)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS sewa_gedung CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE sewa_gedung;

-- =====================================================================
-- TABEL 1: users (akun login admin / petugas)
-- =====================================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin','petugas') NOT NULL DEFAULT 'petugas',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Password default: admin123 (hash bcrypt, kompatibel dengan password_verify() PHP)
INSERT INTO users (username, password, nama_lengkap, role) VALUES
('admin', '$2b$12$v26Rz9Mymk03.bsVTPG7a.O86RNi0PUw0RFxbvjktppXJS5lHbpBy', 'Administrator', 'admin');
-- Login default -> username: admin | password: admin123 (SEGERA GANTI setelah instalasi)

-- =====================================================================
-- TABEL 2: gedung (master data gedung yang disewakan)
-- =====================================================================
CREATE TABLE gedung (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_gedung VARCHAR(20) NOT NULL UNIQUE,
    nama_gedung VARCHAR(100) NOT NULL,
    kapasitas INT NOT NULL,
    harga_sewa DECIMAL(15,2) NOT NULL,
    fasilitas TEXT,
    status ENUM('tersedia','tidak tersedia') DEFAULT 'tersedia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO gedung (kode_gedung, nama_gedung, kapasitas, harga_sewa, fasilitas, status) VALUES
('GD001', 'Gedung Serbaguna Anggrek', 500, 15000000, 'AC, Sound System, Panggung, Parkir Luas', 'tersedia'),
('GD002', 'Aula Melati', 250, 8000000, 'AC, Proyektor, Kursi 250, Parkir', 'tersedia'),
('GD003', 'Ballroom Mawar', 800, 25000000, 'AC, Sound System, Panggung, Dekorasi, VIP Room', 'tersedia'),
('GD004', 'Gedung Kenanga', 150, 5000000, 'Kipas Angin, Kursi, Meja, Parkir', 'tersedia');

-- =====================================================================
-- TABEL 3: penyewa (master data penyewa/customer)
-- =====================================================================
CREATE TABLE penyewa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_penyewa VARCHAR(100) NOT NULL,
    alamat TEXT,
    no_telp VARCHAR(20),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO penyewa (nama_penyewa, alamat, no_telp, email) VALUES
('Budi Santoso', 'Jl. Merdeka No. 10, Aceh', '081234567891', 'budi@mail.com'),
('Siti Rahma', 'Jl. Sudirman No. 5, Aceh', '081234567892', 'siti@mail.com'),
('PT Maju Jaya', 'Jl. Ahmad Yani No. 20, Aceh', '081234567893', 'majujaya@mail.com');

-- =====================================================================
-- TABEL 4: penyewaan (transaksi pengajuan sewa / booking acara)
-- =====================================================================
CREATE TABLE penyewaan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_penyewaan VARCHAR(20) NOT NULL UNIQUE,
    id_gedung INT NOT NULL,
    id_penyewa INT NOT NULL,
    jenis_acara VARCHAR(100),
    tanggal_acara DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    jumlah_tamu INT DEFAULT 0,
    tanggal_pengajuan DATE NOT NULL,
    status_bayar ENUM('belum','dp','lunas') DEFAULT 'belum',
    total_bayar DECIMAL(15,2) DEFAULT 0,
    status_penyewaan ENUM('menunggu','diproses spk','dijadwalkan','ditolak','selesai') DEFAULT 'menunggu',
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_gedung) REFERENCES gedung(id) ON DELETE CASCADE,
    FOREIGN KEY (id_penyewa) REFERENCES penyewa(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO penyewaan (kode_penyewaan, id_gedung, id_penyewa, jenis_acara, tanggal_acara, jam_mulai, jam_selesai, jumlah_tamu, tanggal_pengajuan, status_bayar, total_bayar, status_penyewaan) VALUES
('SWA0001', 1, 1, 'Pernikahan', '2026-08-15', '08:00:00', '17:00:00', 400, '2026-07-01', 'dp', 7500000, 'menunggu'),
('SWA0002', 1, 2, 'Seminar Nasional', '2026-08-15', '08:00:00', '15:00:00', 300, '2026-07-03', 'belum', 0, 'menunggu'),
('SWA0003', 3, 3, 'Rapat Tahunan Perusahaan', '2026-08-20', '09:00:00', '16:00:00', 600, '2026-07-05', 'lunas', 25000000, 'menunggu');

-- =====================================================================
-- TABEL 5: kriteria_spk (kriteria penilaian untuk SPK penjadwalan - SAW)
-- =====================================================================
CREATE TABLE kriteria_spk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_kriteria VARCHAR(10) NOT NULL UNIQUE,
    nama_kriteria VARCHAR(100) NOT NULL,
    bobot DECIMAL(4,2) NOT NULL COMMENT 'Bobot 0-1, total semua kriteria = 1',
    jenis ENUM('benefit','cost') NOT NULL COMMENT 'benefit = makin besar makin baik, cost = makin kecil makin baik',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO kriteria_spk (kode_kriteria, nama_kriteria, bobot, jenis) VALUES
('C1', 'Urutan Waktu Pengajuan (semakin awal semakin baik)', 0.25, 'cost'),
('C2', 'Kesesuaian Jumlah Tamu dengan Kapasitas Gedung', 0.20, 'benefit'),
('C3', 'Status Pembayaran / DP', 0.30, 'benefit'),
('C4', 'Lama Durasi Sewa (jam)', 0.10, 'cost'),
('C5', 'Prioritas Jenis Acara', 0.15, 'benefit');

-- =====================================================================
-- TABEL 6: penilaian_spk (nilai tiap kriteria untuk tiap pengajuan penyewaan)
-- =====================================================================
CREATE TABLE penilaian_spk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_penyewaan INT NOT NULL,
    id_kriteria INT NOT NULL,
    nilai DECIMAL(8,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_penyewaan) REFERENCES penyewaan(id) ON DELETE CASCADE,
    FOREIGN KEY (id_kriteria) REFERENCES kriteria_spk(id) ON DELETE CASCADE,
    UNIQUE KEY unique_penilaian (id_penyewaan, id_kriteria)
) ENGINE=InnoDB;

-- =====================================================================
-- TABEL 7: hasil_spk (hasil akhir perankingan SAW -> dasar penjadwalan)
-- =====================================================================
CREATE TABLE hasil_spk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_penyewaan INT NOT NULL,
    nilai_akhir DECIMAL(8,4) NOT NULL,
    ranking INT NOT NULL,
    periode_proses DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_penyewaan) REFERENCES penyewaan(id) ON DELETE CASCADE
) ENGINE=InnoDB;
