-- Partner Bank Details module
CREATE TABLE IF NOT EXISTS partner_bank_details (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    partner_id INT NOT NULL,
    account_holder_name VARCHAR(150) NOT NULL,
    bank_name VARCHAR(150) NOT NULL,
    account_number VARCHAR(50) NOT NULL,
    ifsc_code VARCHAR(20) NOT NULL,
    upi_id VARCHAR(100) NULL,
    account_type VARCHAR(30) NOT NULL,
    cancelled_cheque VARCHAR(255) NULL,
    is_verified TINYINT(1) NOT NULL DEFAULT 0,
    verification_status ENUM('Pending','Verified','Rejected') NOT NULL DEFAULT 'Pending',
    rejection_reason TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_partner_bank_details_partner (partner_id),
    CONSTRAINT fk_partner_bank_details_partner FOREIGN KEY (partner_id) REFERENCES partners(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
