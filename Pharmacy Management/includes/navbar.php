<?php
$uri = strtok($_SERVER['REQUEST_URI'], '?');

function navActive(string ...$segments): string {
    global $uri;
    foreach ($segments as $seg) {
        if (strpos($uri, $seg) !== false) return ' active';
    }
    return '';
}

$isHome = ($uri === '/' || $uri === '/index.php');
?>
<nav class="navbar">
    <a href="/index.php" class="navbar-brand">
        <div class="brand-icon">&#9764;</div>
        <div>
            <span class="brand-text">PharmaSys</span>
            <span class="brand-sub">Management</span>
        </div>
    </a>

    <div class="nav-section">
        <div class="nav-section-label">Main</div>
        <ul class="nav-links">
            <li>
                <a href="/index.php" class="nav-link<?= $isHome ? ' active' : '' ?>">
                    <span class="nav-icon">&#9783;</span>
                    <span>Dashboard</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="nav-section">
        <div class="nav-section-label">Inventory</div>
        <ul class="nav-links">
            <li>
                <a href="/modules/medicines/index.php" class="nav-link<?= navActive('/medicines/') ?>">
                    <span class="nav-icon">&#128138;</span>
                    <span>Medicines</span>
                </a>
            </li>
            <li>
                <a href="/modules/suppliers/index.php" class="nav-link<?= navActive('/suppliers/') ?>">
                    <span class="nav-icon">&#128666;</span>
                    <span>Suppliers</span>
                </a>
            </li>
            <li>
                <a href="/modules/purchases/index.php" class="nav-link<?= navActive('/purchases/') ?>">
                    <span class="nav-icon">&#128230;</span>
                    <span>Purchases</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="nav-section">
        <div class="nav-section-label">Sales</div>
        <ul class="nav-links">
            <li>
                <a href="/modules/sales/index.php" class="nav-link<?= navActive('/sales/') ?>">
                    <span class="nav-icon">&#128176;</span>
                    <span>Sales</span>
                </a>
            </li>
            <li>
                <a href="/modules/customers/index.php" class="nav-link<?= navActive('/customers/') ?>">
                    <span class="nav-icon">&#128101;</span>
                    <span>Customers</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="nav-section">
        <div class="nav-section-label">Analytics</div>
        <ul class="nav-links">
            <li>
                <a href="/modules/reports/index.php" class="nav-link<?= navActive('/reports/') ?>">
                    <span class="nav-icon">&#128202;</span>
                    <span>Reports</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="navbar-footer">
        <div class="nav-date"><?= date('d M Y') ?></div>
    </div>
</nav>
