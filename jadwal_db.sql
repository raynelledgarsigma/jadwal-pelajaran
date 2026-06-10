CREATE DATABASE IF NOT EXISTS db_penjadwalan;
USE db_penjadwalan;

CREATE TABLE IF NOT EXISTS jadwal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hari VARCHAR(15) NOT NULL,
    jam_ke INT NOT NULL,
    mata_pelajaran VARCHAR(100) NOT NULL,
    guru_pengajar VARCHAR(100) NOT NULL
);

-- Data Awal untuk Uji Coba
INSERT INTO jadwal (hari, jam_ke, mata_pelajaran, guru_pengajar) VALUES
('Senin', 1, 'Matematika', 'Maria Paskani'),
('Selasa', 2, 'Bahasa Indonesia', 'Novika Rahayumi'),
('Rabu', 3, 'PPLG', 'Rizqi Akbar');