<?php
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'Suppliers';

$suppliers = dbSelect("SELECT s.*, COUNT(po.id) AS total_orders
                        FROM suppliers s
                        LEFT JOIN purchase_orders po ON s.id = po.supplier_id
                        GROUP BY s.id ORDER BY s.company_name");

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<div class="main-content">
    <div class="page-header">
        <div>
            <div class="page-title">&#128666; Suppliers</div>
            <div class="page-subtitle">Medicine supply partners</div>
        </div>
        <a href="add.php" class="btn btn-primary">&#43; Add Supplier</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">&#10003; <?= e($_GET['msg']) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header"><span class="card-title">Supplier List (<?= count($suppliers) ?>)</span></div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Company</th><th>Contact Person</th>
                        <th>Phone</th><th>Email</th><th>City</th>
                        <th>Orders</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($suppliers as $i => $s): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= e($s['company_name']) ?></strong></td>
                    <td><?= e($s['contact_person'] ?? '—') ?></td>
                    <td><?= e($s['phone']) ?></td>
                    <td><?= e($s['email'] ?? '—') ?></td>
                    <td><?= e($s['city'] ?? '—') ?></td>
                    <td><?= $s['total_orders'] ?></td>
                    <td>
                        <span class="badge <?= $s['is_active'] ? 'badge-success' : 'badge-danger' ?>">
                            <?= $s['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete.php?id=<?= $s['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete supplier?')">Del</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
