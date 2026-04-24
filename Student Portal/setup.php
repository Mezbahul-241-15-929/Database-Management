<?php
// Database Configuration - Connection without database name
$host = 'localhost';
$username = 'root';
$password = '';

// Create connection without selecting database
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$createDB = "CREATE DATABASE IF NOT EXISTS student_portal";
if ($conn->query($createDB) === TRUE) {
    echo "✓ Database 'student_portal' created successfully!<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
    exit;
}

// Select the database
$conn->select_db("student_portal");

// Create students table
$createTable = "CREATE TABLE IF NOT EXISTS students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    roll_no VARCHAR(20) NOT NULL UNIQUE,
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($createTable) === TRUE) {
    echo "✓ Table 'students' created successfully!<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
    exit;
}

// Insert sample data
$sampleData = "INSERT INTO students (name, email, phone, roll_no, address) VALUES
('John Doe', 'john@example.com', '1234567890', 'R001', '123 Main Street'),
('Jane Smith', 'jane@example.com', '0987654321', 'R002', '456 Oak Avenue'),
('Michael Johnson', 'michael@example.com', '5555551234', 'R003', '789 Pine Road')";

if ($conn->query($sampleData) === TRUE) {
    echo "✓ Sample data inserted successfully!<br>";
} else {
    echo "Note: Sample data not inserted (may already exist): " . $conn->error . "<br>";
}

$conn->close();

echo "<br><strong>✓ Database setup complete!</strong><br>";
echo "Click <a href='index.php'>here</a> to go to the Student Portal.";
?>
