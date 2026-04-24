<?php
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'Edit Customer';
$id = (int)($_GET['id'] ?? 0);
$customer = dbSelectOne("SELECT * FROM customers WHERE id = ?", [$id]);
if (!$customer) { header('Location: index.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer['name']          = trim($_POST['name'] ?? '');
    $customer['phone']         = trim($_POST['phone'] ?? '');
    $customer['email']         = trim($_POST['email'] ?? '');
    $customer['address']       = trim($_POST['address'] ?? '');
    $customer['gender']        = $_POST['gender'] ?? '';
    $customer['date_of_birth'] = $_POST['date_of_birth'] ?? '';
    if ($customer['name'] === '') $errors[] = 'Name is required.';
    if (empty($errors)) {
        dbExecute("UPDATE customers SET name=?,phone=?,email=?,address=?,gender=?,date_of_birth=? WHERE id=?",
            [$customer['name'], $customer['phone'], $customer['email'] ?: null, $customer['address'] ?: null,
             $customer['gender'] ?: null, $customer['date_of_birth'] ?: null, $id]);
        header('Location: index.php?msg=' . urlencode('Customer updated.'));
        exit;
    }
}
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<div class="main-content">
    <div class="page-header">
        <div><div class="page-title">&#9999; Edit Customer</div><div class="page-subtitle"><?= e($customer['name']) ?></div></div>
        <a href="index.php" class="btn btn-secondary">&#8592; Back</a>
    </div>
    <?php foreach ($errors as $err): ?><div class="alert alert-danger">&#9888; <?= e($err) ?></div><?php endforeach; ?>
    <div class="card"><div class="card-header"><span class="card-title">Update Details</span></div>
        <div class="card-body">
            <form method="post">
                <div class="form-grid">
                    <div class="form-group"><label class="form-label">Full Name *</label><input type="text" name="name" class="form-control" required value="<?= e($customer['name']) ?>"></div>
                    <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?= e($customer['phone']) ?>"></div>
                    <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e($customer['email'] ?? '') ?>"></div>
                    <div class="form-group"><label class="form-label">Gender</label>
                        <select name="gender" class="form-control">
                            <option value="">-- Select --</option>
                            <option value="Male" <?= $customer['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= $customer['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                            <option value="Other" <?= $customer['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div class="form-group"><label class="form-label">Date of Birth</label><input type="date" name="date_of_birth" class="form-control" value="<?= e($customer['date_of_birth'] ?? '') ?>"></div>
                    <div class="form-group"><label class="form-label">Address</label><textarea name="address" class="form-control"><?= e($customer['address'] ?? '') ?></textarea></div>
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
