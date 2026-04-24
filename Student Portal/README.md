# Student Portal - Setup Guide

## Project Structure
```
student-portal/
├── db.php           # Database connection file
├── index.php        # View all students
├── add.php          # Add new student
├── edit.php         # Edit student details
├── delete.php       # Delete student
├── style.css        # CSS styling
├── database.sql     # SQL database setup
└── README.md        # This file
```

## Prerequisites
- PHP 7.0 or higher
- MySQL/MariaDB
- Web Server (Apache, Nginx, etc.)
- Local development environment (XAMPP, WAMP, LAMP)

## Setup Instructions

### 1. Database Setup
- Open phpMyAdmin or MySQL command line
- Run the SQL queries from `database.sql` file
- Or execute the following commands:

```sql
CREATE DATABASE IF NOT EXISTS student_portal;
USE student_portal;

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
```

### 2. Configure Database Connection
- Open `db.php`
- Update the following variables with your database credentials:
  - `$host` - Database host (default: localhost)
  - `$username` - MySQL username (default: root)
  - `$password` - MySQL password (default: empty)
  - `$database` - Database name (default: student_portal)

### 3. Place Files in Web Server
- Copy all files to your web server's root directory
- For XAMPP: `C:\xampp\htdocs\student-portal\`
- For WAMP: `C:\wamp\www\student-portal\`
- For LAMP: `/var/www/html/student-portal/`

### 4. Access the Application
- Open your browser
- Navigate to: `http://localhost/student-portal/index.php`

## Features

### 1. View All Students
- Display all registered students in a table format
- Shows: ID, Name, Email, Phone, Roll No
- Edit and Delete options for each student

### 2. Add Student
- Form to add new student with fields:
  - Full Name (required)
  - Email (required, unique)
  - Phone Number (required)
  - Roll No (required, unique)
  - Address (optional)
- Input validation and error handling

### 3. Edit Student
- Update student information
- Validation to prevent duplicate emails
- Pre-filled form with existing data

### 4. Delete Student
- Confirmation dialog before deletion
- Immediate removal from database
- Success message after deletion

## File Descriptions

### db.php
- Establishes MySQL connection
- Sets character set to UTF-8
- Includes database credentials

### index.php
- Main page displaying all students
- Fetches data from database
- Navigation buttons to add students
- Edit and delete links for each student

### add.php
- Student addition form
- Validates input data
- Checks for duplicate emails
- Redirects to index.php on success

### edit.php
- Student editing form
- Pre-populates form with existing data
- Updates database on submission
- Validates unique email constraint

### delete.php
- Handles student deletion
- Confirms record existence before deletion
- Redirects to index.php after deletion

### style.css
- Modern gradient background
- Responsive design
- Professional styling
- Mobile-friendly layout
- Hover effects and transitions

## Troubleshooting

### Connection Failed Error
- Check if MySQL is running
- Verify database credentials in `db.php`
- Ensure database exists

### Email Already Registered
- The email is unique in the system
- Use a different email address

### 404 Error
- Ensure all files are in the correct directory
- Check web server configuration
- Verify file names are spelled correctly

## Security Notes
- The application uses prepared statements to prevent SQL injection
- Input is sanitized with htmlspecialchars()
- Email validation is performed
- UNIQUE constraints prevent duplicate entries

## Future Enhancements
- User authentication system
- Pagination for large number of students
- Search and filter functionality
- Export to CSV/PDF
- User roles and permissions
- File upload for student photos
- Email notifications
- Dashboard with statistics

## License
This project is open-source and free to use.
