<?php
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'Purchase Orders';

$orders = dbSelect("
    SELECT po.id, s.company_name AS supplier, e.name AS created_by,
           po.order_date, po.expected_date, po.received_date, po.status,
           COUNT(pi.id) AS item_count,
           SUM(pi.quantity_ordered * pi.unit_cost) AS total_cost
    FROM purchase_orders po
    JOIN suppliers s ON po.supplier_id = s.id
    JOIN employees e ON po.employee_id = e.id
    LEFT JOIN purchase_items pi ON po.id = pi.purchase_order_id
    GROUP BY po.id ORDER BY po.order_date DESC
");

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<div class="main-content">
    <div class="page-header">
        <div><div class="page-title">&#128230; Purchase Orders</div><div class="page-subtitle">Stock procurement from suppliers</div></div>
        <a href="add.php" class="btn btn-primary">&#43; New Order</a>
    </div>

    <?php if (isset($_GET['msg'])): ?><div class="alert alert-success">&#10003; <?= e($_GET['msg']) ?></div><?php endif; ?>

    <div class="card">
        <div class="card-header"><span class="card-title">Orders (<?= count($orders) ?>)</span></div>
        <div class="table-responsive">
            <table>
                <thead><tr><th>#</th><th>Supplier</th><th>Created By</th><th>Order Date</th><th>Expected</th><th>Items</th><th>Total Cost</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php if (empty($orders)): ?>
                <tr><td colspan="9" class="text-center text-muted" style="padding:24px;">No purchase orders found.</td></tr>
                <?php else: ?>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td><?= e($order['supplier']) ?></td>
                    <td><?= e($order['created_by']) ?></td>
                    <td><?= date('d M Y', strtotime($order['order_date'])) ?></td>
                    <td><?= $order['expected_date'] ? date('d M Y', strtotime($order['expected_date'])) : '—' ?></td>
                    <td><?= $order['item_count'] ?></td>
                    <td>&#2547;<?= number_format($order['total_cost'] ?? 0, 2) ?></td>
                    <td>
                        <?php $sc = match($order['status']) { 'Received' => 'badge-success', 'Pending' => 'badge-warning', 'Partial' => 'badge-info', default => 'badge-danger' }; ?>
                        <span class="badge <?= $sc ?>"><?= e($order['status']) ?></span>
                    </td>
                    <td><a href="view.php?id=<?= $order['id'] ?>" class="btn btn-secondary btn-sm">View</a></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
