# XAMPP Setup Guide for Student Portal

## Step 1: Download and Install XAMPP

### Windows Installation:
1. Download XAMPP from: https://www.apachefriends.org/
2. Choose the latest version (with PHP 8.x recommended)
3. Run the installer (.exe file)
4. Follow the installation wizard
5. Install to default location: `C:\xampp`
6. Select Apache, MySQL, and PHP during installation

### After Installation:
- XAMPP Control Panel will appear
- You should see Apache and MySQL options

---

## Step 2: Start XAMPP Services

### Method 1: Using XAMPP Control Panel (GUI)
1. Open XAMPP Control Panel (Start > Search "XAMPP Control Panel")
2. You'll see the Control Panel with various modules
3. Click **"Start"** button next to:
   - **Apache** (for web server)
   - **MySQL** (for database)
4. Both should show "Running" status in green

### Method 2: Using Command Prompt (CMD)
```bash
# Start Apache
cd C:\xampp\apache\bin
apache_start.bat

# Start MySQL (in another CMD window)
cd C:\xampp\mysql\bin
mysqld.exe
```

**Status Check:**
- Green highlight = Service is running ✓
- Red highlight = Service is not running ✗

---

## Step 3: Copy Project Files to XAMPP

### Locate htdocs folder:
```
C:\xampp\htdocs\
```

### Copy your Student Portal project:
1. Navigate to: `C:\xampp\htdocs\`
2. Create a new folder: `student-portal`
3. Copy all your project files into this folder:
   - db.php
   - index.php
   - add.php
   - edit.php
   - delete.php
   - style.css
   - database.sql
   - README.md

**Your folder structure should look like:**
```
C:\xampp\htdocs\student-portal\
├── db.php
├── index.php
├── add.php
├── edit.php
├── delete.php
├── style.css
├── database.sql
└── README.md
```

---

## Step 4: Create Database and Tables

### Method 1: Using phpMyAdmin (Recommended - Easy)
1. Open your browser
2. Go to: `http://localhost/phpmyadmin`
3. You should see phpMyAdmin dashboard
4. Click on "SQL" tab at the top
5. Paste the entire content from `database.sql` file
6. Click "Go" or press Ctrl+Enter
7. Database and table will be created automatically ✓

### Method 2: Using MySQL Command Line
1. Open Command Prompt (CMD)
2. Navigate to MySQL bin folder:
   ```bash
   cd C:\xampp\mysql\bin
   ```
3. Login to MySQL:
   ```bash
   mysql -u root -p
   ```
   (Press Enter if no password - default is empty)
4. Copy and paste all commands from `database.sql` and press Enter

### Verify Database Creation:
- In phpMyAdmin, refresh the page
- You should see `student_portal` database in the left sidebar
- Click on it and verify `students` table exists

---

## Step 5: Configure Database Connection (if needed)

### Check db.php file:
```php
$host = 'localhost';      // ✓ Correct for XAMPP
$username = 'root';       // ✓ Default for XAMPP
$password = '';           // ✓ Empty password (default)
$database = 'student_portal';  // ✓ Must match created database
```

If everything is default, no changes needed! ✓

---

## Step 6: Run the Application

### Open your browser and go to:
```
http://localhost/student-portal/index.php
```

**You should see:**
- Student Portal header
- "View All Students" table (may be empty initially)
- "Add Student" button
- Navigation menu

---

## Step 7: Test All Features

### 1. **Add a Student:**
   - Click "➕ Add Student" button
   - Fill in the form:
     - Name: John Doe
     - Email: john@example.com
     - Phone: 9876543210
     - Roll No: 001
     - Address: 123 Main Street
   - Click "✓ Add Student"
   - Success message should appear ✓

### 2. **View Students:**
   - Click "📋 View All"
   - You should see your added student in the table

### 3. **Edit Student:**
   - Click "✎ Edit" button next to any student
   - Modify the information
   - Click "✓ Update Student"
   - Changes should be saved ✓

### 4. **Delete Student:**
   - Click "🗑 Delete" button
   - Confirm deletion in the popup
   - Student should be removed ✓

---

## Quick Reference - Common URLs

| Page | URL |
|------|-----|
| Student List | http://localhost/student-portal/index.php |
| Add Student | http://localhost/student-portal/add.php |
| phpMyAdmin | http://localhost/phpmyadmin |
| XAMPP Dashboard | http://localhost |

---

## Troubleshooting

### ❌ Problem: "Connection refused"
**Solution:**
- Make sure MySQL is running in XAMPP Control Panel
- MySQL status should be GREEN
- Try restarting MySQL

### ❌ Problem: "Access denied for user 'root'"
**Solution:**
- Check db.php password field
- For XAMPP default: password should be empty `''`
- Not `'root'` or any other value

### ❌ Problem: "Database not found"
**Solution:**
1. Go to http://localhost/phpmyadmin
2. Run the SQL commands from database.sql
3. Verify database is created in left sidebar

### ❌ Problem: "404 Page not found"
**Solution:**
- Verify folder is in: `C:\xampp\htdocs\student-portal\`
- Check all file names are correct (case-sensitive on some systems)
- Restart Apache service

### ❌ Problem: "Table 'student_portal.students' doesn't exist"
**Solution:**
- Go to phpMyAdmin → http://localhost/phpmyadmin
- Select `student_portal` database
- Click SQL tab
- Paste CREATE TABLE command from database.sql
- Click Go

### ❌ Problem: Apache won't start
**Solution:**
- Close any other applications using port 80
- Try: Control Panel > XAMPP > Stop All > Start All
- Or restart your computer

---

## How to Stop Services

### Method 1: XAMPP Control Panel
- Click "Stop" button next to Apache and MySQL

### Method 2: Command Line
```bash
# Stop Apache
cd C:\xampp\apache\bin
apache_stop.bat

# Stop MySQL
taskkill /IM mysqld.exe /F
```

---

## Additional Tips

✅ **Bookmark these URLs:**
- phpMyAdmin: http://localhost/phpmyadmin
- Student Portal: http://localhost/student-portal/

✅ **Keep XAMPP running** whenever you want to use the application

✅ **Always start services** before accessing the application

✅ **Backup your data** regularly by exporting the database

✅ **Use Firefox or Chrome** for best compatibility

---

## File Permissions Issues (if any)

If you get permission errors:
1. Right-click `student-portal` folder
2. Properties > Security > Edit
3. Select your username
4. Check "Full Control"
5. Click Apply > OK

---

## Sample Data

The database.sql file includes 3 sample students:
1. John Doe - john@example.com
2. Jane Smith - jane@example.com
3. Michael Johnson - michael@example.com

You can delete these and add your own students through the Add Student form.

---

## Next Steps

Once everything is working:
1. Explore all CRUD operations
2. Test form validation
3. Check database changes in phpMyAdmin
4. Experiment with adding/editing/deleting records

**You're all set! Enjoy using the Student Portal! 🎓**
