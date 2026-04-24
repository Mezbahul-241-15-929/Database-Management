<?php
require_once __DIR__ . '/config/db.php';

$pageTitle = 'Dashboard';

$totalMedicines = dbSelectOne("SELECT COUNT(*) AS cnt FROM medicines")['cnt'];
$totalCustomers = dbSelectOne("SELECT COUNT(*) AS cnt FROM customers")['cnt'];
$totalSuppliers = dbSelectOne("SELECT COUNT(*) AS cnt FROM suppliers WHERE is_active = 1")['cnt'];
$todaySales     = dbSelectOne("SELECT COALESCE(SUM(total_amount),0) AS amt FROM sales WHERE DATE(sale_date) = CURDATE() AND payment_status='Paid'")['amt'];
$lowStock       = dbSelectOne("SELECT COUNT(*) AS cnt FROM vw_stock_summary WHERE stock_status != 'In Stock'")['cnt'];
$expiringCount  = dbSelectOne("SELECT COUNT(*) AS cnt FROM vw_expiring_medicines WHERE days_to_expiry <= 30")['cnt'];

$recentSales = dbSelect("
    SELECT s.id, COALESCE(c.name,'Walk-in') AS customer_name,
           e.name AS cashier, s.sale_date, s.total_amount, s.payment_method, s.payment_status
    FROM   sales s
    LEFT JOIN customers c ON s.customer_id = c.id
    JOIN   employees e    ON s.employee_id  = e.id
    ORDER BY s.sale_date DESC
    LIMIT 8
");

$lowStockMeds = dbSelect("
    SELECT medicine_name, dosage_form, strength, total_stock, reorder_level, stock_status
    FROM   vw_stock_summary
    WHERE  stock_status != 'In Stock'
    LIMIT 8
");

$expiring = dbSelect("
    SELECT medicine_name, batch_number, quantity_available, expiry_date, days_to_expiry
    FROM   vw_expiring_medicines
    WHERE  days_to_expiry <= 30
    LIMIT 6
");

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="main-content">
    <div class="page-header">
        <div>
            <div class="page-title">Dashboard</div>
            <div class="page-subtitle">Overview of pharmacy operations</div>
        </div>
        <span style="font-size:13px;color:var(--muted);background:var(--card);border:1px solid var(--border);padding:6px 14px;border-radius:20px;"><?= date('l, d F Y') ?></span>
    </div>

    <!-- Stat Cards -->
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-icon blue">&#128138;</div>
            <div>
                <div class="stat-value"><?= $totalMedicines ?></div>
                <div class="stat-label">Total Medicines</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">&#128176;</div>
            <div>
                <div class="stat-value">&#2547;<?= number_format($todaySales, 2) ?></div>
                <div class="stat-label">Today's Revenue</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">&#128101;</div>
            <div>
                <div class="stat-value"><?= $totalCustomers ?></div>
                <div class="stat-label">Customers</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple">&#128666;</div>
            <div>
                <div class="stat-value"><?= $totalSuppliers ?></div>
                <div class="stat-label">Active Suppliers</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red">&#9888;</div>
            <div>
                <div class="stat-value <?= $lowStock > 0 ? 'text-warning' : '' ?>"><?= $lowStock ?></div>
                <div class="stat-label">Low / Out of Stock</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">&#128197;</div>
            <div>
                <div class="stat-value <?= $expiringCount > 0 ? 'text-danger' : '' ?>"><?= $expiringCount ?></div>
                <div class="stat-label">Expiring in 30 Days</div>
            </div>
        </div>
    </div>

    <div class="dash-grid">
        <!-- Recent Sales -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Recent Sales</span>
                <a href="/modules/sales/index.php" class="btn btn-secondary btn-sm">View All</a>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentSales)): ?>
                        <tr><td colspan="5" class="text-center text-muted" style="padding:24px;">No sales recorded yet.</td></tr>
                        <?php else: ?>
                        <?php foreach ($recentSales as $sale): ?>
                        <tr>
                            <td style="color:var(--muted);">#<?= $sale['id'] ?></td>
                            <td><?= e($sale['customer_name']) ?></td>
                            <td><?= date('d M, H:i', strtotime($sale['sale_date'])) ?></td>
                            <td><strong>&#2547;<?= number_format($sale['total_amount'], 2) ?></strong></td>
                            <td>
                                <?php $sc = match($sale['payment_status']) { 'Paid' => 'badge-success', 'Pending' => 'badge-warning', default => 'badge-danger' }; ?>
                                <span class="badge <?= $sc ?>"><?= e($sale['payment_status']) ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Stock Alerts -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Stock Alerts</span>
                <a href="/modules/medicines/index.php" class="btn btn-secondary btn-sm">View All</a>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Medicine</th>
                            <th>Form</th>
                            <th>Stock</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($lowStockMeds)): ?>
                        <tr><td colspan="4" class="text-center text-muted" style="padding:24px;">All medicines are well stocked.</td></tr>
                        <?php else: ?>
                        <?php foreach ($lowStockMeds as $m): ?>
                        <tr>
                            <td>
                                <?= e($m['medicine_name']) ?>
                                <?php if ($m['strength']): ?><small class="text-muted">&nbsp;<?= e($m['strength']) ?></small><?php endif; ?>
                            </td>
                            <td><?= e($m['dosage_form']) ?></td>
                            <td><?= $m['total_stock'] ?></td>
                            <td>
                                <span class="badge <?= $m['stock_status'] === 'Out of Stock' ? 'badge-danger' : 'badge-warning' ?>">
                                    <?= e($m['stock_status']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Expiring Medicines -->
        <?php if (!empty($expiring)): ?>
        <div class="card">
            <div class="card-header">
                <span class="card-title">Expiring Soon <small class="text-muted" style="font-weight:400;font-size:12px;">(within 30 days)</small></span>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr><th>Medicine</th><th>Batch</th><th>Qty</th><th>Expiry</th><th>Days Left</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($expiring as $exp): ?>
                        <tr>
                            <td><?= e($exp['medicine_name']) ?></td>
                            <td style="color:var(--muted);"><?= e($exp['batch_number']) ?></td>
                            <td><?= $exp['quantity_available'] ?></td>
                            <td><?= date('d M Y', strtotime($exp['expiry_date'])) ?></td>
                            <td><span class="badge badge-danger"><?= $exp['days_to_expiry'] ?> days</span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header"><span class="card-title">Quick Actions</span></div>
            <div class="card-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <a href="/modules/medicines/add.php"  class="btn btn-primary"   style="justify-content:center;">&#43; Add Medicine</a>
                    <a href="/modules/sales/add.php"      class="btn btn-success"   style="justify-content:center;">&#43; New Sale</a>
                    <a href="/modules/customers/add.php"  class="btn btn-secondary" style="justify-content:center;">&#43; Add Customer</a>
                    <a href="/modules/purchases/add.php"  class="btn btn-secondary" style="justify-content:center;">&#43; Purchase Order</a>
                    <a href="/modules/suppliers/add.php"  class="btn btn-secondary" style="justify-content:center;">&#43; Add Supplier</a>
                    <a href="/modules/reports/index.php"  class="btn btn-secondary" style="justify-content:center;">&#128202; Reports</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
