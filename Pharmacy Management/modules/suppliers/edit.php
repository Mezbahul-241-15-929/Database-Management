<?php
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'Edit Supplier';
$id = (int)($_GET['id'] ?? 0);
$supplier = dbSelectOne("SELECT * FROM suppliers WHERE id = ?", [$id]);
if (!$supplier) { header('Location: index.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $supplier['company_name']   = trim($_POST['company_name'] ?? '');
    $supplier['contact_person'] = trim($_POST['contact_person'] ?? '');
    $supplier['phone']          = trim($_POST['phone'] ?? '');
    $supplier['email']          = trim($_POST['email'] ?? '');
    $supplier['address']        = trim($_POST['address'] ?? '');
    $supplier['city']           = trim($_POST['city'] ?? '');
    $supplier['is_active']      = isset($_POST['is_active']) ? 1 : 0;

    if ($supplier['company_name'] === '') $errors[] = 'Company name is required.';
    if (empty($errors)) {
        dbExecute("UPDATE suppliers SET company_name=?, contact_person=?, phone=?, email=?, address=?, city=?, is_active=? WHERE id=?",
            [$supplier['company_name'], $supplier['contact_person'], $supplier['phone'],
             $supplier['email'], $supplier['address'], $supplier['city'], $supplier['is_active'], $id]);
        header('Location: index.php?msg=' . urlencode('Supplier updated.'));
        exit;
    }
}
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<div class="main-content">
    <div class="page-header">
        <div><div class="page-title">&#9999; Edit Supplier</div><div class="page-subtitle"><?= e($supplier['company_name']) ?></div></div>
        <a href="index.php" class="btn btn-secondary">&#8592; Back</a>
    </div>
    <?php foreach ($errors as $err): ?><div class="alert alert-danger">&#9888; <?= e($err) ?></div><?php endforeach; ?>
    <div class="card"><div class="card-header"><span class="card-title">Update Details</span></div>
        <div class="card-body">
            <form method="post">
                <div class="form-grid">
                    <div class="form-group"><label class="form-label">Company Name *</label><input type="text" name="company_name" class="form-control" required value="<?= e($supplier['company_name']) ?>"></div>
                    <div class="form-group"><label class="form-label">Contact Person</label><input type="text" name="contact_person" class="form-control" value="<?= e($supplier['contact_person'] ?? '') ?>"></div>
                    <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?= e($supplier['phone']) ?>"></div>
                    <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e($supplier['email'] ?? '') ?>"></div>
                    <div class="form-group"><label class="form-label">City</label><input type="text" name="city" class="form-control" value="<?= e($supplier['city'] ?? '') ?>"></div>
                    <div class="form-group"><label class="form-label">Address</label><textarea name="address" class="form-control"><?= e($supplier['address'] ?? '') ?></textarea></div>
                    <div class="form-group"><label class="form-label">Status</label>
                        <label style="display:flex;align-items:center;gap:8px;margin-top:8px;cursor:pointer;">
                            <input type="checkbox" name="is_active" value="1" <?= $supplier['is_active'] ? 'checked' : '' ?>> Active
                        </label>
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary">&#128190; Update</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
