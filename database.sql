-- Import into an empty MySQL 8 / MariaDB database named college_admission.
CREATE TABLE IF NOT EXISTS applications (
 reference VARCHAR(20) PRIMARY KEY,
 name VARCHAR(100) NOT NULL, dob DATE NOT NULL,
 gender VARCHAR(30) NOT NULL, email VARCHAR(254) NOT NULL, phone CHAR(10) NOT NULL,
 address VARCHAR(500) NOT NULL, course1 VARCHAR(20) NOT NULL, course2 VARCHAR(20) NOT NULL,
 sslc_marks INT UNSIGNED NOT NULL, sslc_total INT UNSIGNED NOT NULL, sslc_percentage DECIMAL(5,2) NOT NULL,
 puc_marks INT UNSIGNED NOT NULL, puc_total INT UNSIGNED NOT NULL, puc_percentage DECIMAL(5,2) NOT NULL,
 objective VARCHAR(500) NOT NULL DEFAULT '', skills VARCHAR(500) NOT NULL DEFAULT '',
 languages VARCHAR(500) NOT NULL DEFAULT '', interests VARCHAR(500) NOT NULL DEFAULT '',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_course (course1), INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS documents (
 application_id VARCHAR(20) NOT NULL, kind ENUM('photo','sslc_doc','puc_doc') NOT NULL,
 mime VARCHAR(32) NOT NULL, content MEDIUMBLOB NOT NULL,
 PRIMARY KEY (application_id,kind),
 CONSTRAINT fk_document_application FOREIGN KEY (application_id) REFERENCES applications(reference) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
