<?php
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'Sales';

$dateFrom = $_GET['from'] ?? date('Y-m-01');
$dateTo   = $_GET['to']   ?? date('Y-m-d');

$sales = dbSelect("
    SELECT s.id, COALESCE(c.name,'Walk-in') AS customer_name, e.name AS cashier,
           s.sale_date, s.subtotal, s.discount_amount, s.total_amount,
           s.payment_method, s.payment_status,
           CASE WHEN s.prescription_id IS NOT NULL THEN 'Rx' ELSE 'OTC' END AS sale_type
    FROM   sales s
    LEFT JOIN customers c ON s.customer_id = c.id
    JOIN   employees e    ON s.employee_id  = e.id
    WHERE  DATE(s.sale_date) BETWEEN ? AND ?
    ORDER  BY s.sale_date DESC
", [$dateFrom, $dateTo]);

$total = array_sum(array_column($sales, 'total_amount'));
$count = count($sales);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<div class="main-content">
    <div class="page-header">
        <div><div class="page-title">&#128176; Sales</div><div class="page-subtitle">Transaction records</div></div>
        <a href="add.php" class="btn btn-success">&#43; New Sale</a>
    </div>

    <?php if (isset($_GET['msg'])): ?><div class="alert alert-success">&#10003; <?= e($_GET['msg']) ?></div><?php endif; ?>

    <!-- Date Filter -->
    <form method="get" class="search-bar">
        <label class="form-label" style="margin:0;white-space:nowrap;">From:</label>
        <input type="date" name="from" class="form-control" style="max-width:160px;" value="<?= e($dateFrom) ?>">
        <label class="form-label" style="margin:0;white-space:nowrap;">To:</label>
        <input type="date" name="to"   class="form-control" style="max-width:160px;" value="<?= e($dateTo) ?>">
        <button class="btn btn-primary">&#128269; Filter</button>
    </form>

    <!-- Summary -->
    <div class="stat-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px;">
        <div class="stat-card"><div class="stat-icon green">&#128176;</div><div><div class="stat-value"><?= $count ?></div><div class="stat-label">Transactions</div></div></div>
        <div class="stat-card"><div class="stat-icon blue">&#128200;</div><div><div class="stat-value">&#2547;<?= number_format($total, 2) ?></div><div class="stat-label">Net Revenue</div></div></div>
        <div class="stat-card"><div class="stat-icon orange">&#128202;</div><div><div class="stat-value">&#2547;<?= $count > 0 ? number_format($total / $count, 2) : '0.00' ?></div><div class="stat-label">Avg per Sale</div></div></div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">Sales List</span></div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr><th>#</th><th>Customer</th><th>Cashier</th><th>Date & Time</th><th>Type</th><th>Subtotal</th><th>Discount</th><th>Total</th><th>Payment</th><th>Status</th><th>Details</th></tr>
                </thead>
                <tbody>
                <?php if (empty($sales)): ?>
                <tr><td colspan="11" class="text-center text-muted" style="padding:24px;">No sales found for the selected period.</td></tr>
                <?php else: ?>
                <?php foreach ($sales as $sale): ?>
                <tr>
                    <td>#<?= $sale['id'] ?></td>
                    <td><?= e($sale['customer_name']) ?></td>
                    <td><?= e($sale['cashier']) ?></td>
                    <td><?= date('d M Y, h:i A', strtotime($sale['sale_date'])) ?></td>
                    <td><span class="badge <?= $sale['sale_type'] === 'Rx' ? 'badge-info' : 'badge-secondary' ?>"><?= $sale['sale_type'] ?></span></td>
                    <td>&#2547;<?= number_format($sale['subtotal'], 2) ?></td>
                    <td class="text-danger">-&#2547;<?= number_format($sale['discount_amount'], 2) ?></td>
                    <td><strong>&#2547;<?= number_format($sale['total_amount'], 2) ?></strong></td>
                    <td><?= e($sale['payment_method']) ?></td>
                    <td>
                        <?php $sc = match($sale['payment_status']) { 'Paid' => 'badge-success', 'Pending' => 'badge-warning', default => 'badge-danger' }; ?>
                        <span class="badge <?= $sc ?>"><?= e($sale['payment_status']) ?></span>
                    </td>
                    <td><a href="view.php?id=<?= $sale['id'] ?>" class="btn btn-secondary btn-sm">View</a></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
