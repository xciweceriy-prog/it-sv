USE it_service;
ALTER TABLE repairs
 ADD COLUMN repair_cost DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER status,
 ADD COLUMN payment_status ENUM('unpaid','submitted','paid') NOT NULL DEFAULT 'unpaid' AFTER repair_cost,
 ADD COLUMN payment_method VARCHAR(40) NULL AFTER payment_status,
 ADD COLUMN payment_submitted_at DATETIME NULL AFTER payment_method,
 ADD COLUMN paid_at DATETIME NULL AFTER payment_submitted_at;
