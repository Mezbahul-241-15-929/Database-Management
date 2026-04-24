<?php
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'Edit Medicine';

$id = (int)($_GET['id'] ?? 0);
$medicine = dbSelectOne("SELECT * FROM medicines WHERE id = ?", [$id]);
if (!$medicine) { header('Location: index.php'); exit; }

$categories    = dbSelect("SELECT id, name FROM categories ORDER BY name");
$manufacturers = dbSelect("SELECT id, name FROM manufacturers ORDER BY name");
$dosageForms   = dbSelect("SELECT id, form_name FROM dosage_forms ORDER BY form_name");

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name'                     => trim($_POST['name'] ?? ''),
        'generic_name'             => trim($_POST['generic_name'] ?? ''),
        'category_id'              => (int)($_POST['category_id'] ?? 0),
        'manufacturer_id'          => (int)($_POST['manufacturer_id'] ?? 0),
        'dosage_form_id'           => (int)($_POST['dosage_form_id'] ?? 0),
        'strength'                 => trim($_POST['strength'] ?? ''),
        'unit_price'               => (float)($_POST['unit_price'] ?? 0),
        'reorder_level'            => (int)($_POST['reorder_level'] ?? 50),
        'is_prescription_required' => isset($_POST['is_prescription_required']) ? 1 : 0,
        'description'              => trim($_POST['description'] ?? ''),
    ];

    if ($data['name'] === '')          $errors[] = 'Brand name is required.';
    if ($data['generic_name'] === '')  $errors[] = 'Generic name is required.';
    if ($data['unit_price'] <= 0)      $errors[] = 'Unit price must be greater than 0.';

    if (empty($errors)) {
        dbExecute("UPDATE medicines SET name=?, generic_name=?, category_id=?, manufacturer_id=?,
                   dosage_form_id=?, strength=?, unit_price=?, reorder_level=?,
                   is_prescription_required=?, description=? WHERE id=?",
            [$data['name'], $data['generic_name'], $data['category_id'], $data['manufacturer_id'],
             $data['dosage_form_id'], $data['strength'], $data['unit_price'], $data['reorder_level'],
             $data['is_prescription_required'], $data['description'], $id]
        );
        header('Location: index.php?msg=' . urlencode('Medicine updated successfully.'));
        exit;
    }
    $medicine = array_merge($medicine, $data);
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<div class="main-content">
    <div class="page-header">
        <div>
            <div class="page-title">&#9999; Edit Medicine</div>
            <div class="page-subtitle"><?= e($medicine['name']) ?></div>
        </div>
        <a href="index.php" class="btn btn-secondary">&#8592; Back</a>
    </div>
    <?php foreach ($errors as $err): ?>
    <div class="alert alert-danger">&#9888; <?= e($err) ?></div>
    <?php endforeach; ?>
    <div class="card">
        <div class="card-header"><span class="card-title">Update Details</span></div>
        <div class="card-body">
            <form method="post">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Brand Name *</label>
                        <input type="text" name="name" class="form-control" required value="<?= e($medicine['name']) ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Generic Name *</label>
                        <input type="text" name="generic_name" class="form-control" required value="<?= e($medicine['generic_name']) ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-control">
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $medicine['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Manufacturer</label>
                        <select name="manufacturer_id" class="form-control">
                            <?php foreach ($manufacturers as $mfr): ?>
                            <option value="<?= $mfr['id'] ?>" <?= $medicine['manufacturer_id'] == $mfr['id'] ? 'selected' : '' ?>><?= e($mfr['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Dosage Form</label>
                        <select name="dosage_form_id" class="form-control">
                            <?php foreach ($dosageForms as $df): ?>
                            <option value="<?= $df['id'] ?>" <?= $medicine['dosage_form_id'] == $df['id'] ? 'selected' : '' ?>><?= e($df['form_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Strength</label>
                        <input type="text" name="strength" class="form-control" value="<?= e($medicine['strength'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Unit Price (&#2547;)</label>
                        <input type="number" name="unit_price" class="form-control" step="0.01" min="0" value="<?= $medicine['unit_price'] ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Reorder Level</label>
                        <input type="number" name="reorder_level" class="form-control" min="0" value="<?= $medicine['reorder_level'] ?>">
                    </div>
                    <div class="form-group" style="grid-column:span 2;">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"><?= e($medicine['description'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Prescription Required?</label>
                        <label style="display:flex;align-items:center;gap:8px;margin-top:8px;cursor:pointer;">
                            <input type="checkbox" name="is_prescription_required" value="1" <?= $medicine['is_prescription_required'] ? 'checked' : '' ?>>
                            <span>Yes — Rx Only</span>
                        </label>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">&#128190; Update Medicine</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
