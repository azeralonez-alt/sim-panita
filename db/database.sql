CREATE DATABASE IF NOT EXISTS sim_panitia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sim_panitia;

CREATE TABLE panitia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    divisi ENUM('BPH', 'Acara', 'Perlengkapan', 'Humas', 'Media', 'Konsumsi', 'Danus', 'Korlap') NOT NULL,
    role ENUM('bph', 'anggota') NOT NULL DEFAULT 'anggota',
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE tugas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    divisi ENUM('BPH', 'Acara', 'Perlengkapan', 'Humas', 'Media', 'Konsumsi', 'Danus', 'Korlap') NOT NULL,
    judul_tugas VARCHAR(150) NOT NULL,
    pic VARCHAR(100) NOT NULL,
    deadline DATE NOT NULL,
    status ENUM('Belum', 'Proses', 'Selesai') NOT NULL DEFAULT 'Belum'
) ENGINE=InnoDB;

INSERT INTO tugas (divisi, judul_tugas, pic, deadline, status) VALUES
('Acara', 'Susun rundown pembukaan dan talkshow', 'Bagas Adi', '2027-01-10', 'Selesai'),
('Perlengkapan', 'Booking aula dan sound system', 'Dimas Prasetyo', '2027-01-12', 'Proses'),
('Humas', 'Kirim surat undangan dosen dan tamu', 'Clarissa Aurelia', '2027-01-15', 'Proses'),
('Media', 'Desain poster utama dan feed Instagram', 'Alvin Putra', '2027-01-18', 'Belum');
