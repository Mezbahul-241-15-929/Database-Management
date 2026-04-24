-- Create Database
CREATE DATABASE IF NOT EXISTS student_portal;
USE student_portal;

-- Create Students Table
CREATE TABLE IF NOT EXISTS students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    roll_no VARCHAR(20) NOT NULL UNIQUE,
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample data (optional)
INSERT INTO students (name, email, phone, roll_no, address) VALUES
('John Doe', 'john@example.com', '1234567890', 'R001', '123 Main Street'),
('Jane Smith', 'jane@example.com', '0987654321', 'R002', '456 Oak Avenue'),
('Michael Johnson', 'michael@example.com', '5555551234', 'R003', '789 Pine Road');
