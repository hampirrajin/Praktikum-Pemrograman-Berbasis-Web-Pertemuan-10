-- Tabel milik Hasbi (Statistik). Kata sandi disimpan dalam bentuk hash, bukan teks asli.
-- Ketiga akun contoh ini kata sandinya 123456.
USE skillshare;
DROP TABLE IF EXISTS akun;
CREATE TABLE akun (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL,
  sandi VARCHAR(255) NOT NULL
);
INSERT INTO akun (nama, email, sandi) VALUES
('mahasiswa', 'mahasiswa@kampus.ac.id', '$2y$10$ACiP0cC4RGQcESNdxxZCNOTgSQuPFStldC1gjnkla6ceBJn5Nva2S'),
('farhan',    'farhan@kampus.ac.id',    '$2y$10$ACiP0cC4RGQcESNdxxZCNOTgSQuPFStldC1gjnkla6ceBJn5Nva2S'),
('nabil',     'nabil@kampus.ac.id',     '$2y$10$ACiP0cC4RGQcESNdxxZCNOTgSQuPFStldC1gjnkla6ceBJn5Nva2S');
