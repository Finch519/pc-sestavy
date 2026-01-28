-- queries.sql
-- ukazkove SQL dotazy pro databazi (pcs, brands, storage_types)

-- 1) SELECT - projekce (vyber jen nektere sloupce)
SELECT id, name, price
FROM pcs;

-- 2) SELECT - selekce (WHERE) + razeni
SELECT id, name, price
FROM pcs
WHERE price <= 20000
ORDER BY price ASC;

-- 3) SELECT + JOIN (spojeni tabulek) - vypis pc i s nazvy znacek a uloziste
SELECT
  p.id,
  p.name,
  p.price,
  gb.brand AS gpu_brand,
  p.gpu_series,
  cb.brand AS cpu_brand,
  p.cpu_series,
  st.name AS storage_type,
  p.storage_capacity
FROM pcs p
JOIN brands gb ON p.gpu_brand_id = gb.id
JOIN brands cb ON p.cpu_brand_id = cb.id
JOIN storage_types st ON p.storage_type_id = st.id
ORDER BY p.price DESC;

-- 4) GROUP BY + agregacni funkce (kolik PC je podle CPU znacky)
SELECT
  b.brand AS cpu_brand,
  COUNT(*) AS pocet_pc
FROM pcs p
JOIN brands b ON p.cpu_brand_id = b.id
GROUP BY b.brand
ORDER BY pocet_pc DESC;

-- 5) GROUP BY + AVG (prumerna cena podle typu uloziste)
SELECT
  st.name AS storage_type,
  AVG(p.price) AS prumerna_cena
FROM pcs p
JOIN storage_types st ON p.storage_type_id = st.id
GROUP BY st.name
ORDER BY prumerna_cena DESC;

-- 6) Vnoreni (subquery) - nejdrazsi PC
SELECT id, name, price
FROM pcs
WHERE price = (SELECT MAX(price) FROM pcs);

-- 7) Vnoreni (subquery) - PC drazsi nez prumer
SELECT id, name, price
FROM pcs
WHERE price > (SELECT AVG(price) FROM pcs)
ORDER BY price DESC;

-- 8) UPDATE - zvyseni ceny pro PC se SSD (napr. zdrazeni o 500)
UPDATE pcs
SET price = price + 500
WHERE storage_type_id = 1;

-- 9) DELETE - smazani jednoho konkretniho zaznamu (priklad)
-- (uprav si id podle toho, co mas v seed.sql)
DELETE FROM pcs
WHERE id = 'PC002A7K9F3Q8M2Z';

-- 10) SELECT po UPDATE/DELETE (kontrola)
SELECT id, name, price, storage_type_id
FROM pcs
ORDER BY price DESC;
