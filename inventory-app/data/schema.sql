-- Inventory App Schema
CREATE DATABASE IF NOT EXISTS `inventory_app` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `inventory_app`;

-- Groups are top-level sections in the sidebar: Dashboard, CCTV, Hardware, Networking
CREATE TABLE IF NOT EXISTS groups (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  slug VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Categories belong to a group (e.g., Hardware -> PC, Notebook, Printer ...)
CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  group_id INT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL,
  UNIQUE KEY unique_group_name (group_id, name),
  UNIQUE KEY unique_group_slug (group_id, slug),
  CONSTRAINT fk_categories_group FOREIGN KEY (group_id) REFERENCES groups(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Items represent stored goods
CREATE TABLE IF NOT EXISTS items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  name VARCHAR(150) NOT NULL,
  brand VARCHAR(100) DEFAULT NULL,
  model VARCHAR(100) DEFAULT NULL,
  serial_number VARCHAR(100) DEFAULT NULL,
  quantity INT NOT NULL DEFAULT 1,
  location VARCHAR(150) DEFAULT NULL,
  notes TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_items_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed data for groups and categories matching the request
INSERT IGNORE INTO groups (id, name, slug) VALUES
  (1, 'Dashboard', 'dashboard'),
  (2, 'CCTV', 'cctv'),
  (3, 'Hardware', 'hardware'),
  (4, 'Networking', 'networking');

-- CCTV: CCTV, NVR
INSERT IGNORE INTO categories (group_id, name, slug) VALUES
  (2, 'CCTV', 'cctv'),
  (2, 'NVR', 'nvr');

-- Hardware: PC, Notebook, Printer, Proyektor, Video Access, Access Door
INSERT IGNORE INTO categories (group_id, name, slug) VALUES
  (3, 'PC', 'pc'),
  (3, 'Notebook', 'notebook'),
  (3, 'Printer', 'printer'),
  (3, 'Proyektor', 'proyektor'),
  (3, 'Video Access', 'video-access'),
  (3, 'Access Door', 'access-door');

-- Networking: Switch, Server, Access Door
INSERT IGNORE INTO categories (group_id, name, slug) VALUES
  (4, 'Switch', 'switch'),
  (4, 'Server', 'server'),
  (4, 'Access Door', 'access-door');

