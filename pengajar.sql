-- Tabel milik Lingga (Tambah Kelas).
USE skillshare;
DROP TABLE IF EXISTS pengajar;
CREATE TABLE pengajar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  kontak VARCHAR(20) NOT NULL,
  kategori VARCHAR(50) NOT NULL
);
INSERT INTO pengajar (nama, kontak, kategori) VALUES
('Muhammad Farhan',           '081200000001', 'Musik'),
('Muhammad Nabil',            '081200000002', 'Komputer'),
('Krisna Raga Putra Susandi', '081200000003', 'Komunikasi');
