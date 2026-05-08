-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    birthdate DATE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample users (password: password123)
-- Hash: $2y$12$xOcnYSWRTRmbMhoN0zE5D.pJkSsqTf2R.I2kv0QQbjsvAtKNtJQaW
INSERT INTO users (name, email, password, birthdate, phone, created_at, updated_at) VALUES
('John Doe', 'john@example.com', '$2y$12$xOcnYSWRTRmbMhoN0zE5D.pJkSsqTf2R.I2kv0QQbjsvAtKNtJQaW', '1990-01-15', '555-0101', NOW(), NOW()),
('Jane Smith', 'jane@example.com', '$2y$12$xOcnYSWRTRmbMhoN0zE5D.pJkSsqTf2R.I2kv0QQbjsvAtKNtJQaW', '1992-03-22', '555-0102', NOW(), NOW()),
('Bob Johnson', 'bob@example.com', '$2y$12$xOcnYSWRTRmbMhoN0zE5D.pJkSsqTf2R.I2kv0QQbjsvAtKNtJQaW', '1988-05-10', '555-0103', NOW(), NOW()),
('Alice Williams', 'alice@example.com', '$2y$12$xOcnYSWRTRmbMhoN0zE5D.pJkSsqTf2R.I2kv0QQbjsvAtKNtJQaW', '1995-07-18', '555-0104', NOW(), NOW()),
('Charlie Brown', 'charlie@example.com', '$2y$12$xOcnYSWRTRmbMhoN0zE5D.pJkSsqTf2R.I2kv0QQbjsvAtKNtJQaW', '1991-09-25', '555-0105', NOW(), NOW());
