-- Create database
CREATE DATABASE IF NOT EXISTS psmza_inventory;
USE psmza_inventory;

-- Users table
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inventory table (7 fields)
CREATE TABLE inventory (
    inventory_id INT AUTO_INCREMENT PRIMARY KEY,
    item_code VARCHAR(50) NOT NULL UNIQUE,
    item_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    unit_price DECIMAL(10,2) NOT NULL,
    location VARCHAR(100) NOT NULL,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Add admin user (password: admin123)
INSERT INTO users (username, password, full_name) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');

-- Add sample data
INSERT INTO inventory (item_code, item_name, category, quantity, unit_price, location) VALUES
('ITM001', 'Desktop Computer', 'Electronics', 15, 2500.00, 'IT Department'),
('ITM002', 'Office Chair', 'Furniture', 50, 350.00, 'Storage Room A'),
('ITM003', 'Printer HP LaserJet', 'Electronics', 8, 1200.00, 'IT Department'),
('ITM004', 'Whiteboard', 'Office Supplies', 20, 150.00, 'Storage Room B'),
('ITM005', 'Projector', 'Electronics', 5, 3500.00, 'Meeting Room');
