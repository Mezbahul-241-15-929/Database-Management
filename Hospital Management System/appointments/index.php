<?php
// Appointments Management Page
$current_page = 'appointments';

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
    $conn = new mysqli('localhost', 'root', '', 'hospital_management');
    if (!$conn->connect_error) {
        $delete_id = (int)$_POST['delete_id'];
        
        // Call DeleteAppointment stored procedure
        $sql = "CALL DeleteAppointment($delete_id)";

        if ($conn->query($sql) === TRUE) {
            // Successfully deleted using procedure
        } else {
            // Error in procedure
        }
        $conn->close();
        // Refresh page after delete
        header('Location: index.php');
        exit;
    }
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hospital_management');

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

// SQL Query to fetch all appointments
$sql = "SELECT a.id, a.patient_id, a.doctor_id, a.appointment_date, a.appointment_time, a.status, a.notes, pt.name as patient_name, d.name as doctor_name FROM appointments a JOIN patients pt ON a.patient_id = pt.id JOIN doctors d ON a.doctor_id = d.id ORDER BY a.id ASC";
$result = $conn->query($sql);

// Get total count
$appointments = [];
$total_appointments = 0;

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
        $total_appointments++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System - Appointments</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include '../Components/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-title">Manage patient appointments</div>
            <div class="topbar-date"><?php echo date('l, j F Y'); ?></div>
        </div>

        <!-- Page Content -->
        <div class="content">
            <!-- Stats -->
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-label">Total Appointments</div>
                    <div class="stat-value"><?php echo $total_appointments; ?></div>
                </div>
            </div>

            <!-- Appointments Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2>Appointment List</h2>
                    <a href="add_appointment.php" class="btn-add">+ Add Appointment</a>
                </div>

                <?php if ($total_appointments > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Notes</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $serial = 1; foreach ($appointments as $appointment): ?>
                                <tr>
                                    <td><?php echo $serial++; ?></td>
                                    <td><?php echo htmlspecialchars($appointment['patient_name']); ?></td>
                                    <td><?php echo htmlspecialchars($appointment['doctor_name']); ?></td>
                                    <td><?php echo $appointment['appointment_date']; ?></td>
                                    <td><?php echo $appointment['appointment_time']; ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo strtolower($appointment['status']); ?>">
                                            <?php echo $appointment['status']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars(substr($appointment['notes'], 0, 30)); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit_appointment.php?id=<?php echo $appointment['id']; ?>" class="btn-edit">Edit</a>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="delete_id" value="<?php echo $appointment['id']; ?>">
                                                <button type="submit" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <!-- Empty State -->
                    <div class="empty-state" style="padding: 40px; text-align: center;">
                        <div class="empty-state-icon">📅</div>
                        <h2>No Appointments Found</h2>
                        <p>Database not initialized yet. Please run setup first.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
