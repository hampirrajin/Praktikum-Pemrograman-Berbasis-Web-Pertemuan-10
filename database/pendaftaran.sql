-- Tabel milik Raga (Data Pendaftaran). id_kelas = id baris di tabel kelas (milik Aura).
USE skillshare;
DROP TABLE IF EXISTS pendaftaran;
CREATE TABLE pendaftaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_kelas INT NOT NULL,
  nama VARCHAR(50) NOT NULL,
  tanggal VARCHAR(20) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Menunggu'
);
INSERT INTO pendaftaran (id_kelas, nama, tanggal, status) VALUES
(1, 'aura',     '2 Nov 2026', 'Diterima'),
(1, 'fany',     '2 Nov 2026', 'Diterima'),
(1, 'dela',     '3 Nov 2026', 'Menunggu'),
(2, 'hasbi',    '4 Nov 2026', 'Diterima'),
(2, 'lingga',   '4 Nov 2026', 'Diterima'),
(2, 'farhan',   '4 Nov 2026', 'Menunggu'),
(2, 'zulfikar', '5 Nov 2026', 'Menunggu'),
(3, 'renaldi',  '3 Nov 2026', 'Diterima'),
(3, 'devan',    '3 Nov 2026', 'Diterima'),
(3, 'rio',      '4 Nov 2026', 'Menunggu'),
(3, 'yuda',     '5 Nov 2026', 'Menunggu');
