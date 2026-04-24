<?php
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'Medicines';

$search = trim($_GET['search'] ?? '');
$filter = $_GET['status'] ?? '';

$sql = "SELECT vss.*, c.name AS category, mf.name AS manufacturer, m.is_prescription_required
        FROM   vw_stock_summary vss
        JOIN   medicines m ON vss.medicine_id = m.id
        JOIN   categories c ON m.category_id = c.id
        JOIN   manufacturers mf ON m.manufacturer_id = mf.id
        WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND (vss.medicine_name LIKE ? OR vss.generic_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($filter !== '') {
    $sql .= " AND vss.stock_status = ?";
    $params[] = $filter;
}
$sql .= " ORDER BY vss.medicine_name";

$medicines = dbSelect($sql, $params);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>

<div class="main-content">
    <div class="page-header">
        <div>
            <div class="page-title">&#128138; Medicines</div>
            <div class="page-subtitle">All registered medicines with current stock status</div>
        </div>
        <a href="/modules/medicines/add.php" class="btn btn-primary">&#43; Add Medicine</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">&#10003; <?= e($_GET['msg']) ?></div>
    <?php endif; ?>

    <!-- Search & Filter -->
    <form method="get" class="search-bar">
        <input type="text" name="search" class="form-control" placeholder="Search medicine or generic name..." value="<?= e($search) ?>">
        <select name="status" class="form-control" style="max-width:160px;">
            <option value="">All Status</option>
            <option value="In Stock" <?= $filter === 'In Stock' ? 'selected' : '' ?>>In Stock</option>
            <option value="Low Stock" <?= $filter === 'Low Stock' ? 'selected' : '' ?>>Low Stock</option>
            <option value="Out of Stock" <?= $filter === 'Out of Stock' ? 'selected' : '' ?>>Out of Stock</option>
        </select>
        <button class="btn btn-primary" type="submit">&#128269; Search</button>
        <?php if ($search || $filter): ?>
        <a href="index.php" class="btn btn-secondary">Clear</a>
        <?php endif; ?>
    </form>

    <div class="card">
        <div class="card-header">
            <span class="card-title">Medicine List (<?= count($medicines) ?> records)</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Brand Name</th>
                        <th>Generic Name</th>
                        <th>Category</th>
                        <th>Form</th>
                        <th>Strength</th>
                        <th>Unit Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Rx?</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($medicines)): ?>
                    <tr><td colspan="11" class="text-center text-muted" style="padding:24px;">No medicines found.</td></tr>
                <?php else: ?>
                <?php foreach ($medicines as $i => $med): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= e($med['medicine_name']) ?></strong></td>
                        <td class="text-muted"><?= e($med['generic_name']) ?></td>
                        <td><?= e($med['category']) ?></td>
                        <td><?= e($med['dosage_form']) ?></td>
                        <td><?= e($med['strength'] ?? '—') ?></td>
                        <td>&#2547;<?= number_format($med['unit_price'], 2) ?></td>
                        <td><?= $med['total_stock'] ?> <small class="text-muted">(min: <?= $med['reorder_level'] ?>)</small></td>
                        <td>
                            <?php
                            $badgeClass = match($med['stock_status']) {
                                'In Stock'     => 'badge-success',
                                'Low Stock'    => 'badge-warning',
                                'Out of Stock' => 'badge-danger',
                                default        => 'badge-secondary'
                            };
                            ?>
                            <span class="badge <?= $badgeClass ?>"><?= e($med['stock_status']) ?></span>
                        </td>
                        <td><?= $med['is_prescription_required'] ?? 0 ? '<span class="badge badge-info">Rx</span>' : '<span class="badge badge-secondary">OTC</span>' ?></td>
                        <td>
                            <a href="edit.php?id=<?= $med['medicine_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete.php?id=<?= $med['medicine_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this medicine?')">Del</a>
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
