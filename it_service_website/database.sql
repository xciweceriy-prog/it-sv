CREATE DATABASE IF NOT EXISTS it_service CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE it_service;
CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(150) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL,
 role ENUM('user','admin') NOT NULL DEFAULT 'user', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS repairs (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NULL, repair_code VARCHAR(30) NOT NULL UNIQUE,
 customer_name VARCHAR(150) NOT NULL, phone VARCHAR(30) NOT NULL,
 customer_email VARCHAR(150) NULL, email VARCHAR(150) NULL,
 device_type VARCHAR(100) NOT NULL, device_brand VARCHAR(150) NULL,
 issue_type VARCHAR(150) NOT NULL, details TEXT NULL,
 status ENUM('pending','checking','repairing','completed','cancelled') NOT NULL DEFAULT 'pending',
 repair_cost DECIMAL(10,2) NOT NULL DEFAULT 0.00,
 payment_status ENUM('unpaid','submitted','paid') NOT NULL DEFAULT 'unpaid',
 payment_method VARCHAR(40) NULL,
 payment_submitted_at DATETIME NULL,
 paid_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX idx_repairs_user(user_id),
 CONSTRAINT fk_repairs_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- หลังสมัครสมาชิกแล้ว ให้กำหนดสิทธิ์ Admin ด้วยคำสั่งนี้ (เปลี่ยนอีเมลให้ตรงบัญชี):
-- UPDATE users SET role='admin' WHERE email='admin@example.com';
