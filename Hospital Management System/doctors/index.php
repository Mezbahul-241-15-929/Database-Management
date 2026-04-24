<?php
// Doctors Management Page
$current_page = 'doctors';

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
    $conn = new mysqli('localhost', 'root', '', 'hospital_management');
    if (!$conn->connect_error) {
        $delete_id = (int)$_POST['delete_id'];
        
        // Call DeleteDoctor stored procedure
        $sql = "CALL DeleteDoctor($delete_id)";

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

// SQL Query to fetch all doctors
$sql = "SELECT id, name, email, phone, specialization, qualification, experience, license_number, status, created_at FROM doctors ORDER BY id ASC";
$result = $conn->query($sql);

// Get total count
$doctors = [];
$total_doctors = 0;

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $doctors[] = $row;
        $total_doctors++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System - Doctors</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include '../Components/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-title">Manage hospital doctors</div>
            <div class="topbar-date"><?php echo date('l, j F Y'); ?></div>
        </div>

        <!-- Page Content -->
        <div class="content">
            <!-- Stats -->
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-label">Total Doctors</div>
                    <div class="stat-value"><?php echo $total_doctors; ?></div>
                </div>
            </div>

            <!-- Doctors Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2>Doctor List</h2>
                    <a href="add_doctor.php" class="btn-add">+ Add Doctor</a>
                </div>

                <?php if ($total_doctors > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Specialization</th>
                                <th>Experience</th>
                                <th>License</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $serial = 1; foreach ($doctors as $doctor): ?>
                                <tr>
                                    <td><?php echo $serial++; ?></td>
                                    <td><?php echo htmlspecialchars($doctor['name']); ?></td>
                                    <td><?php echo htmlspecialchars($doctor['email']); ?></td>
                                    <td><?php echo htmlspecialchars($doctor['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($doctor['specialization']); ?></td>
                                    <td><?php echo htmlspecialchars($doctor['experience']); ?> years</td>
                                    <td><?php echo htmlspecialchars($doctor['license_number']); ?></td>
                                    <td>
                                        <span class="badge <?php echo ($doctor['status'] == 'Active') ? 'badge-active' : 'badge-inactive'; ?>">
                                            <?php echo $doctor['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit_doctor.php?id=<?php echo $doctor['id']; ?>" class="btn-edit">Edit</a>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="delete_id" value="<?php echo $doctor['id']; ?>">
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
                        <div class="empty-state-icon">👨‍⚕️</div>
                        <h2>No Doctors Found</h2>
                        <p>Database not initialized yet. Please run setup first.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
