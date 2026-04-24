<?php
// Determine which folder we're in
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
$sections = ['patients', 'doctors', 'appointments', 'prescriptions', 'billing'];
$is_in_section = in_array($current_dir, $sections);
$prefix = $is_in_section ? '../' : '';

// Helper function to get correct link
function get_link($section, $current_page, $is_in_section) {
    if ($current_page === $section) {
        return 'index.php';
    }
    $prefix = $is_in_section ? '../' : '';
    return $prefix . $section . '/index.php';
}

// Dashboard link
$dashboard_link = $is_in_section ? '../index.php' : 'index.php';
?>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <div class="logo-icon">🏥</div>
            <div class="logo-text">
                <div class="main">HOSPITAL</div>
                <div class="sub">Management</div>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <div class="sidebar-section">
        <div class="sidebar-section-title">Main</div>
        <ul class="sidebar-menu">
            <li>
                <a href="<?php echo $dashboard_link; ?>" class="<?php echo ($current_page == 'dashboard') ? 'active' : ''; ?>">
                    <span class="icon">📊</span>
                    <span>Dashboard</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Management Navigation -->
    <div class="sidebar-section">
        <div class="sidebar-section-title">Management</div>
        <ul class="sidebar-menu">
            <li>
                <a href="<?php echo get_link('patients', $current_page, $is_in_section); ?>" class="<?php echo ($current_page == 'patients') ? 'active' : ''; ?>">
                    <span class="icon">👥</span>
                    <span>Patients</span>
                </a>
            </li>
            <li>
                <a href="<?php echo get_link('doctors', $current_page, $is_in_section); ?>" class="<?php echo ($current_page == 'doctors') ? 'active' : ''; ?>">
                    <span class="icon">👨‍⚕️</span>
                    <span>Doctors</span>
                </a>
            </li>
            <li>
                <a href="<?php echo get_link('appointments', $current_page, $is_in_section); ?>" class="<?php echo ($current_page == 'appointments') ? 'active' : ''; ?>">
                    <span class="icon">📅</span>
                    <span>Appointments</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Operations Navigation -->
    <div class="sidebar-section">
        <div class="sidebar-section-title">Operations</div>
        <ul class="sidebar-menu">
            <li>
                <a href="<?php echo get_link('prescriptions', $current_page, $is_in_section); ?>" class="<?php echo ($current_page == 'prescriptions') ? 'active' : ''; ?>">
                    <span class="icon">💊</span>
                    <span>Prescriptions</span>
                </a>
            </li>
            <li>
                <a href="<?php echo get_link('billing', $current_page, $is_in_section); ?>" class="<?php echo ($current_page == 'billing') ? 'active' : ''; ?>">
                    <span class="icon">💳</span>
                    <span>Billing</span>
                </a>
            </li>
        </ul>
    </div>
</div>

<style>
</style>
