-- ============================================================
--  SMART-MEETING SYSTEM — Database Seed
--  Database : db_office_smart
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_office_smart
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_office_smart;

-- ============================================================
--  TABEL m_ruangan
-- ============================================================
CREATE TABLE IF NOT EXISTS m_ruangan (
    Id_ruangan   INT         PRIMARY KEY AUTO_INCREMENT,
    Nama_ruangan VARCHAR(50) NOT NULL,
    Kapasitas    INT         NOT NULL DEFAULT 10,
    Fasilitas    TEXT
);

INSERT INTO m_ruangan (Nama_ruangan, Kapasitas, Fasilitas) VALUES
('R - Kalimantan',  12, 'Proyektor, AC, Whiteboard, 12 Kursi, 2 Meja'),
('R - Sumatera',    20, 'Proyektor, TV 65", AC, Whiteboard, 20 Kursi, 4 Meja'),
('R - Jawa',         8, 'TV 50", AC, 8 Kursi, 1 Meja'),
('R - Sulawesi',    15, 'Proyektor, AC, Whiteboard, 15 Kursi, 3 Meja'),
('R - Papua',       30, 'Proyektor, TV 75", AC, Whiteboard, Podium, 30 Kursi, 6 Meja');

-- ============================================================
--  TABEL m_karyawan
-- ============================================================
CREATE TABLE IF NOT EXISTS m_karyawan (
    id_karyawan   INT          PRIMARY KEY AUTO_INCREMENT,
    nik           VARCHAR(20)  UNIQUE NOT NULL,
    nama_karyawan VARCHAR(100) NOT NULL,
    divisi        VARCHAR(50)
) 

INSERT INTO m_karyawan (nik, nama_karyawan, divisi) VALUES
('EMP-001', 'Wawan Sismadi',     'Marketing'),
('EMP-002', 'Rina Agustina',     'Human Resources'),
('EMP-003', 'Budi Santoso',      'Finance'),
('EMP-004', 'Dewi Rahayu',       'Technology'),
('EMP-005', 'Ahmad Fauzi',       'Operations'),
('EMP-006', 'Siti Nurhaliza',    'Marketing'),
('EMP-007', 'Reza Firmansyah',   'Technology'),
('EMP-008', 'Linda Kusumawati',  'Human Resources');

-- ============================================================
--  TABEL t_booking
-- ============================================================
CREATE TABLE IF NOT EXISTS t_booking (
    id_booking    INT          PRIMARY KEY AUTO_INCREMENT,
    id_karyawan   INT          NOT NULL,
    id_ruang      INT          NOT NULL,
    tanggal_rapat DATE         NOT NULL,
    jam_mulai     TIME         NOT NULL,
    jam_selesai   TIME         NOT NULL,
    Agenda        VARCHAR(255),
    Status        TEXT,
    FOREIGN KEY (id_karyawan) REFERENCES m_karyawan(id_karyawan),
    FOREIGN KEY (id_ruang)    REFERENCES m_ruangan(Id_ruangan)
) 

-- Contoh dari soal (mockup UPDATE): Wawan Sismadi, R-Kalimantan, 10 Mei 2026, 10:00-11:00, Meeting Internal
INSERT INTO t_booking (id_karyawan, id_ruang, tanggal_rapat, jam_mulai, jam_selesai, Agenda, Status) VALUES
(1, 1, '2026-05-10', '10:00:00', '11:00:00', 'Meeting Internal',          'Pinjam'),
(2, 2, '2026-05-10', '09:00:00', '10:30:00', 'Rapat Evaluasi Karyawan',   'Pinjam'),
(3, 3, '2026-05-11', '13:00:00', '14:00:00', 'Review Laporan Keuangan Q1','Pinjam'),
(4, 4, '2026-05-12', '08:00:00', '09:30:00', 'Sprint Planning Tim Dev',   'Pinjam'),
(5, 5, '2026-05-12', '14:00:00', '15:30:00', 'Koordinasi Operasional',    'Pinjam'),
(6, 1, '2026-05-13', '10:00:00', '11:30:00', 'Briefing Kampanye Q2',      'Pinjam'),
(7, 2, '2026-05-13', '13:00:00', '14:30:00', 'Code Review & Demo',        'Pinjam'),
(8, 4, '2026-05-14', '09:00:00', '10:00:00', 'One-on-One HR Session',     'Pinjam');

-- ============================================================
--  TABEL t_log_aktivitas
-- ============================================================
CREATE TABLE IF NOT EXISTS t_log_aktivitas (
    id_log     INT  PRIMARY KEY AUTO_INCREMENT,
    Keterangan TEXT
) 

INSERT INTO t_log_aktivitas (Keterangan) VALUES
('Sistem diinisialisasi. Database db_office_smart berhasil dibuat pada 2026-05-12 08:00:00'),
('Admin menambahkan 5 data ruangan awal ke m_ruangan pada 2026-05-12 08:05:00'),
('Admin menambahkan 8 data karyawan awal ke m_karyawan pada 2026-05-12 08:10:00');
