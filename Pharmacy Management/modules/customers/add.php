<?php
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'Add Customer';
$errors = [];
$data   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name'          => trim($_POST['name'] ?? ''),
        'phone'         => trim($_POST['phone'] ?? ''),
        'email'         => trim($_POST['email'] ?? ''),
        'address'       => trim($_POST['address'] ?? ''),
        'gender'        => $_POST['gender'] ?? '',
        'date_of_birth' => $_POST['date_of_birth'] ?? '',
    ];
    if ($data['name'] === '')  $errors[] = 'Name is required.';
    if ($data['phone'] === '') $errors[] = 'Phone is required.';

    if (empty($errors)) {
        try {
            dbExecute("INSERT INTO customers (name, phone, email, address, gender, date_of_birth) VALUES (?,?,?,?,?,?)",
                [$data['name'], $data['phone'], $data['email'] ?: null, $data['address'] ?: null,
                 $data['gender'] ?: null, $data['date_of_birth'] ?: null]);
            header('Location: index.php?msg=' . urlencode('Customer added successfully.'));
            exit;
        } catch (\PDOException $e) {
            $errors[] = 'Phone number already registered.';
        }
    }
}
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<div class="main-content">
    <div class="page-header">
        <div><div class="page-title">&#43; Add Customer</div></div>
        <a href="index.php" class="btn btn-secondary">&#8592; Back</a>
    </div>
    <?php foreach ($errors as $err): ?><div class="alert alert-danger">&#9888; <?= e($err) ?></div><?php endforeach; ?>
    <div class="card"><div class="card-header"><span class="card-title">Customer Details</span></div>
        <div class="card-body">
            <form method="post">
                <div class="form-grid">
                    <div class="form-group"><label class="form-label">Full Name *</label><input type="text" name="name" class="form-control" required value="<?= e($data['name'] ?? '') ?>"></div>
                    <div class="form-group"><label class="form-label">Phone *</label><input type="text" name="phone" class="form-control" required value="<?= e($data['phone'] ?? '') ?>"></div>
                    <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e($data['email'] ?? '') ?>"></div>
                    <div class="form-group"><label class="form-label">Gender</label>
                        <select name="gender" class="form-control">
                            <option value="">-- Select --</option>
                            <option value="Male" <?= ($data['gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= ($data['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                            <option value="Other" <?= ($data['gender'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div class="form-group"><label class="form-label">Date of Birth</label><input type="date" name="date_of_birth" class="form-control" value="<?= e($data['date_of_birth'] ?? '') ?>"></div>
                    <div class="form-group"><label class="form-label">Address</label><textarea name="address" class="form-control"><?= e($data['address'] ?? '') ?></textarea></div>
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary">&#128190; Save Customer</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
