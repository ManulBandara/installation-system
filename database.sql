-- Installation Sheet Management System
-- Database: installation_db

CREATE DATABASE IF NOT EXISTS installation_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE installation_db;

-- Admin Users Table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(200) NOT NULL,
    role ENUM('superadmin', 'admin', 'viewer') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Installation Records Table
CREATE TABLE IF NOT EXISTS installations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    invoice_no VARCHAR(50) NOT NULL,
    customer VARCHAR(200) NOT NULL,
    description VARCHAR(500),
    location VARCHAR(300),
    area_sqft DECIMAL(10,2),
    tiles_mosaics VARCHAR(200),
    qty INT,
    grout VARCHAR(200),
    installation_crew VARCHAR(200),
    installation_date DATE,
    completion_date DATE,
    sales_person VARCHAR(200),
    payment_status ENUM('fullypaid','partialpaid','pending','unpaid') DEFAULT 'pending',
    checkbox_status ENUM('Done','Pending','InProgress') DEFAULT 'Pending',
    remark TEXT,
    invoice_received TINYINT(1) DEFAULT 0,
    payment_receipt_received TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin
INSERT INTO admin_users (username, password, full_name, role) VALUES
('admin', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'superadmin');
-- Default password: 'password'

-- Insert sample data
INSERT INTO installations (invoice_no, customer, description, location, area_sqft, tiles_mosaics, qty, grout, installation_crew, installation_date, completion_date, sales_person, payment_status, checkbox_status, remark, invoice_received, payment_receipt_received) VALUES
('2025-07-27', 'Mr. D.I. Fernando', 'Mosaics laying', 'Keliniya', 15, 'R15030', 16, NULL, 'Udaya', '2025-08-04', NULL, 'Mr. Errol', 'fullypaid', 'Done', NULL, 0, 0),
('2025-07-30', 'Mr. Sujeewa', 'Mosaics laying', 'Ethul kotte', NULL, 'CWP0019T', 48, NULL, 'Udaya', '2025-08-02', NULL, 'Mr. Shaajith', 'fullypaid', 'Done', NULL, 0, 0),
('2025-07-31', 'Mr. Rishen', 'Rectification', 'Royal pool', NULL, NULL, NULL, NULL, 'Udaya', '2025-08-01', NULL, 'Mr. Fayaz', 'fullypaid', 'Done', NULL, 0, 0),
('2025-07-31', 'Mr. Rishen', 'Rectification', 'Royal pool', NULL, NULL, NULL, NULL, 'Udaya', '2025-08-05', NULL, 'Mr. Fayaz', 'fullypaid', 'Done', NULL, 0, 0),
('2025-08-06', 'Mr. Kapila', 'Mosaics laying', 'Koswatta', 256, NULL, NULL, NULL, 'Udaya', '2025-08-09', '2025-08-11', 'Mr. Aswan', 'fullypaid', 'Done', 'balance work also done 2025/08/16 & 2025/08/18', 0, 0),
('2025-08-06', 'Mr. Ravindra', 'Mosaic laying', 'Jambugasmulla', 24.81, 'WYNN BLUE(150*300)', 60, NULL, 'Udaya', '2025-08-12', NULL, 'Mr. Safree', 'fullypaid', 'Done', NULL, 0, 0),
('2025-08-12', 'Mr. Rishen', 'Balance tile work at bathroom', 'Royal', NULL, NULL, NULL, NULL, 'Udaya', '2025-08-13', NULL, 'Mr. Fayaz', 'fullypaid', 'Done', NULL, 0, 0),
('2025-08-14', 'Westgate International', 'Mosaic laying', 'Dehiwala', 28, 'BHFH01028 (150*73)', 230, NULL, 'Udaya', '2025-08-15', NULL, 'Mr. Safree', 'fullypaid', 'Done', NULL, 0, 0);
