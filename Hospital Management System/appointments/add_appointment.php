<?php
// Add Appointment Page
$current_page = 'appointments';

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
    $appointment_date = $conn->real_escape_string($_POST['appointment_date']);
    $appointment_time = $conn->real_escape_string($_POST['appointment_time']);
    $status = $conn->real_escape_string($_POST['status']);
    $notes = $conn->real_escape_string($_POST['notes']);
    
    // Call stored procedure
    $sql = "CALL AddAppointment($patient_id, $doctor_id, '$appointment_date', '$appointment_time', '$status', '$notes')";
    
    if ($conn->query($sql) === TRUE) {
        $message = '✅ Appointment added successfully!';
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
    <title>Hospital Management System - Add Appointment</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include '../Components/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-title">Add New Appointment</div>
            <div class="topbar-date"><?php echo date('l, j F Y'); ?></div>
        </div>

        <!-- Page Content -->
        <div class="content">
            <!-- Form Container -->
            <div class="form-container">
                <div style="margin-bottom: 20px;">
                    <a href="index.php" class="btn-cancel" style="display: inline-block; width: auto; padding: 8px 16px;">← Back to Appointments</a>
                </div>

                <?php if ($message): ?>
                    <div class="message <?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-title">Appointment Information</div>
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

                    <!-- Date and Time -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="appointment_date">Appointment Date *</label>
                            <input type="date" id="appointment_date" name="appointment_date" required>
                        </div>
                        <div class="form-group">
                            <label for="appointment_time">Appointment Time *</label>
                            <input type="time" id="appointment_time" name="appointment_time" required>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select id="status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="Scheduled">Scheduled</option>
                                <option value="Completed">Completed</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes"></textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="button-group">
                        <button type="submit" class="btn-submit">✓ Add Appointment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
