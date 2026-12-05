-- Tabel milik Fany (Beranda). Menjalankan ulang file ini = mengembalikan ke data awal.
USE skillshare;
DROP TABLE IF EXISTS kategori;
CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(50) NOT NULL,
  ikon VARCHAR(10) NOT NULL,
  deskripsi VARCHAR(150) NOT NULL,
  penanggung_jawab VARCHAR(80) NOT NULL,
  cp VARCHAR(20) NOT NULL
);
INSERT INTO kategori (nama, ikon, deskripsi, penanggung_jawab, cp) VALUES
('Musik',      '🎸', 'Gitar, Piano, dan alat musik lain', 'Rina Kusuma',    '081234567890'),
('Komputer',   '💻', 'HTML, Excel, dan skill digital',    'Bagas Wijaya',   '081098765432'),
('Komunikasi', '🎤', 'Public Speaking dan Presentasi',    'Sinta Maharani', '081222220077');
