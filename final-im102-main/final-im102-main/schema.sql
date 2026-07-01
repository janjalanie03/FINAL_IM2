-- gadget_store database schema and sample data

CREATE DATABASE IF NOT EXISTS gadget_store;
USE gadget_store;

DROP TABLE IF EXISTS sales;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS suppliers;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fullname VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','staff') NOT NULL DEFAULT 'staff'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE suppliers (
  supplier_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  contact VARCHAR(100) DEFAULT NULL,
  address VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE products (
  product_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  category VARCHAR(50) NOT NULL,
  supplier_id INT DEFAULT NULL,
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL,
  INDEX (supplier_id),
  CONSTRAINT fk_products_supplier FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE sales (
  sale_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  INDEX (user_id),
  INDEX (product_id),
  CONSTRAINT fk_sales_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_sales_product FOREIGN KEY (product_id) REFERENCES products(product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (fullname, username, password, role) VALUES
('Admin User', 'admin', '$2y$10$1234567890123456789012ABCDEFGHIJKLMNopqrstuvwxyz123456', 'admin'),
('Staff One', 'staff1', '$2y$10$1234567890123456789012ABCDEFGHIJKLMNopqrstuvwxyz123456', 'staff'),
('Staff Two', 'staff2', '$2y$10$1234567890123456789012ABCDEFGHIJKLMNopqrstuvwxyz123456', 'staff');

INSERT INTO suppliers (name, contact, address) VALUES
('Premium Gadget Parts', '09171234567', '123 Gadget St'),
('Case & Glass Source', '09179876543', '456 Accessory Rd'),
('Mobile Supply Hub', '09172345678', '789 Electronics Ave');

INSERT INTO products (name, category, supplier_id, price, stock) VALUES
('iPhone 13', 'phone', 1, 35000.00, 10),
('Samsung A55', 'phone', 1, 18000.00, 15),
('Redmi Note 13', 'phone', 1, 12000.00, 20),
('Oppo Reno 10', 'phone', 1, 17000.00, 12),
('Vivo Y27', 'phone', 1, 11000.00, 18),
('Blue Silicone Case', 'casing', 2, 450.00, 35),
('Clear TPU Case', 'casing', 2, 350.00, 40),
('Tempered Glass 2.5D', 'tempered glass', 3, 250.00, 28),
('Tempered Glass Full Cover', 'tempered glass', 3, 350.00, 22),
('Tempered Glass Anti-Glare', 'tempered glass', 3, 400.00, 15);

INSERT INTO sales (user_id, product_id, quantity, total) VALUES
(2, 1, 1, 35000.00),
(2, 6, 2, 900.00),
(3, 8, 1, 250.00);
