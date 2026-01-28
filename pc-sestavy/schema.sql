-- schema.sql
-- Databáze pro evidenci počítačů

DROP TABLE IF EXISTS pcs;
DROP TABLE IF EXISTS storage_types;
DROP TABLE IF EXISTS brands;

-- tabulka znacek (Intel, AMD, NVIDIA)
CREATE TABLE brands (
  id INT AUTO_INCREMENT PRIMARY KEY,
  brand VARCHAR(50) NOT NULL
);

-- tabulka typu uloziste (SSD, NVMe SSD)
CREATE TABLE storage_types (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL
);

-- hlavni tabulka s pocitaci
CREATE TABLE pcs (
  id VARCHAR(20) PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  price INT NOT NULL,
  description VARCHAR(255),

  gpu_brand_id INT NOT NULL,
  gpu_series VARCHAR(50) NOT NULL,

  cpu_brand_id INT NOT NULL,
  cpu_series VARCHAR(50) NOT NULL,

  storage_type_id INT NOT NULL,
  storage_capacity VARCHAR(20) NOT NULL
);

-- vazby mezi tabulkami
ALTER TABLE pcs
  ADD FOREIGN KEY (gpu_brand_id) REFERENCES brands(id),
  ADD FOREIGN KEY (cpu_brand_id) REFERENCES brands(id),
  ADD FOREIGN KEY (storage_type_id) REFERENCES storage_types(id);
