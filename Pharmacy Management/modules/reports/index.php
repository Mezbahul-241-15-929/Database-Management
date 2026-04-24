<?php
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'Reports';

// --- Daily Sales (last 7 days) ---
$dailySales = dbSelect("SELECT sale_day, total_transactions, gross_sales, total_discounts, net_sales
                         FROM vw_daily_sales LIMIT 7");

// --- Top 10 Selling Medicines ---
$topMeds = dbSelect("SELECT medicine_name, total_sold, total_revenue FROM vw_top_medicines LIMIT 10");

// --- Category-wise Sales ---
$catSales = dbSelect("
    SELECT c.name AS category, COUNT(si.id) AS item_count, SUM(si.quantity) AS qty_sold, SUM(si.subtotal) AS revenue
    FROM sale_items si
    JOIN medicines m ON si.medicine_id = m.id
    JOIN categories c ON m.category_id = c.id
    GROUP BY c.id ORDER BY revenue DESC
");

// --- Stock by Category ---
$stockByCat = dbSelect("
    SELECT c.name AS category,
           COUNT(m.id) AS medicine_count,
           COALESCE(SUM(i.quantity_available),0) AS total_units
    FROM categories c
    LEFT JOIN medicines m ON c.id = m.category_id
    LEFT JOIN inventory i ON m.id = i.medicine_id AND i.quantity_available > 0
    GROUP BY c.id ORDER BY c.name
");

// --- Payment Method Breakdown ---
$payBreakdown = dbSelect("
    SELECT payment_method, COUNT(*) AS txn_count, SUM(total_amount) AS total_amount
    FROM sales WHERE payment_status = 'Paid'
    GROUP BY payment_method ORDER BY total_amount DESC
");

// --- Monthly Sales Summary (current year) ---
$monthlySales = dbSelect("
    SELECT DATE_FORMAT(sale_date,'%b %Y') AS month_label,
           MONTH(sale_date) AS m, YEAR(sale_date) AS y,
           COUNT(*) AS transactions,
           SUM(total_amount) AS net_sales
    FROM sales WHERE payment_status = 'Paid' AND YEAR(sale_date) = YEAR(CURDATE())
    GROUP BY y, m ORDER BY y, m
");

// --- Supplier Purchase Summary ---
$supplierPurchase = dbSelect("
    SELECT s.company_name, COUNT(po.id) AS total_orders,
           SUM(pi.quantity_ordered * pi.unit_cost) AS total_spend
    FROM suppliers s
    LEFT JOIN purchase_orders po ON s.id = po.supplier_id
    LEFT JOIN purchase_items  pi ON po.id = pi.purchase_order_id
    GROUP BY s.id ORDER BY total_spend DESC
");

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<div class="main-content">
    <div class="page-header">
        <div><div class="page-title">&#128202; Reports & Analytics</div><div class="page-subtitle">Business insights from the database</div></div>
    </div>

    <!-- Daily Sales -->
    <div class="card">
        <div class="card-header"><span class="card-title">&#128197; Daily Sales (Recent 7 Days)</span></div>
        <div class="table-responsive">
            <table>
                <thead><tr><th>Date</th><th>Transactions</th><th>Gross Sales</th><th>Discounts</th><th>Net Revenue</th></tr></thead>
                <tbody>
                <?php foreach ($dailySales as $d): ?>
                <tr>
                    <td><?= date('d M Y (D)', strtotime($d['sale_day'])) ?></td>
                    <td><?= $d['total_transactions'] ?></td>
                    <td>&#2547;<?= number_format($d['gross_sales'], 2) ?></td>
                    <td class="text-danger">-&#2547;<?= number_format($d['total_discounts'], 2) ?></td>
                    <td><strong>&#2547;<?= number_format($d['net_sales'], 2) ?></strong></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($dailySales)): ?><tr><td colspan="5" class="text-center text-muted" style="padding:16px;">No sales data.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="dash-grid">
        <!-- Top 10 Medicines -->
        <div class="card">
            <div class="card-header"><span class="card-title">&#127942; Top Selling Medicines</span></div>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Rank</th><th>Medicine</th><th>Units Sold</th><th>Revenue</th></tr></thead>
                    <tbody>
                    <?php foreach ($topMeds as $i => $m): ?>
                    <tr>
                        <td><span class="badge <?= $i < 3 ? 'badge-warning' : 'badge-secondary' ?>">#<?= $i + 1 ?></span></td>
                        <td><?= e($m['medicine_name']) ?></td>
                        <td><?= number_format($m['total_sold']) ?></td>
                        <td>&#2547;<?= number_format($m['total_revenue'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($topMeds)): ?><tr><td colspan="4" class="text-center text-muted" style="padding:16px;">No data.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payment Breakdown -->
        <div class="card">
            <div class="card-header"><span class="card-title">&#128179; Payment Method Breakdown</span></div>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Payment Method</th><th>Transactions</th><th>Total Amount</th><th>Share</th></tr></thead>
                    <tbody>
                    <?php
                    $grandPay = array_sum(array_column($payBreakdown, 'total_amount'));
                    foreach ($payBreakdown as $p):
                        $pct = $grandPay > 0 ? round($p['total_amount'] / $grandPay * 100, 1) : 0;
                    ?>
                    <tr>
                        <td><?= e($p['payment_method']) ?></td>
                        <td><?= $p['txn_count'] ?></td>
                        <td>&#2547;<?= number_format($p['total_amount'], 2) ?></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <div class="progress-bar-wrap"><div class="progress-bar-fill" style="width:<?= $pct ?>%;"></div></div>
                                <span><?= $pct ?>%</span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Category Sales -->
        <div class="card">
            <div class="card-header"><span class="card-title">&#127974; Sales by Category</span></div>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Category</th><th>Items</th><th>Qty Sold</th><th>Revenue</th></tr></thead>
                    <tbody>
                    <?php foreach ($catSales as $c): ?>
                    <tr>
                        <td><?= e($c['category']) ?></td>
                        <td><?= $c['item_count'] ?></td>
                        <td><?= $c['qty_sold'] ?></td>
                        <td>&#2547;<?= number_format($c['revenue'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($catSales)): ?><tr><td colspan="4" class="text-center text-muted" style="padding:16px;">No data.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Supplier Purchases -->
        <div class="card">
            <div class="card-header"><span class="card-title">&#128666; Supplier Purchase Summary</span></div>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Supplier</th><th>Orders</th><th>Total Spend</th></tr></thead>
                    <tbody>
                    <?php foreach ($supplierPurchase as $sp): ?>
                    <tr>
                        <td><?= e($sp['company_name']) ?></td>
                        <td><?= $sp['total_orders'] ?></td>
                        <td>&#2547;<?= number_format($sp['total_spend'] ?? 0, 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Monthly Summary -->
    <div class="card">
        <div class="card-header"><span class="card-title">&#128200; Monthly Sales — <?= date('Y') ?></span></div>
        <div class="table-responsive">
            <table>
                <thead><tr><th>Month</th><th>Transactions</th><th>Net Sales</th><th>Bar</th></tr></thead>
                <tbody>
                <?php
                $maxMonthly = max(array_column($monthlySales, 'net_sales') ?: [1]);
                foreach ($monthlySales as $ms):
                    $pct = round($ms['net_sales'] / $maxMonthly * 100, 1);
                ?>
                <tr>
                    <td><?= e($ms['month_label']) ?></td>
                    <td><?= $ms['transactions'] ?></td>
                    <td><strong>&#2547;<?= number_format($ms['net_sales'], 2) ?></strong></td>
                    <td>
                        <div class="progress-bar-wrap" style="width:180px;height:10px;">
                            <div class="progress-bar-fill" style="width:<?= $pct ?>%;"></div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($monthlySales)): ?><tr><td colspan="4" class="text-center text-muted" style="padding:16px;">No data for this year.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Stock by Category -->
    <div class="card">
        <div class="card-header"><span class="card-title">&#128230; Current Stock by Category</span></div>
        <div class="table-responsive">
            <table>
                <thead><tr><th>Category</th><th>Medicine Types</th><th>Total Units in Stock</th></tr></thead>
                <tbody>
                <?php foreach ($stockByCat as $sc): ?>
                <tr>
                    <td><?= e($sc['category']) ?></td>
                    <td><?= $sc['medicine_count'] ?></td>
                    <td><?= number_format($sc['total_units']) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
