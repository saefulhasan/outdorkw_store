-- MySQL schema untuk SPK Outdoor KW (SAW & AHP)
DROP DATABASE IF EXISTS spk_outdoor_kw;
CREATE DATABASE spk_outdoor_kw CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE spk_outdoor_kw;

-- Kriteria
CREATE TABLE criteria (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  type ENUM('benefit','cost') NOT NULL DEFAULT 'benefit',
  unit VARCHAR(20) NULL,
  description VARCHAR(255) NULL,
  weight_default DECIMAL(12,6) NULL
);

-- Alternatif (paket/alat)
CREATE TABLE alternatives (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  description VARCHAR(255) NULL
);

-- Nilai numerik alternatif untuk setiap kriteria
CREATE TABLE alternative_values (
  id INT AUTO_INCREMENT PRIMARY KEY,
  alternative_id INT NOT NULL,
  criterion_id INT NOT NULL,
  value DECIMAL(18,6) NOT NULL,
  UNIQUE KEY uq_alt_crit (alternative_id, criterion_id),
  FOREIGN KEY (alternative_id) REFERENCES alternatives(id) ON DELETE CASCADE,
  FOREIGN KEY (criterion_id) REFERENCES criteria(id) ON DELETE CASCADE
);

-- Pairwise kriteria
CREATE TABLE pairwise_criteria (
  id INT AUTO_INCREMENT PRIMARY KEY,
  i_criterion_id INT NOT NULL,
  j_criterion_id INT NOT NULL,
  value DECIMAL(18,6) NOT NULL,
  FOREIGN KEY (i_criterion_id) REFERENCES criteria(id) ON DELETE CASCADE,
  FOREIGN KEY (j_criterion_id) REFERENCES criteria(id) ON DELETE CASCADE
);

-- Pairwise alternatif per kriteria
CREATE TABLE pairwise_alternatives (
  id INT AUTO_INCREMENT PRIMARY KEY,
  criterion_id INT NOT NULL,
  i_alternative_id INT NOT NULL,
  j_alternative_id INT NOT NULL,
  value DECIMAL(18,6) NOT NULL,
  FOREIGN KEY (criterion_id) REFERENCES criteria(id) ON DELETE CASCADE,
  FOREIGN KEY (i_alternative_id) REFERENCES alternatives(id) ON DELETE CASCADE,
  FOREIGN KEY (j_alternative_id) REFERENCES alternatives(id) ON DELETE CASCADE
);

-- SEED: kriteria umum untuk sewa alat hiking
INSERT INTO criteria (name, type, unit, description, weight_default) VALUES
('Harga Sewa per Hari', 'cost', 'Rp', 'Biaya sewa harian', 0.25),
('Berat Total', 'cost', 'kg', 'Total berat paket', 0.20),
('Kapasitas / Volume', 'benefit', 'L', 'Kapasitas carrier / tenda', 0.15),
('Ketahanan Air', 'benefit', 'mm', 'Waterproof rating (PU)', 0.20),
('Kenyamanan', 'benefit', NULL, 'Kenyamanan penggunaan (skor 1-10)', 0.10),
('Ketersediaan Stok', 'benefit', NULL, 'Kesiapan alat tersedia', 0.10);

-- SEED: contoh alternatif paket
INSERT INTO alternatives (name, description) VALUES
('Paket Solo Ringan', 'Carrier 40L, tenda 1-2P, kompor mini, sleeping bag 1'),
('Paket Duo Tahan Hujan', 'Carrier 50L, tenda 2-3P double layer, kompor set'),
('Paket Hemat', 'Paket ekonomis untuk pemula'),
('Paket Premium Nyaman', 'Peralatan premium, fokus kenyamanan'),
('Paket Kapasitas Besar', 'Carrier 65L, tenda 3-4P');

-- SEED: nilai numerik (contoh realistis)
-- format: (alt_id, crit_id, value)
INSERT INTO alternative_values (alternative_id, criterion_id, value) VALUES
-- Harga (Rp/hari)
(1,1,70000),(2,1,90000),(3,1,50000),(4,1,130000),(5,1,100000),
-- Berat (kg)
(1,2,8.0),(2,2,10.5),(3,2,9.5),(4,2,11.0),(5,2,12.0),
-- Kapasitas (L)
(1,3,40),(2,3,50),(3,3,45),(4,3,55),(5,3,65),
-- Ketahanan air (mm)
(1,4,3000),(2,4,5000),(3,4,2000),(4,4,8000),(5,4,6000),
-- Kenyamanan (skor 1-10)
(1,5,7),(2,5,8),(3,5,6),(4,5,9),(5,5,8),
-- Ketersediaan stok (skor 1-10 atau persentase)
(1,6,8),(2,6,7),(3,6,9),(4,6,6),(5,6,7);
