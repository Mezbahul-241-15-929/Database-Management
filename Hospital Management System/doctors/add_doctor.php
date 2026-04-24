<?php
// Add Doctor Page
$current_page = 'doctors';

// Handle form submission
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Database connection
    $conn = new mysqli('localhost', 'root', '', 'hospital_management');
    
    if ($conn->connect_error) {
        $message = 'Database connection failed: ' . $conn->connect_error;
        $message_type = 'error';
    } else {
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
        $sql = "CALL AddDoctor('$name', '$email', '$phone', '$specialization', '$qualification', $experience, '$license_number', '$status')";
        
        if ($conn->query($sql) === TRUE) {
            $message = '✅ Doctor added successfully!';
            $message_type = 'success';
        } else {
            $message = '❌ Error: ' . $conn->error;
            $message_type = 'error';
        }
        
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System - Add Doctor</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include '../Components/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-title">Add New Doctor</div>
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
                    <div class="form-subtitle">Fill in all required fields</div>

                    <!-- Name and Email -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                    </div>

                    <!-- Phone and Specialization -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone *</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                        <div class="form-group">
                            <label for="specialization">Specialization *</label>
                            <input type="text" id="specialization" name="specialization" required>
                        </div>
                    </div>

                    <!-- Qualification and Experience -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="qualification">Qualification</label>
                            <input type="text" id="qualification" name="qualification">
                        </div>
                        <div class="form-group">
                            <label for="experience">Experience (Years)</label>
                            <input type="number" id="experience" name="experience" min="0">
                        </div>
                    </div>

                    <!-- License and Status -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="license_number">License Number</label>
                            <input type="text" id="license_number" name="license_number">
                        </div>
                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select id="status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="button-group">
                        <button type="submit" class="btn-submit">✓ Add Doctor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
