-- TeleoCRM Database Schema
-- Run this in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS teleocrm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE teleocrm;

-- ── Packages ──────────────────────────────────────────────────────────────────
CREATE TABLE packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type ENUM('prepaid','postpaid') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    data_gb INT NOT NULL,
    calls_minutes INT NOT NULL,
    sms_count INT NOT NULL,
    validity_days INT NOT NULL,
    description TEXT,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── Customers ────────────────────────────────────────────────────────────────
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cnic VARCHAR(15) UNIQUE NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address TEXT,
    city VARCHAR(100),
    package_id INT,
    account_type ENUM('prepaid','postpaid') DEFAULT 'prepaid',
    account_status ENUM('active','suspended','terminated') DEFAULT 'active',
    balance DECIMAL(10,2) DEFAULT 0.00,
    joining_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE SET NULL
);

-- ── Admins ───────────────────────────────────────────────────────────────────
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(150),
    role ENUM('superadmin','manager','agent') DEFAULT 'agent',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── Billing ──────────────────────────────────────────────────────────────────
CREATE TABLE billing (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    due_date DATE NOT NULL,
    paid_date DATE,
    status ENUM('unpaid','paid','overdue') DEFAULT 'unpaid',
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

-- ── Complaints ───────────────────────────────────────────────────────────────
CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    category ENUM('billing','network','sim','package','other') NOT NULL,
    subject VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    priority ENUM('low','medium','high') DEFAULT 'medium',
    status ENUM('open','in_progress','resolved','closed') DEFAULT 'open',
    admin_note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

-- ── Seed: default admin ───────────────────────────────────────────────────────
INSERT INTO admins (username, email, password, full_name, role) VALUES
('admin', 'admin@teleocrm.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Super Admin', 'superadmin');
-- Default admin password: password

-- ── Seed: packages ────────────────────────────────────────────────────────────
INSERT INTO packages (name, type, price, data_gb, calls_minutes, sms_count, validity_days, description) VALUES
('Basic Prepaid',    'prepaid',  299.00,  5,  300, 500, 30, 'Entry level prepaid package'),
('Standard Prepaid', 'prepaid',  599.00,  15, 1000,1000, 30, 'Mid-tier prepaid with more data'),
('Premium Prepaid',  'prepaid',  999.00,  30, 3000,3000, 30, 'Unlimited calls, high data'),
('Basic Postpaid',   'postpaid', 799.00,  10, 1000, 500, 30, 'Basic postpaid plan'),
('Business Postpaid','postpaid', 1499.00, 30, 5000,5000, 30, 'Business postpaid with priority support'),
('Unlimited',        'postpaid', 2499.00, 50, 99999,99999,30,'Fully unlimited plan');

-- ── Seed: sample customer ─────────────────────────────────────────────────────
INSERT INTO customers (cnic, full_name, email, password, phone, address, city, package_id, account_type, balance, joining_date) VALUES
('42101-1234567-1', 'Ali Hassan', 'ali@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0300-1234567', 'House 12, Block A', 'Karachi', 2, 'prepaid', 500.00, '2024-01-15');
-- Default customer password: password
