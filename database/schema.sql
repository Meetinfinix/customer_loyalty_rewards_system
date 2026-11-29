
-- Customer Loyalty Rewards System
-- Database setup

CREATE DATABASE IF NOT EXISTS customer_loyalty
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE customer_loyalty;

-- 1. Administrators
CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Customers
CREATE TABLE IF NOT EXISTS customers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    points INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Product box redemption codes
CREATE TABLE IF NOT EXISTS box_codes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code_hash CHAR(64) NOT NULL UNIQUE,
    points INT UNSIGNED NOT NULL,
    status ENUM('unused', 'redeemed') NOT NULL DEFAULT 'unused',
    generated_by INT UNSIGNED DEFAULT NULL,
    redeemed_by INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    redeemed_at TIMESTAMP NULL DEFAULT NULL,

    CONSTRAINT fk_box_generated_by
        FOREIGN KEY (generated_by) REFERENCES admins(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_box_redeemed_by
        FOREIGN KEY (redeemed_by) REFERENCES customers(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4. Rewards available to customers
CREATE TABLE IF NOT EXISTS rewards (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    points_required INT UNSIGNED NOT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5. Customer reward requests
CREATE TABLE IF NOT EXISTS reward_claims (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    reward_id INT UNSIGNED NOT NULL,
    points_used INT UNSIGNED NOT NULL,
    status ENUM('pending', 'fulfilled', 'cancelled')
        NOT NULL DEFAULT 'pending',
    processed_by INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    processed_at TIMESTAMP NULL DEFAULT NULL,

    CONSTRAINT fk_claim_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id),

    CONSTRAINT fk_claim_reward
        FOREIGN KEY (reward_id) REFERENCES rewards(id),

    CONSTRAINT fk_claim_admin
        FOREIGN KEY (processed_by) REFERENCES admins(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- 6. Customer points transaction history
CREATE TABLE IF NOT EXISTS point_transactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    box_code_id INT UNSIGNED DEFAULT NULL,
    reward_claim_id INT UNSIGNED DEFAULT NULL,
    points INT NOT NULL,
    transaction_type ENUM('earned', 'spent', 'refund') NOT NULL,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_transaction_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id),

    CONSTRAINT fk_transaction_box
        FOREIGN KEY (box_code_id) REFERENCES box_codes(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_transaction_claim
        FOREIGN KEY (reward_claim_id) REFERENCES reward_claims(id)
        ON DELETE SET NULL,

    -- Prevent duplicate point entries for the same code or claim type.
    UNIQUE KEY unique_box_transaction (box_code_id),
    UNIQUE KEY unique_claim_transaction (reward_claim_id, transaction_type)
) ENGINE=InnoDB;

-- Helpful indexes
CREATE INDEX idx_box_status ON box_codes(status);
CREATE INDEX idx_claim_status ON reward_claims(status);
CREATE INDEX idx_transactions_customer ON point_transactions(customer_id);
