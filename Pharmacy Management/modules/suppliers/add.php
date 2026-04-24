<?php
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'Add Supplier';
$errors = [];
$data   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'company_name'   => trim($_POST['company_name'] ?? ''),
        'contact_person' => trim($_POST['contact_person'] ?? ''),
        'phone'          => trim($_POST['phone'] ?? ''),
        'email'          => trim($_POST['email'] ?? ''),
        'address'        => trim($_POST['address'] ?? ''),
        'city'           => trim($_POST['city'] ?? ''),
    ];
    if ($data['company_name'] === '') $errors[] = 'Company name is required.';
    if ($data['phone'] === '')        $errors[] = 'Phone is required.';

    if (empty($errors)) {
        dbExecute("INSERT INTO suppliers (company_name, contact_person, phone, email, address, city) VALUES (?,?,?,?,?,?)",
            array_values($data));
        header('Location: index.php?msg=' . urlencode('Supplier added successfully.'));
        exit;
    }
}
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<div class="main-content">
    <div class="page-header">
        <div><div class="page-title">&#43; Add Supplier</div></div>
        <a href="index.php" class="btn btn-secondary">&#8592; Back</a>
    </div>
    <?php foreach ($errors as $errMsg): ?><div class="alert alert-danger">&#9888; <?= e($errMsg) ?></div><?php endforeach; ?>
    <div class="card">
        <div class="card-header"><span class="card-title">Supplier Details</span></div>
        <div class="card-body">
            <form method="post">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Company Name *</label>
                        <input type="text" name="company_name" class="form-control" required value="<?= e($data['company_name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Contact Person</label>
                        <input type="text" name="contact_person" class="form-control" value="<?= e($data['contact_person'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone *</label>
                        <input type="text" name="phone" class="form-control" required value="<?= e($data['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= e($data['email'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" value="<?= e($data['city'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control"><?= e($data['address'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary">&#128190; Save Supplier</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
