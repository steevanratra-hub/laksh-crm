-- Laksh CRM Module 13 - Security (run once on laksh_crm)
ALTER TABLE users ADD COLUMN IF NOT EXISTS failed_login_attempts INT UNSIGNED NOT NULL DEFAULT 0, ADD COLUMN IF NOT EXISTS locked_until DATETIME NULL, ADD COLUMN IF NOT EXISTS last_login_at DATETIME NULL;
ALTER TABLE partners ADD COLUMN IF NOT EXISTS failed_login_attempts INT UNSIGNED NOT NULL DEFAULT 0, ADD COLUMN IF NOT EXISTS locked_until DATETIME NULL, ADD COLUMN IF NOT EXISTS last_login_at DATETIME NULL;

CREATE TABLE IF NOT EXISTS activity_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NULL, user_name VARCHAR(150) NOT NULL,
 user_type VARCHAR(30) NOT NULL DEFAULT 'Admin', action VARCHAR(100) NOT NULL, module VARCHAR(100) NOT NULL,
 details VARCHAR(500) NULL, ip_address VARCHAR(45) NOT NULL, browser VARCHAR(500) NOT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 KEY idx_activity_user(user_id,user_type), KEY idx_activity_action(action), KEY idx_activity_module(module), KEY idx_activity_created(created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS login_history (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NULL, user_name VARCHAR(150) NOT NULL,
 user_type VARCHAR(30) NOT NULL DEFAULT 'Admin', login_time DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 logout_time DATETIME NULL, ip_address VARCHAR(45) NOT NULL, device VARCHAR(30) NOT NULL, browser VARCHAR(500) NOT NULL,
 status ENUM('Success','Failed','Locked') NOT NULL,
 KEY idx_login_user(user_id,user_type), KEY idx_login_status(status), KEY idx_login_time(login_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

UPDATE users SET role='Admin' WHERE LOWER(role)='admin';
UPDATE users SET role='Manager' WHERE LOWER(role)='manager';
UPDATE users SET role='Executive' WHERE LOWER(role)='executive';
