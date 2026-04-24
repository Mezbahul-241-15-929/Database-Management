<?php
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'Customers';

$search = trim($_GET['search'] ?? '');
$sql    = "SELECT c.*, COUNT(s.id) AS total_purchases, COALESCE(SUM(s.total_amount),0) AS total_spent
           FROM customers c
           LEFT JOIN sales s ON c.id = s.customer_id AND s.payment_status = 'Paid'
           WHERE 1=1";
$params = [];
if ($search !== '') {
    $sql .= " AND (c.name LIKE ? OR c.phone LIKE ? OR c.email LIKE ?)";
    $params = ["%$search%", "%$search%", "%$search%"];
}
$sql .= " GROUP BY c.id ORDER BY c.name";
$customers = dbSelect($sql, $params);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<div class="main-content">
    <div class="page-header">
        <div><div class="page-title">&#128100; Customers</div><div class="page-subtitle">Registered pharmacy customers</div></div>
        <a href="add.php" class="btn btn-primary">&#43; Add Customer</a>
    </div>
    <?php if (isset($_GET['msg'])): ?><div class="alert alert-success">&#10003; <?= e($_GET['msg']) ?></div><?php endif; ?>

    <form method="get" class="search-bar">
        <input type="text" name="search" class="form-control" placeholder="Search by name, phone or email..." value="<?= e($search) ?>">
        <button class="btn btn-primary">&#128269; Search</button>
        <?php if ($search): ?><a href="index.php" class="btn btn-secondary">Clear</a><?php endif; ?>
    </form>

    <div class="card">
        <div class="card-header"><span class="card-title">Customer List (<?= count($customers) ?>)</span></div>
        <div class="table-responsive">
            <table>
                <thead><tr><th>#</th><th>Name</th><th>Phone</th><th>Gender</th><th>DOB</th><th>Purchases</th><th>Total Spent</th><th>Registered</th><th>Actions</th></tr></thead>
                <tbody>
                <?php if (empty($customers)): ?>
                <tr><td colspan="9" class="text-center text-muted" style="padding:24px;">No customers found.</td></tr>
                <?php else: ?>
                <?php foreach ($customers as $i => $c): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= e($c['name']) ?></strong></td>
                    <td><?= e($c['phone']) ?></td>
                    <td><?= e($c['gender'] ?? '—') ?></td>
                    <td><?= $c['date_of_birth'] ? date('d M Y', strtotime($c['date_of_birth'])) : '—' ?></td>
                    <td><?= $c['total_purchases'] ?></td>
                    <td>&#2547;<?= number_format($c['total_spent'], 2) ?></td>
                    <td><?= date('d M Y', strtotime($c['registered_at'])) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $c['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete.php?id=<?= $c['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete customer?')">Del</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
