<?php
// Prescriptions Management Page
$current_page = 'prescriptions';

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
    $conn = new mysqli('localhost', 'root', '', 'hospital_management');
    if (!$conn->connect_error) {
        $delete_id = (int)$_POST['delete_id'];
        
        // Call DeletePrescription stored procedure
        $sql = "CALL DeletePrescription($delete_id)";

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

// SQL Query to fetch all prescriptions
$sql = "SELECT p.id, p.medicine_name, p.dosage, p.frequency, p.duration, p.status, p.prescription_date, pt.name as patient_name, d.name as doctor_name FROM prescriptions p LEFT JOIN patients pt ON p.patient_id = pt.id LEFT JOIN doctors d ON p.doctor_id = d.id ORDER BY p.id ASC";
$result = $conn->query($sql);

// Get total count
$prescriptions = [];
$total_prescriptions = 0;

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $prescriptions[] = $row;
        $total_prescriptions++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System - Prescriptions</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include '../Components/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-title">Manage patient prescriptions</div>
            <div class="topbar-date"><?php echo date('l, j F Y'); ?></div>
        </div>

        <!-- Page Content -->
        <div class="content">
            <!-- Stats -->
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-label">Total Prescriptions</div>
                    <div class="stat-value"><?php echo $total_prescriptions; ?></div>
                </div>
            </div>

            <!-- Prescriptions Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2>Prescription List</h2>
                    <a href="add_prescription.php" class="btn-add">+ Add Prescription</a>
                </div>

                <?php if ($total_prescriptions > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Medicine</th>
                                <th>Dosage</th>
                                <th>Frequency</th>
                                <th>Duration</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $serial = 1; foreach ($prescriptions as $prescription): ?>
                                <tr>
                                    <td><?php echo $serial++; ?></td>
                                    <td><?php echo htmlspecialchars($prescription['patient_name']); ?></td>
                                    <td><?php echo htmlspecialchars($prescription['doctor_name']); ?></td>
                                    <td><?php echo htmlspecialchars($prescription['medicine_name']); ?></td>
                                    <td><?php echo htmlspecialchars($prescription['dosage']); ?></td>
                                    <td><?php echo htmlspecialchars($prescription['frequency']); ?></td>
                                    <td><?php echo htmlspecialchars($prescription['duration']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo strtolower($prescription['status']); ?>">
                                            <?php echo $prescription['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit_prescription.php?id=<?php echo $prescription['id']; ?>" class="btn-edit">Edit</a>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="delete_id" value="<?php echo $prescription['id']; ?>">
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
                        <div class="empty-state-icon">💊</div>
                        <h2>No Prescriptions Found</h2>
                        <p>Database not initialized yet. Please run setup first.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
