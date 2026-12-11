CREATE DATABASE IF NOT EXISTS secure_care_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE secure_care_portal;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('staff','doctor','nurse','admin') NOT NULL DEFAULT 'staff',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS patients (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  patient_code VARCHAR(30) NOT NULL UNIQUE,
  name_encrypted TEXT NOT NULL,
  age TINYINT UNSIGNED NOT NULL,
  phone_encrypted TEXT NOT NULL,
  symptoms TEXT NOT NULL,
  duration VARCHAR(100) NULL,
  severity ENUM('Low','Medium','High') NOT NULL,
  triage_status ENUM('Pending','Under Review','Completed') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS opportunities (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  type ENUM('scholarship','internship') NOT NULL,
  title VARCHAR(180) NOT NULL,
  organization VARCHAR(180) NULL,
  description TEXT NOT NULL,
  deadline DATE NULL,
  apply_url VARCHAR(500) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS audit_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  action VARCHAR(100) NOT NULL,
  record_id INT UNSIGNED NULL,
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO opportunities (type,title,organization,description,deadline,apply_url) VALUES
('scholarship','Example Undergraduate Scholarship','Sample Foundation','Replace this sample with a verified scholarship description.','2027-06-30','https://example.com'),
('internship','Example Software Internship','Sample Technology Company','Replace this sample with a verified internship description.','2027-05-31','https://example.com');
