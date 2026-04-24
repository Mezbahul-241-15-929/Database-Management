<?php
include 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $roll_no = isset($_POST['roll_no']) ? trim($_POST['roll_no']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';

    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($roll_no)) {
        $error = 'Please fill all required fields!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address!';
    } else {
        // Check if email already exists
        $check_email = $conn->prepare("SELECT id FROM students WHERE email = ?");
        $check_email->bind_param("s", $email);
        $check_email->execute();
        $check_email->store_result();

        if ($check_email->num_rows > 0) {
            $error = 'This email is already registered!';
        } else {
            // Insert student
            $stmt = $conn->prepare("INSERT INTO students (name, email, phone, roll_no, address) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $email, $phone, $roll_no, $address);

            if ($stmt->execute()) {
                header("Location: index.php?success=added");
                exit();
            } else {
                $error = 'Error adding student: ' . $conn->error;
            }
            $stmt->close();
        }
        $check_email->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 Student Portal</h1>
            <p>Add New Student</p>
        </header>

        <div class="content">
            <div class="btn-group">
                <a href="index.php" class="btn btn-primary">📋 View All</a>
                <a href="add.php" class="btn btn-success">➕ Add Student</a>
            </div>

            <div class="form-container">
                <h2>Add New Student</h2>

                <?php
                if (!empty($error)) {
                    echo '<div class="error-message">' . htmlspecialchars($error) . '</div>';
                }
                if (!empty($success)) {
                    echo '<div class="success-message">' . htmlspecialchars($success) . '</div>';
                }
                ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" 
                               placeholder="Enter student's full name">
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                               placeholder="Enter student's email">
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required 
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" 
                               placeholder="Enter student's phone number">
                    </div>

                    <div class="form-group">
                        <label for="roll_no">Roll No *</label>
                        <input type="text" id="roll_no" name="roll_no" required 
                               value="<?php echo isset($_POST['roll_no']) ? htmlspecialchars($_POST['roll_no']) : ''; ?>" 
                               placeholder="Enter student's roll number">
                    </div>

                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" placeholder="Enter student's address"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn btn-success">✓ Add Student</button>
                        <a href="index.php" class="btn btn-primary">← Back to List</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>
