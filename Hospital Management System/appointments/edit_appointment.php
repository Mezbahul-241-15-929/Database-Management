<?php
// Edit Appointment Page
$current_page = 'appointments';

// Get appointment ID from URL
$appointment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hospital_management');

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

// Fetch appointment data
$appointment = null;
$sql = "SELECT * FROM appointments WHERE id = $appointment_id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $appointment = $result->fetch_assoc();
} else {
    die('Appointment not found!');
}

// Fetch patients and doctors for dropdowns (before form processing)
$patients_result = $conn->query("SELECT id, name FROM patients ORDER BY name");
$patients_data = [];
if ($patients_result) {
    while ($row = $patients_result->fetch_assoc()) {
        $patients_data[] = $row;
    }
}

$doctors_result = $conn->query("SELECT id, name FROM doctors ORDER BY name");
$doctors_data = [];
if ($doctors_result) {
    while ($row = $doctors_result->fetch_assoc()) {
        $doctors_data[] = $row;
    }
}

// Handle form submission
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $patient_id = (int)$_POST['patient_id'];
    $doctor_id = (int)$_POST['doctor_id'];
    $appointment_date = $conn->real_escape_string($_POST['appointment_date']);
    $appointment_time = $conn->real_escape_string($_POST['appointment_time']);
    $status = $conn->real_escape_string($_POST['status']);
    $notes = $conn->real_escape_string($_POST['notes']);
    
    // Call stored procedure
    $sql = "CALL UpdateAppointment($appointment_id, $patient_id, $doctor_id, '$appointment_date', '$appointment_time', '$status', '$notes')";
    
    if ($conn->query($sql) === TRUE) {
        $message = '✅ Appointment updated successfully!';
        $message_type = 'success';
        // Refresh appointment data
        $sql = "SELECT * FROM appointments WHERE id = $appointment_id";
        $result = $conn->query($sql);
        $appointment = $result->fetch_assoc();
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
    <title>Hospital Management System - Edit Appointment</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include '../Components/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-title">Edit Appointment</div>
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
                    <div class="form-subtitle">Edit appointment details</div>

                    <!-- Patient and Doctor -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="patient_id">Patient *</label>
                            <select id="patient_id" name="patient_id" required>
                                <option value="">Select Patient</option>
                                <?php 
                                foreach ($patients_data as $patient): 
                                ?>
                                    <option value="<?php echo $patient['id']; ?>" <?php echo ($patient['id'] == $appointment['patient_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($patient['name']); ?>
                                    </option>
                                <?php 
                                endforeach;
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="doctor_id">Doctor *</label>
                            <select id="doctor_id" name="doctor_id" required>
                                <option value="">Select Doctor</option>
                                <?php 
                                foreach ($doctors_data as $doctor): 
                                ?>
                                    <option value="<?php echo $doctor['id']; ?>" <?php echo ($doctor['id'] == $appointment['doctor_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($doctor['name']); ?>
                                    </option>
                                <?php 
                                endforeach;
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- Date and Time -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="appointment_date">Appointment Date *</label>
                            <input type="date" id="appointment_date" name="appointment_date" value="<?php echo $appointment['appointment_date']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="appointment_time">Appointment Time *</label>
                            <input type="time" id="appointment_time" name="appointment_time" value="<?php echo $appointment['appointment_time']; ?>" required>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select id="status" name="status" required>
                                <option value="Scheduled" <?php echo ($appointment['status'] == 'Scheduled') ? 'selected' : ''; ?>>Scheduled</option>
                                <option value="Completed" <?php echo ($appointment['status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                                <option value="Cancelled" <?php echo ($appointment['status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes"><?php echo htmlspecialchars($appointment['notes']); ?></textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="button-group">
                        <button type="submit" class="btn-submit">✓ Update Appointment</button>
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
