<?php
// Billing Management Page
$current_page = 'billing';

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
    $conn = new mysqli('localhost', 'root', '', 'hospital_management');
    if (!$conn->connect_error) {
        $delete_id = (int)$_POST['delete_id'];
        
        // Call DeleteBilling stored procedure
        $sql = "CALL DeleteBilling($delete_id)";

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

// SQL Query to fetch all billing records
$sql = "SELECT b.id, b.patient_id, b.description, b.amount, b.payment_status, b.payment_method, b.payment_date, b.bill_date, pt.name as patient_name FROM billing b JOIN patients pt ON b.patient_id = pt.id ORDER BY b.id ASC";
$result = $conn->query($sql);

// Get total count
$bills = [];
$total_bills = 0;

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $bills[] = $row;
        $total_bills++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System - Billing</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include '../Components/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-title">Manage billing and payments</div>
            <div class="topbar-date"><?php echo date('l, j F Y'); ?></div>
        </div>

        <!-- Page Content -->
        <div class="content">
            <!-- Stats -->
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-label">Total Billing Records</div>
                    <div class="stat-value"><?php echo $total_bills; ?></div>
                </div>
            </div>

            <!-- Billing Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2>Billing Records</h2>
                    <a href="add_billing.php" class="btn-add">+ Add Billing</a>
                </div>

                <?php if ($total_bills > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Payment Status</th>
                                <th>Payment Method</th>
                                <th>Bill Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $serial = 1; foreach ($bills as $bill): ?>
                                <tr>
                                    <td><?php echo $serial++; ?></td>
                                    <td><?php echo htmlspecialchars($bill['patient_name']); ?></td>
                                    <td><?php echo htmlspecialchars($bill['description']); ?></td>
                                    <td>৳<?php echo number_format($bill['amount'], 2); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo strtolower(str_replace(' ', '-', $bill['payment_status'])); ?>">
                                            <?php echo $bill['payment_status']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($bill['payment_method']); ?></td>
                                    <td><?php echo $bill['bill_date']; ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit_billing.php?id=<?php echo $bill['id']; ?>" class="btn-edit">Edit</a>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="delete_id" value="<?php echo $bill['id']; ?>">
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
                        <div class="empty-state-icon">💳</div>
                        <h2>No Billing Records Found</h2>
                        <p>Database not initialized yet. Please run setup first.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
