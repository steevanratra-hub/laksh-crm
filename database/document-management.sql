-- Document management tables required by the current Admin and Partner modules.
CREATE TABLE IF NOT EXISTS document_categories (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_document_categories_name (category_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS documents_master (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    document_code VARCHAR(80) NOT NULL,
    document_name VARCHAR(150) NOT NULL,
    is_required TINYINT(1) NOT NULL DEFAULT 0,
    status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_documents_master_code (document_code),
    UNIQUE KEY uq_documents_master_name (document_name),
    KEY idx_documents_master_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lead_documents (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    lead_id INT NOT NULL,
    document_id INT UNSIGNED NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    original_name VARCHAR(255) NULL,
    status ENUM('Uploaded','Verified','Rejected') NOT NULL DEFAULT 'Uploaded',
    reject_reason TEXT NULL,
    verified_by INT NULL,
    verified_at DATETIME NULL,
    uploaded_by INT NULL,
    uploaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_lead_documents_item (lead_id,document_id),
    KEY idx_lead_documents_status (status),
    KEY idx_lead_documents_document (document_id),
    CONSTRAINT fk_lead_documents_master FOREIGN KEY (document_id) REFERENCES documents_master(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
