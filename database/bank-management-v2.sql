CREATE TABLE IF NOT EXISTS banks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bank_name VARCHAR(150) NOT NULL,
    bank_code VARCHAR(50) NOT NULL,
    logo VARCHAR(255) NULL,
    contact_person VARCHAR(150) NULL,
    contact_number VARCHAR(30) NULL,
    email VARCHAR(150) NULL,
    website VARCHAR(255) NULL,
    address TEXT NULL,
    city VARCHAR(100) NULL,
    state VARCHAR(100) NULL,
    country VARCHAR(100) NULL,
    status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_banks_bank_name (bank_name),
    UNIQUE KEY uq_banks_bank_code (bank_code),
    KEY idx_banks_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS bank_loan_products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bank_id INT NOT NULL,
    loan_name VARCHAR(150) NOT NULL,
    loan_code VARCHAR(50) NOT NULL,
    min_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    max_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    min_interest_rate DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    max_interest_rate DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    processing_fee DECIMAL(8,2) NOT NULL DEFAULT 0.00,
    min_income DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    tenure VARCHAR(100) NULL,
    min_age INT NOT NULL DEFAULT 18,
    max_age INT NOT NULL DEFAULT 65,
    cibil_required ENUM('Yes','No') NOT NULL DEFAULT 'Yes',
    documents_required TEXT NULL,
    description TEXT NULL,
    status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_bank_loan_products_code (loan_code),
    KEY idx_bank_loan_products_bank (bank_id),
    KEY idx_bank_loan_products_status (status),
    CONSTRAINT fk_bank_loan_products_bank
        FOREIGN KEY (bank_id) REFERENCES banks(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET @db_name = DATABASE();

SET @sql = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='leads' AND COLUMN_NAME='bank_id') = 0,
    'ALTER TABLE leads ADD COLUMN bank_id INT NULL AFTER partner_id',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='leads' AND COLUMN_NAME='bank_product_id') = 0,
    'ALTER TABLE leads ADD COLUMN bank_product_id INT NULL AFTER bank_id',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='leads' AND INDEX_NAME='idx_leads_bank_id') = 0,
    'ALTER TABLE leads ADD INDEX idx_leads_bank_id (bank_id)',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='leads' AND INDEX_NAME='idx_leads_bank_product_id') = 0,
    'ALTER TABLE leads ADD INDEX idx_leads_bank_product_id (bank_product_id)',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
