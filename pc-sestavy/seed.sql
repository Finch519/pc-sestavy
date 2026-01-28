-- seed.sql
-- naplneni databaze daty

INSERT INTO brands (id, brand) VALUES
(1, 'Intel'),
(2, 'AMD'),
(3, 'NVIDIA');

INSERT INTO storage_types (id, name) VALUES
(1, 'SSD'),
(2, 'NVMe SSD');

INSERT INTO pcs (
  id, name, price, description,
  gpu_brand_id, gpu_series,
  cpu_brand_id, cpu_series,
  storage_type_id, storage_capacity
) VALUES
(
  'PC001',
  'Kancelarsky pocitac',
  12999,
  'Zakladni kancelarsky pocitac',
  1,
  'UHD Graphics',
  1,
  'Core i3-10100',
  1,
  '512 GB'
),
(
  'PC002',
  'Herni pocitac',
  24999,
  'Pocitac na hrani her',
  3,
  'RTX 3060',
  2,
  'Ryzen 5 5600X',
  2,
  '1 TB'
);
