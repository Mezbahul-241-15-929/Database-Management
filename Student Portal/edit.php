<?php
include 'db.php';

$error = '';
$success = '';
$student = null;

// Get student ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit();
}

// Fetch student data
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
    header("Location: index.php");
    exit();
}
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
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
        // Check if email already exists (for other students)
        $check_email = $conn->prepare("SELECT id FROM students WHERE email = ? AND id != ?");
        $check_email->bind_param("si", $email, $id);
        $check_email->execute();
        $check_email->store_result();

        if ($check_email->num_rows > 0) {
            $error = 'This email is already registered by another student!';
        } else {
            // Update student
            $stmt = $conn->prepare("UPDATE students SET name = ?, email = ?, phone = ?, roll_no = ?, address = ? WHERE id = ?");
            $stmt->bind_param("sssssi", $name, $email, $phone, $roll_no, $address, $id);

            if ($stmt->execute()) {
                header("Location: index.php?success=updated");
                exit();
            } else {
                $error = 'Error updating student: ' . $conn->error;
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
    <title>Edit Student - Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 Student Portal</h1>
            <p>Edit Student Information</p>
        </header>

        <div class="content">
            <div class="btn-group">
                <a href="index.php" class="btn btn-primary">📋 View All</a>
                <a href="add.php" class="btn btn-success">➕ Add Student</a>
            </div>

            <div class="form-container">
                <h2>Edit Student Information</h2>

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
                               value="<?php echo htmlspecialchars($student['name']); ?>" 
                               placeholder="Enter student's full name">
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required 
                               value="<?php echo htmlspecialchars($student['email']); ?>" 
                               placeholder="Enter student's email">
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required 
                               value="<?php echo htmlspecialchars($student['phone']); ?>" 
                               placeholder="Enter student's phone number">
                    </div>

                    <div class="form-group">
                        <label for="roll_no">Roll No *</label>
                        <input type="text" id="roll_no" name="roll_no" required 
                               value="<?php echo htmlspecialchars($student['roll_no']); ?>" 
                               placeholder="Enter student's roll number">
                    </div>

                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" placeholder="Enter student's address"><?php echo htmlspecialchars($student['address']); ?></textarea>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn btn-success">✓ Update Student</button>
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
