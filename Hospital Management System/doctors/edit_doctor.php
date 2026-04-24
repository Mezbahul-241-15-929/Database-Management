<?php
// Edit Doctor Page
$current_page = 'doctors';

// Get doctor ID from URL
$doctor_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hospital_management');

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

// Fetch doctor data
$doctor = null;
$sql = "SELECT * FROM doctors WHERE id = $doctor_id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $doctor = $result->fetch_assoc();
} else {
    die('Doctor not found!');
}

// Handle form submission
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $specialization = $conn->real_escape_string($_POST['specialization']);
    $qualification = $conn->real_escape_string($_POST['qualification']);
    $experience = (int)$_POST['experience'];
    $license_number = $conn->real_escape_string($_POST['license_number']);
    $status = $conn->real_escape_string($_POST['status']);
    
    // Call stored procedure
    $sql = "CALL UpdateDoctor($doctor_id, '$name', '$email', '$phone', '$specialization', '$qualification', $experience, '$license_number', '$status')";
    
    if ($conn->query($sql) === TRUE) {
        $message = '✅ Doctor updated successfully!';
        $message_type = 'success';
        // Refresh doctor data
        $sql = "SELECT * FROM doctors WHERE id = $doctor_id";
        $result = $conn->query($sql);
        $doctor = $result->fetch_assoc();
    } else {
        $message = '❌ Error: ' . $conn->error;
        $message_type = 'error';
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System - Edit Doctor</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include '../Components/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-title">Edit Doctor</div>
            <div class="topbar-date"><?php echo date('l, j F Y'); ?></div>
        </div>

        <!-- Page Content -->
        <div class="content">
            <!-- Form Container -->
            <div class="form-container">
                <div style="margin-bottom: 20px;">
                    <a href="index.php" class="btn-cancel" style="display: inline-block; width: auto; padding: 8px 16px;">← Back to Doctors</a>
                </div>

                <?php if ($message): ?>
                    <div class="message <?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-title">Doctor Information</div>
                    <div class="form-subtitle">Edit doctor details</div>

                    <!-- Name and Email -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($doctor['name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($doctor['email']); ?>" required>
                        </div>
                    </div>

                    <!-- Phone and Specialization -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone *</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($doctor['phone']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="specialization">Specialization *</label>
                            <input type="text" id="specialization" name="specialization" value="<?php echo htmlspecialchars($doctor['specialization']); ?>" required>
                        </div>
                    </div>

                    <!-- Qualification and Experience -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="qualification">Qualification</label>
                            <input type="text" id="qualification" name="qualification" value="<?php echo htmlspecialchars($doctor['qualification']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="experience">Experience (Years)</label>
                            <input type="number" id="experience" name="experience" value="<?php echo $doctor['experience']; ?>" min="0">
                        </div>
                    </div>

                    <!-- License and Status -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="license_number">License Number</label>
                            <input type="text" id="license_number" name="license_number" value="<?php echo htmlspecialchars($doctor['license_number']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select id="status" name="status" required>
                                <option value="Active" <?php echo ($doctor['status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
                                <option value="Inactive" <?php echo ($doctor['status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="button-group">
                        <button type="submit" class="btn-submit">✓ Update Doctor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
