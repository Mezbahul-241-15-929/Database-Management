<?php
// Dashboard - Main Page
$current_page = 'dashboard';

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hospital_management');

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

// Get Total Patients
$total_patients = 0;
$result = $conn->query("SELECT COUNT(*) as count FROM patients");
if ($result) {
    $row = $result->fetch_assoc();
    $total_patients = $row['count'];
}

// Get Active Doctors
$active_doctors = 0;
$result = $conn->query("SELECT COUNT(*) as count FROM doctors");
if ($result) {
    $row = $result->fetch_assoc();
    $active_doctors = $row['count'];
}

// Get Total Appointments
$todays_appointments = 0;
$result = $conn->query("SELECT COUNT(*) as count FROM appointments");
if ($result) {
    $row = $result->fetch_assoc();
    $todays_appointments = $row['count'];
}

// Get Total Prescriptions
$total_prescriptions = 0;
$result = $conn->query("SELECT COUNT(*) as count FROM prescriptions");
if ($result) {
    $row = $result->fetch_assoc();
    $total_prescriptions = $row['count'];
}

// Get Total Revenue
$total_revenue = 0;
$result = $conn->query("SELECT SUM(amount) as total FROM billing WHERE payment_status = 'Paid'");
if ($result) {
    $row = $result->fetch_assoc();
    $total_revenue = $row['total'] ? $row['total'] : 0;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System - Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'Components/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-title">Overview of hospital operations</div>
            <div class="topbar-date"><?php echo date('l, j F Y'); ?></div>
        </div>

        <!-- Dashboard Content -->
        <div class="content">
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Overview of hospital operations</p>

            <!-- Dashboard Cards -->
            <div class="dashboard-grid">
                <!-- Total Patients Card -->
                <div class="card">
                    <div class="card-icon red">👥</div>
                    <div class="card-content">
                        <div class="card-value"><?php echo $total_patients; ?></div>
                        <div class="card-label">Total Patients</div>
                    </div>
                </div>

                <!-- Active Doctors Card -->
                <div class="card">
                    <div class="card-icon blue">👨‍⚕️</div>
                    <div class="card-content">
                        <div class="card-value"><?php echo $active_doctors; ?></div>
                        <div class="card-label">Active Doctors</div>
                    </div>
                </div>

                <!-- Total Appointments Card -->
                <div class="card">
                    <div class="card-icon green">📅</div>
                    <div class="card-content">
                        <div class="card-value"><?php echo $todays_appointments; ?></div>
                        <div class="card-label">Total Appointments</div>
                    </div>
                </div>

                <!-- Total Prescriptions Card -->
                <div class="card">
                    <div class="card-icon purple">💊</div>
                    <div class="card-content">
                        <div class="card-value"><?php echo $total_prescriptions; ?></div>
                        <div class="card-label">Total Prescriptions</div>
                    </div>
                </div>

                <!-- Total Revenue Card -->
                <div class="card">
                    <div class="card-icon orange">💰</div>
                    <div class="card-content">
                        <div class="card-value">৳<?php echo number_format($total_revenue, 2); ?></div>
                        <div class="card-label">Total Revenue</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
