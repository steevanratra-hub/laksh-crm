ALTER TABLE partner_bank_details
    ADD COLUMN IF NOT EXISTS cancelled_cheque VARCHAR(255) NULL AFTER account_type,
    ADD COLUMN IF NOT EXISTS verification_status ENUM('Pending','Verified','Rejected') NOT NULL DEFAULT 'Pending' AFTER is_verified,
    ADD COLUMN IF NOT EXISTS rejection_reason TEXT NULL AFTER verification_status;
