<?php
// Edit Billing Page
$current_page = 'billing';

// Get billing ID from URL
$billing_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hospital_management');

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

// Fetch billing data
$billing = null;
$sql = "SELECT * FROM billing WHERE id = $billing_id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $billing = $result->fetch_assoc();
} else {
    die('Billing record not found!');
}

// Fetch patients for dropdown (before form processing)
$patients_result = $conn->query("SELECT id, name FROM patients ORDER BY name");
$patients_data = [];
if ($patients_result) {
    while ($row = $patients_result->fetch_assoc()) {
        $patients_data[] = $row;
    }
}

// Handle form submission
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $patient_id = (int)$_POST['patient_id'];
    $appointment_id = !empty($_POST['appointment_id']) ? (int)$_POST['appointment_id'] : 'NULL';
    $description = $conn->real_escape_string($_POST['description']);
    $amount = (float)$_POST['amount'];
    $payment_status = $conn->real_escape_string($_POST['payment_status']);
    $payment_method = $conn->real_escape_string($_POST['payment_method']);
    $payment_date = !empty($_POST['payment_date']) ? "'" . $conn->real_escape_string($_POST['payment_date']) . "'" : 'NULL';
    $bill_date = $conn->real_escape_string($_POST['bill_date']);
    $notes = $conn->real_escape_string($_POST['notes']);
    
    // Call stored procedure
    $sql = "CALL UpdateBilling($billing_id, $patient_id, $appointment_id, '$description', $amount, '$payment_status', '$payment_method', $payment_date, '$bill_date', '$notes')";
    
    if ($conn->query($sql) === TRUE) {
        $message = '✅ Billing record updated successfully!';
        $message_type = 'success';
        // Refresh billing data
        $sql = "SELECT * FROM billing WHERE id = $billing_id";
        $result = $conn->query($sql);
        $billing = $result->fetch_assoc();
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
    <title>Hospital Management System - Edit Billing</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include '../Components/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-title">Edit Billing Record</div>
            <div class="topbar-date"><?php echo date('l, j F Y'); ?></div>
        </div>

        <!-- Page Content -->
        <div class="content">
            <!-- Form Container -->
            <div class="form-container">
                <div style="margin-bottom: 20px;">
                    <a href="index.php" class="btn-cancel" style="display: inline-block; width: auto; padding: 8px 16px;">← Back to Billing</a>
                </div>

                <?php if ($message): ?>
                    <div class="message <?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-title">Billing Information</div>
                    <div class="form-subtitle">Edit billing details</div>

                    <!-- Patient and Description -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="patient_id">Patient *</label>
                            <select id="patient_id" name="patient_id" required>
                                <option value="">Select Patient</option>
                                <?php 
                                foreach ($patients_data as $patient): 
                                ?>
                                    <option value="<?php echo $patient['id']; ?>" <?php echo ($patient['id'] == $billing['patient_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($patient['name']); ?>
                                    </option>
                                <?php 
                                endforeach;
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="description">Description *</label>
                            <input type="text" id="description" name="description" value="<?php echo htmlspecialchars($billing['description']); ?>" required>
                        </div>
                    </div>

                    <!-- Amount and Payment Status -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="amount">Amount (৳) *</label>
                            <input type="number" id="amount" name="amount" step="0.01" min="0" value="<?php echo $billing['amount']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="payment_status">Payment Status *</label>
                            <select id="payment_status" name="payment_status" required>
                                <option value="Pending" <?php echo ($billing['payment_status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="Paid" <?php echo ($billing['payment_status'] == 'Paid') ? 'selected' : ''; ?>>Paid</option>
                                <option value="Partially Paid" <?php echo ($billing['payment_status'] == 'Partially Paid') ? 'selected' : ''; ?>>Partially Paid</option>
                            </select>
                        </div>
                    </div>

                    <!-- Payment Method and Bill Date -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="payment_method">Payment Method</label>
                            <input type="text" id="payment_method" name="payment_method" value="<?php echo htmlspecialchars($billing['payment_method']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="bill_date">Bill Date *</label>
                            <input type="date" id="bill_date" name="bill_date" value="<?php echo $billing['bill_date']; ?>" required>
                        </div>
                    </div>

                    <!-- Payment Date -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="payment_date">Payment Date</label>
                            <input type="date" id="payment_date" name="payment_date" value="<?php echo $billing['payment_date']; ?>">
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes"><?php echo htmlspecialchars($billing['notes']); ?></textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="button-group">
                        <button type="submit" class="btn-submit">✓ Update Billing</button>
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
