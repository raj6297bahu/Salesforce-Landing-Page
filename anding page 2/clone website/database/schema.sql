-- MySQL schema for SGPA Clone
CREATE TABLE IF NOT EXISTS users (
	id INT AUTO_INCREMENT PRIMARY KEY,
	email VARCHAR(190) NOT NULL UNIQUE,
	password_hash VARCHAR(255) NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS services (
	id INT AUTO_INCREMENT PRIMARY KEY,
	title VARCHAR(190) NOT NULL,
	summary TEXT NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS settings (
	`key` VARCHAR(190) PRIMARY KEY,
	`value` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS submissions (
	id INT AUTO_INCREMENT PRIMARY KEY,
	type ENUM('contact','career') NOT NULL,
	payload JSON NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed admin user (email: admin@example.com, password: admin123)
-- Replace the hash in production
INSERT INTO users (email, password_hash) VALUES (
	'admin@example.com',
	'$2y$10$9kYm4m5C2F1oJ5q0f4QkQOtD3Wnq0q5m6mQx0s0r0t0u0v0w0x0y.'
) ON DUPLICATE KEY UPDATE email = email;
