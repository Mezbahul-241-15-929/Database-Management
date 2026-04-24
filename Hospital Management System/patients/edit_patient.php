<?php
// Edit Patient Page
$current_page = 'patients';

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hospital_management');

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

$message = '';
$message_type = '';
$patient = null;

// Get patient ID from URL
$patient_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($patient_id > 0) {
    // Fetch patient data
    $sql = "SELECT * FROM patients WHERE id = $patient_id";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $patient = $result->fetch_assoc();
    } else {
        $message = '❌ Patient not found!';
        $message_type = 'error';
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $patient_id > 0) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $blood_type = $conn->real_escape_string($_POST['blood_type']);
    $address = $conn->real_escape_string($_POST['address']);
    $dob = $conn->real_escape_string($_POST['date_of_birth']);
    $medical_history = $conn->real_escape_string($_POST['medical_history']);
    
    // Call stored procedure
    $sql = "CALL UpdatePatient($patient_id, '$name', '$email', '$phone', '$gender', '$blood_type', '$address', '$dob', '$medical_history')";
    
    if ($conn->query($sql) === TRUE) {
        $message = '✅ Patient updated successfully!';
        $message_type = 'success';
        // Refresh patient data
        $result = $conn->query("SELECT * FROM patients WHERE id = $patient_id");
        $patient = $result->fetch_assoc();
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
    <title>Hospital Management System - Edit Patient</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include '../Components/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-title">Edit Patient</div>
            <div class="topbar-date"><?php echo date('l, j F Y'); ?></div>
        </div>

        <!-- Page Content -->
        <div class="content">
            <!-- Form Container -->
            <div class="form-container">
                <div style="margin-bottom: 20px;">
                    <a href="index.php" class="btn-cancel" style="display: inline-block; width: auto; padding: 8px 16px;">← Back to Patients</a>
                </div>

                <?php if ($message): ?>
                    <div class="message <?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <?php if ($patient): ?>
                    <form method="POST">
                        <div class="form-title">Patient Information</div>
                        <div class="form-subtitle">Update patient details</div>

                        <!-- Name and Email -->
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($patient['name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($patient['email']); ?>" required>
                            </div>
                        </div>

                        <!-- Phone and Gender -->
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone *</label>
                                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($patient['phone']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="gender">Gender *</label>
                                <select id="gender" name="gender" required>
                                    <option value="Male" <?php echo $patient['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo $patient['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                                    <option value="Other" <?php echo $patient['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                        </div>

                        <!-- Blood Type and DOB -->
                        <div class="form-row">
                            <div class="form-group">
                                <label for="blood_type">Blood Type</label>
                                <select id="blood_type" name="blood_type">
                                    <option value="">Select Blood Type</option>
                                    <option value="O+" <?php echo $patient['blood_type'] == 'O+' ? 'selected' : ''; ?>>O+</option>
                                    <option value="O-" <?php echo $patient['blood_type'] == 'O-' ? 'selected' : ''; ?>>O-</option>
                                    <option value="A+" <?php echo $patient['blood_type'] == 'A+' ? 'selected' : ''; ?>>A+</option>
                                    <option value="A-" <?php echo $patient['blood_type'] == 'A-' ? 'selected' : ''; ?>>A-</option>
                                    <option value="B+" <?php echo $patient['blood_type'] == 'B+' ? 'selected' : ''; ?>>B+</option>
                                    <option value="B-" <?php echo $patient['blood_type'] == 'B-' ? 'selected' : ''; ?>>B-</option>
                                    <option value="AB+" <?php echo $patient['blood_type'] == 'AB+' ? 'selected' : ''; ?>>AB+</option>
                                    <option value="AB-" <?php echo $patient['blood_type'] == 'AB-' ? 'selected' : ''; ?>>AB-</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="date_of_birth">Date of Birth</label>
                                <input type="date" id="date_of_birth" name="date_of_birth" value="<?php echo htmlspecialchars($patient['date_of_birth']); ?>">
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($patient['address']); ?>">
                        </div>

                        <!-- Medical History -->
                        <div class="form-group">
                            <label for="medical_history">Medical History</label>
                            <textarea id="medical_history" name="medical_history"><?php echo htmlspecialchars($patient['medical_history']); ?></textarea>
                        </div>

                        <!-- Buttons -->
                        <div class="button-group">
                            <button type="submit" class="btn-submit">✓ Update Patient</button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="empty-state" style="padding: 40px; text-align: center;">
                        <div class="empty-state-icon">❌</div>
                        <h2>Patient Not Found</h2>
                        <p>The patient you're looking for doesn't exist.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
