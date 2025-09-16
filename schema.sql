-- MySQL schema for Inventory Pelabuhan
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS subcategories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL,
  UNIQUE KEY unique_slug (slug),
  CONSTRAINT fk_sub_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  subcategory_id INT NOT NULL,
  item_name VARCHAR(200) NOT NULL,
  brand VARCHAR(120) NULL,
  model VARCHAR(120) NULL,
  serial_number VARCHAR(160) NULL,
  location VARCHAR(160) NULL,
  purchase_date DATE NULL,
  notes TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_item_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
  CONSTRAINT fk_item_subcategory FOREIGN KEY (subcategory_id) REFERENCES subcategories(id) ON DELETE RESTRICT
);

INSERT INTO categories (name, slug) VALUES
  ('CCTV', 'cctv'),
  ('Hardware', 'hardware'),
  ('Networking', 'networking')
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- Subcategories per requirement
-- CCTV: cctv, nvr
INSERT INTO subcategories (category_id, name, slug)
SELECT c.id, v.name, v.slug
FROM categories c
JOIN (
  SELECT 'cctv' AS name, 'cctv' AS slug UNION ALL
  SELECT 'nvr'  AS name, 'nvr'  AS slug
) v ON c.slug = 'cctv'
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- Hardware: pc, notebook, printer, proyektor, vidio confrence, acessdoor
INSERT INTO subcategories (category_id, name, slug)
SELECT c.id, v.name, v.slug
FROM categories c
JOIN (
  SELECT 'pc' AS name, 'pc' AS slug UNION ALL
  SELECT 'notebook' AS name, 'notebook' AS slug UNION ALL
  SELECT 'printer' AS name, 'printer' AS slug UNION ALL
  SELECT 'proyektor' AS name, 'proyektor' AS slug UNION ALL
  SELECT 'vidio confrence' AS name, 'video-conference' AS slug UNION ALL
  SELECT 'acessdoor' AS name, 'access-door' AS slug
) v ON c.slug = 'hardware'
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- Networking: switch, server, access point
INSERT INTO subcategories (category_id, name, slug)
SELECT c.id, v.name, v.slug
FROM categories c
JOIN (
  SELECT 'switch' AS name, 'switch' AS slug UNION ALL
  SELECT 'server' AS name, 'server' AS slug UNION ALL
  SELECT 'access point' AS name, 'access-point' AS slug
) v ON c.slug = 'networking'
ON DUPLICATE KEY UPDATE name=VALUES(name);

