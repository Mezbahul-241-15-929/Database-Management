<?php
// Patients Management Page
$current_page = 'patients';

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
    $conn = new mysqli('localhost', 'root', '', 'hospital_management');
    if (!$conn->connect_error) {
        $delete_id = (int)$_POST['delete_id'];
        
        // Call DeletePatient stored procedure
        $sql = "CALL DeletePatient($delete_id)";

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

// SQL Query to fetch all patients
$sql = "SELECT id, name, email, phone, gender, blood_type, medical_history, created_at FROM patients ORDER BY id ASC";
$result = $conn->query($sql);

// Get total count
$patients = [];
$total_patients = 0;

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $patients[] = $row;
        $total_patients++;
    }
}
?>
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System - Patients</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include '../Components/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-title">Manage hospital patients</div>
            <div class="topbar-date"><?php echo date('l, j F Y'); ?></div>
        </div>

        <!-- Page Content -->
        <div class="content">
            <!-- Stats -->
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-label">Total Patients</div>
                    <div class="stat-value"><?php echo $total_patients; ?></div>
                </div>
            </div>

            <!-- Patients Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2>Patient List</h2>
                    <a href="add_patient.php" class="btn-add">+ Add Patient</a>
                </div>

                <?php if ($total_patients > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Gender</th>
                                <th>Blood Type</th>
                                <th>Medical History</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $serial = 1; foreach ($patients as $patient): ?>
                                <tr>
                                    <td><?php echo $serial++; ?></td>
                                    <td><?php echo htmlspecialchars($patient['name']); ?></td>
                                    <td><?php echo htmlspecialchars($patient['email']); ?></td>
                                    <td><?php echo htmlspecialchars($patient['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($patient['gender']); ?></td>
                                    <td><?php echo htmlspecialchars($patient['blood_type']); ?></td>
                                    <td><?php echo htmlspecialchars($patient['medical_history']); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit_patient.php?id=<?php echo $patient['id']; ?>" class="btn-edit">Edit</a>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="delete_id" value="<?php echo $patient['id']; ?>">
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
                        <div class="empty-state-icon">👥</div>
                        <h2>No Patients Found</h2>
                        <p>Database not initialized yet. Please run setup first.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>

<?php ?>
