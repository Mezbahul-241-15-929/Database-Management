<?php
// Add Prescription Page
$current_page = 'prescriptions';

// Handle form submission
$message = '';
$message_type = '';

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hospital_management');
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

// Fetch patients and doctors for dropdowns
$patients_result = $conn->query("SELECT id, name FROM patients ORDER BY name");
$doctors_result = $conn->query("SELECT id, name FROM doctors ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $patient_id = (int)$_POST['patient_id'];
    $doctor_id = (int)$_POST['doctor_id'];
    $appointment_id = !empty($_POST['appointment_id']) ? (int)$_POST['appointment_id'] : 'NULL';
    $medicine_name = $conn->real_escape_string($_POST['medicine_name']);
    $dosage = $conn->real_escape_string($_POST['dosage']);
    $frequency = $conn->real_escape_string($_POST['frequency']);
    $duration = $conn->real_escape_string($_POST['duration']);
    $instructions = $conn->real_escape_string($_POST['instructions']);
    $status = $conn->real_escape_string($_POST['status']);
    $prescription_date = $conn->real_escape_string($_POST['prescription_date']);
    
    // Call stored procedure
    $sql = "CALL AddPrescription($patient_id, $doctor_id, $appointment_id, '$medicine_name', '$dosage', '$frequency', '$duration', '$instructions', '$status', '$prescription_date')";
    
    if ($conn->query($sql) === TRUE) {
        $message = '✅ Prescription added successfully!';
        $message_type = 'success';
    } else {
        $message = '❌ Error: ' . $conn->error;
        $message_type = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System - Add Prescription</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include '../Components/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-title">Add New Prescription</div>
            <div class="topbar-date"><?php echo date('l, j F Y'); ?></div>
        </div>

        <!-- Page Content -->
        <div class="content">
            <!-- Form Container -->
            <div class="form-container">
                <div style="margin-bottom: 20px;">
                    <a href="index.php" class="btn-cancel" style="display: inline-block; width: auto; padding: 8px 16px;">← Back to Prescriptions</a>
                </div>

                <?php if ($message): ?>
                    <div class="message <?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-title">Prescription Information</div>
                    <div class="form-subtitle">Fill in all required fields</div>

                    <!-- Patient and Doctor -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="patient_id">Patient *</label>
                            <select id="patient_id" name="patient_id" required>
                                <option value="">Select Patient</option>
                                <?php if ($patients_result): ?>
                                    <?php while ($patient = $patients_result->fetch_assoc()): ?>
                                        <option value="<?php echo $patient['id']; ?>"><?php echo htmlspecialchars($patient['name']); ?></option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="doctor_id">Doctor *</label>
                            <select id="doctor_id" name="doctor_id" required>
                                <option value="">Select Doctor</option>
                                <?php if ($doctors_result): ?>
                                    <?php while ($doctor = $doctors_result->fetch_assoc()): ?>
                                        <option value="<?php echo $doctor['id']; ?>"><?php echo htmlspecialchars($doctor['name']); ?></option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Medicine and Dosage -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="medicine_name">Medicine Name *</label>
                            <input type="text" id="medicine_name" name="medicine_name" required>
                        </div>
                        <div class="form-group">
                            <label for="dosage">Dosage *</label>
                            <input type="text" id="dosage" name="dosage" placeholder="e.g., 500mg" required>
                        </div>
                    </div>

                    <!-- Frequency and Duration -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="frequency">Frequency *</label>
                            <input type="text" id="frequency" name="frequency" placeholder="e.g., Twice daily" required>
                        </div>
                        <div class="form-group">
                            <label for="duration">Duration *</label>
                            <input type="text" id="duration" name="duration" placeholder="e.g., 7 days" required>
                        </div>
                    </div>

                    <!-- Date and Status -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="prescription_date">Prescription Date *</label>
                            <input type="date" id="prescription_date" name="prescription_date" required>
                        </div>
                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select id="status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="Active">Active</option>
                                <option value="Completed">Completed</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                        </div>
                    </div>

                    <!-- Instructions -->
                    <div class="form-group">
                        <label for="instructions">Instructions</label>
                        <textarea id="instructions" name="instructions" placeholder="Special instructions for patient"></textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="button-group">
                        <button type="submit" class="btn-submit">✓ Add Prescription</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
