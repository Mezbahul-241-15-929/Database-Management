<?php
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'Purchase Order Details';
$id    = (int)($_GET['id'] ?? 0);
$order = dbSelectOne("
    SELECT po.*, s.company_name AS supplier, s.phone AS supplier_phone,
           e.name AS created_by
    FROM purchase_orders po
    JOIN suppliers s ON po.supplier_id = s.id
    JOIN employees e ON po.employee_id = e.id
    WHERE po.id = ?
", [$id]);
if (!$order) { header('Location: index.php'); exit; }

$items = dbSelect("
    SELECT pi.*, m.name AS medicine_name, m.generic_name,
           (pi.quantity_ordered * pi.unit_cost) AS line_total
    FROM purchase_items pi JOIN medicines m ON pi.medicine_id = m.id
    WHERE pi.purchase_order_id = ?
", [$id]);

$grandTotal = array_sum(array_column($items, 'line_total'));

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<div class="main-content">
    <div class="page-header">
        <div><div class="page-title">&#128230; Purchase Order #<?= $id ?></div></div>
        <div class="d-flex gap-1">
            <a href="index.php" class="btn btn-secondary">&#8592; Back</a>
        </div>
    </div>
    <?php if (isset($_GET['msg'])): ?><div class="alert alert-success">&#10003; <?= e($_GET['msg']) ?></div><?php endif; ?>

    <div class="dash-grid">
        <div class="card">
            <div class="card-header"><span class="card-title">Order Info</span></div>
            <div class="card-body">
                <table style="width:100%;">
                    <tr><td class="text-muted" style="padding:6px 0;width:140px;">Supplier:</td><td><strong><?= e($order['supplier']) ?></strong></td></tr>
                    <tr><td class="text-muted" style="padding:6px 0;">Phone:</td><td><?= e($order['supplier_phone']) ?></td></tr>
                    <tr><td class="text-muted" style="padding:6px 0;">Created By:</td><td><?= e($order['created_by']) ?></td></tr>
                    <tr><td class="text-muted" style="padding:6px 0;">Order Date:</td><td><?= date('d M Y', strtotime($order['order_date'])) ?></td></tr>
                    <tr><td class="text-muted" style="padding:6px 0;">Expected:</td><td><?= $order['expected_date'] ? date('d M Y', strtotime($order['expected_date'])) : '—' ?></td></tr>
                    <tr><td class="text-muted" style="padding:6px 0;">Received:</td><td><?= $order['received_date'] ? date('d M Y', strtotime($order['received_date'])) : '—' ?></td></tr>
                    <tr><td class="text-muted" style="padding:6px 0;">Status:</td><td>
                        <?php $sc = match($order['status']) { 'Received' => 'badge-success', 'Pending' => 'badge-warning', 'Partial' => 'badge-info', default => 'badge-danger' }; ?>
                        <span class="badge <?= $sc ?>"><?= e($order['status']) ?></span>
                    </td></tr>
                    <?php if ($order['notes']): ?><tr><td class="text-muted" style="padding:6px 0;">Notes:</td><td><?= e($order['notes']) ?></td></tr><?php endif; ?>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><span class="card-title">&#128200; Summary</span></div>
            <div class="card-body" style="display:flex;flex-direction:column;align-items:center;justify-content:center;">
                <div style="font-size:36px;font-weight:700;color:#1a73e8;">&#2547;<?= number_format($grandTotal, 2) ?></div>
                <div class="text-muted">Total Order Value</div>
                <div style="margin-top:12px;font-size:14px;"><?= count($items) ?> item types ordered</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">Ordered Items</span></div>
        <div class="table-responsive">
            <table>
                <thead><tr><th>#</th><th>Medicine</th><th>Generic</th><th>Batch</th><th>Qty Ordered</th><th>Qty Received</th><th>Unit Cost</th><th>Line Total</th><th>Expiry</th></tr></thead>
                <tbody>
                <?php foreach ($items as $i => $item): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= e($item['medicine_name']) ?></strong></td>
                    <td class="text-muted"><?= e($item['generic_name']) ?></td>
                    <td><?= e($item['batch_number']) ?></td>
                    <td><?= $item['quantity_ordered'] ?></td>
                    <td><?= $item['quantity_received'] ?></td>
                    <td>&#2547;<?= number_format($item['unit_cost'], 2) ?></td>
                    <td>&#2547;<?= number_format($item['line_total'], 2) ?></td>
                    <td><?= date('d M Y', strtotime($item['expiry_date'])) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
