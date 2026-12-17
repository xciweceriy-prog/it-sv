USE it_service;
-- ใช้เฉพาะกรณีเคยติดตั้งฐานข้อมูลเวอร์ชันแรกไว้แล้ว
ALTER TABLE repairs ADD COLUMN user_id INT NULL AFTER id;
ALTER TABLE repairs ADD COLUMN customer_email VARCHAR(150) NULL AFTER phone;
ALTER TABLE repairs ADD INDEX idx_repairs_user (user_id);
ALTER TABLE repairs ADD CONSTRAINT fk_repairs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL;
