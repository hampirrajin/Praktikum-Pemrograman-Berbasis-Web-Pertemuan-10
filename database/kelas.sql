-- Tabel milik Aura (Daftar Kelas dan Detail).
USE skillshare;
DROP TABLE IF EXISTS kelas;
CREATE TABLE kelas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  kategori VARCHAR(50) NOT NULL,
  pengajar VARCHAR(100) NOT NULL,
  jadwal VARCHAR(60) NOT NULL,
  lokasi VARCHAR(50) NOT NULL,
  kuota INT NOT NULL,
  deskripsi TEXT NOT NULL
);
INSERT INTO kelas (nama, kategori, pengajar, jadwal, lokasi, kuota, deskripsi) VALUES
('Belajar Gitar 1 Jam', 'Musik', 'Muhammad Farhan', 'Sabtu, 14 Nov 2026 - 10.00', 'Gedung B', 10,
 'Kenalan dengan gitar akustik: cara memegang, kunci dasar C, G, Am, dan Em, lalu langsung main satu lagu sederhana.'),
('HTML dan CSS untuk Pemula', 'Komputer', 'Muhammad Nabil', 'Jumat, 20 Nov 2026 - 14.00', 'Gedung A', 18,
 'Membuat halaman web pertama: judul, paragraf, gambar, tautan, dan warna.'),
('Workshop Public Speaking', 'Komunikasi', 'Krisna Raga Putra Susandi', 'Senin, 16 Nov 2026 - 15.30', 'Aula', 20,
 'Latihan berbicara di depan umum: mengatur napas, intonasi, dan cara mengurangi gugup saat presentasi.');
