CREATE DATABASE IF NOT EXISTS dodoma_furniture_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dodoma_furniture_crm;

CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(150) NOT NULL,
 username VARCHAR(60) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','staff') NOT NULL DEFAULT 'staff'
) ENGINE=InnoDB;

CREATE TABLE customers (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(150) NOT NULL,
 phone VARCHAR(30) NOT NULL,
 whatsapp VARCHAR(30) DEFAULT NULL,
 location VARCHAR(100) NOT NULL,
 notes TEXT DEFAULT NULL,
 segment VARCHAR(30) NOT NULL DEFAULT 'New',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_customer_name(full_name), INDEX idx_customer_phone(phone),
 INDEX idx_customer_segment(segment), INDEX idx_customer_location(location)
) ENGINE=InnoDB;

CREATE TABLE purchases (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 customer_id INT UNSIGNED NOT NULL,
 product_category VARCHAR(80) NOT NULL,
 product_name VARCHAR(150) NOT NULL,
 price DECIMAL(15,2) NOT NULL,
 payment_method ENUM('Cash','Mobile Money','Bank') NOT NULL,
 purchase_date DATE NOT NULL,
 INDEX idx_purchase_customer(customer_id), INDEX idx_purchase_date(purchase_date),
 INDEX idx_purchase_category(product_category),
 CONSTRAINT fk_purchase_customer FOREIGN KEY(customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE followups (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 customer_id INT UNSIGNED NOT NULL,
 message TEXT NOT NULL,
 followup_date DATE NOT NULL,
 status ENUM('Pending','Done') NOT NULL DEFAULT 'Pending',
 INDEX idx_followup_customer(customer_id), INDEX idx_followup_date(followup_date),
 INDEX idx_followup_status(status),
 CONSTRAINT fk_followup_customer FOREIGN KEY(customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO users(full_name,username,password,role) VALUES
('System Administrator','admin','$2y$12$99g2q8gPfQriXsWqWjcLruv7QTUTp/METhhnuFANVBh0XWDIFURs.','admin');
