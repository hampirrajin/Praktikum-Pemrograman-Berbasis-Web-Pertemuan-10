-- Tabel milik Dela (Peta).
USE skillshare;
DROP TABLE IF EXISTS lokasi;
CREATE TABLE lokasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(50) NOT NULL,
  latitude DECIMAL(10,7) NOT NULL,
  longitude DECIMAL(10,7) NOT NULL
);
INSERT INTO lokasi (nama, latitude, longitude) VALUES
('Gedung A', -6.9380320, 107.6072187),
('Gedung B', -6.9382134, 107.6070913),
('Gedung C', -6.9382817, 107.6067022),
('Aula',     -6.9384507, 107.6069255);
