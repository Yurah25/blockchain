-- CertiChain database schema
-- Import: phpMyAdmin -> Import -> certichain_db.sql
CREATE DATABASE IF NOT EXISTS certichain_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE certichain_db;

-- Non-destructive import: existing tables and rows are not dropped.

CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','issuer') NOT NULL DEFAULT 'issuer',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NULL,
  updated_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS certificates (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  certificate_code VARCHAR(40) NOT NULL UNIQUE,
  code_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL UNIQUE,
  recipient_name VARCHAR(150) NOT NULL,
  certificate_title VARCHAR(200) NOT NULL,
  issuer_name VARCHAR(150) NOT NULL,
  issue_date DATE NOT NULL,
  description TEXT NULL,
  stored_filename VARCHAR(190) NOT NULL,
  file_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  status ENUM('pending','active','revoked','failed') NOT NULL DEFAULT 'pending',
  blockchain_tx_hash CHAR(66) CHARACTER SET ascii COLLATE ascii_bin NULL,
  blockchain_block_number BIGINT UNSIGNED NULL,
  issuer_address CHAR(42) CHARACTER SET ascii COLLATE ascii_bin NULL,
  issued_by BIGINT UNSIGNED NOT NULL,
  revoked_at DATETIME NULL,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  KEY idx_cert_file_hash (file_hash),
  KEY idx_cert_status (status),
  CONSTRAINT fk_cert_user FOREIGN KEY (issued_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS blockchain_transactions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  certificate_id BIGINT UNSIGNED NOT NULL,
  tx_hash CHAR(66) CHARACTER SET ascii COLLATE ascii_bin NULL,
  tx_type ENUM('register','revoke') NOT NULL,
  block_number BIGINT UNSIGNED NULL,
  from_address CHAR(42) CHARACTER SET ascii COLLATE ascii_bin NULL,
  status ENUM('confirmed','failed','pending') NOT NULL DEFAULT 'pending',
  error_message VARCHAR(500) NULL,
  created_at DATETIME NULL,
  KEY idx_tx_hash (tx_hash),
  CONSTRAINT fk_tx_certificate FOREIGN KEY (certificate_id) REFERENCES certificates(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS verification_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  certificate_id BIGINT UNSIGNED NULL,
  certificate_code VARCHAR(40) NOT NULL,
  uploaded_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  result ENUM('valid','modified','revoked','not_found','chain_error','invalid_input') NOT NULL,
  ip_address VARCHAR(45) NULL,
  user_agent VARCHAR(255) NULL,
  created_at DATETIME NULL,
  KEY idx_verification_code (certificate_code),
  KEY idx_verification_result (result),
  CONSTRAINT fk_log_certificate FOREIGN KEY (certificate_id) REFERENCES certificates(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Demo admin. Replace password after first successful login.
INSERT IGNORE INTO users (name,email,password_hash,role,is_active,created_at,updated_at) VALUES
('Administrator CertiChain','admin@certichain.local','$2y$12$MjP5mFZpmVCPcxg44WfbOetxGdZJXZUQaxgnOQAIaHaXQek/sHvYS','admin',1,NOW(),NOW());
