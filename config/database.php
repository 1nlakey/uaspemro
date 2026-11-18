-- Database untuk Menu Management
-- Kompatibel dengan MySQL / MariaDB (cocok untuk PHP + XAMPP)

CREATE DATABASE IF NOT EXISTS menu_management
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE menu_management;

-- ---------------------------------------------------------
-- Tabel kategori (Coffee, Non-Coffee, Food)
-- Dipakai untuk dropdown "Kategori" di form Tambah Menu
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name          VARCHAR(50)  NOT NULL,
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel menu
-- Kolom mengikuti form & tabel: Nama Menu, Kategori, Harga,
-- Status (Tersedia), Best Seller
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS menus (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name            VARCHAR(100) NOT NULL,
  category_id     INT UNSIGNED NOT NULL,
  price           INT UNSIGNED NOT NULL DEFAULT 0,   -- dalam Rupiah, contoh: 15000
  is_available    TINYINT(1)   NOT NULL DEFAULT 1,   -- 1 = Tersedia, 0 = Tidak tersedia
  is_best_seller  TINYINT(1)   NOT NULL DEFAULT 0,   -- 1 = Ya, 0 = Tidak
  created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_menus_category (category_id),
  CONSTRAINT fk_menus_category
    FOREIGN KEY (category_id) REFERENCES categories (id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Data awal
-- ---------------------------------------------------------
INSERT INTO categories (id, name) VALUES
  (1, 'Coffee'),
  (2, 'Non-Coffee'),
  (3, 'Food');

INSERT INTO menus (name, category_id, price, is_available, is_best_seller) VALUES
  ('Americano',  1, 15000, 1, 1),
  ('Latte',      1, 20000, 1, 0),
  ('Matcha',     2, 22000, 1, 0),
  ('Croissant',  3, 18000, 1, 0);

-- ---------------------------------------------------------
-- Query yang dipakai untuk menampilkan tabel di halaman
-- ---------------------------------------------------------
-- SELECT m.id, m.name, c.name AS category, m.price,
--        m.is_available, m.is_best_seller
-- FROM menus m
-- JOIN categories c ON c.id = m.category_id
-- ORDER BY m.id;