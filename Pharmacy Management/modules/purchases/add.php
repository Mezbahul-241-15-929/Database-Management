<?php
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'New Purchase Order';

$suppliers = dbSelect("SELECT id, company_name FROM suppliers WHERE is_active = 1 ORDER BY company_name");
$employees = dbSelect("SELECT id, name FROM employees WHERE is_active = 1 ORDER BY name");
$medicines = dbSelect("SELECT id, name, generic_name FROM medicines ORDER BY name");

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $supplierId   = (int)($_POST['supplier_id'] ?? 0);
    $employeeId   = (int)($_POST['employee_id'] ?? 0);
    $orderDate    = $_POST['order_date']    ?? date('Y-m-d');
    $expectedDate = $_POST['expected_date'] ?? null;
    $notes        = trim($_POST['notes'] ?? '');
    $items        = $_POST['items'] ?? [];

    if ($supplierId === 0) $errors[] = 'Please select a supplier.';
    if ($employeeId === 0) $errors[] = 'Please select an employee.';
    if (empty($items))     $errors[] = 'Add at least one medicine item.';

    if (empty($errors)) {
        try {
            $pdo = getPDO();
            $pdo->beginTransaction();

            $pdo->prepare("INSERT INTO purchase_orders (supplier_id, employee_id, order_date, expected_date, notes) VALUES (?,?,?,?,?)")
                ->execute([$supplierId, $employeeId, $orderDate, $expectedDate ?: null, $notes]);
            $orderId = $pdo->lastInsertId();

            $stmt = $pdo->prepare("INSERT INTO purchase_items (purchase_order_id, medicine_id, batch_number, quantity_ordered, quantity_received, unit_cost, expiry_date) VALUES (?,?,?,?,?,?,?)");
            $anyReceived  = false;
            $allReceived  = true;
            $insertedCount = 0;
            foreach ($items as $item) {
                $medId  = (int)$item['medicine_id'];
                $batch  = trim($item['batch_number'] ?? '');
                $qtyOrd = (int)$item['quantity_ordered'];
                $qtyRec = (int)($item['quantity_received'] ?? 0);
                $cost   = (float)$item['unit_cost'];
                $expiry = $item['expiry_date'] ?? '';
                if ($medId === 0 || $qtyOrd <= 0 || $batch === '' || $expiry === '') continue;
                $stmt->execute([$orderId, $medId, $batch, $qtyOrd, $qtyRec, $cost, $expiry]);
                $insertedCount++;
                if ($qtyRec > 0)       $anyReceived = true;
                if ($qtyRec < $qtyOrd) $allReceived = false;
            }

            if ($insertedCount > 0 && $anyReceived) {
                $newStatus = $allReceived ? 'Received' : 'Partial';
                $pdo->prepare("UPDATE purchase_orders SET status=?, received_date=? WHERE id=?")
                    ->execute([$newStatus, date('Y-m-d'), $orderId]);
            }

            $pdo->commit();
            header('Location: view.php?id=' . $orderId . '&msg=Purchase+order+created.');
            exit;
        } catch (\PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errors[] = 'Error: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<div class="main-content">
    <div class="page-header">
        <div><div class="page-title">&#43; New Purchase Order</div></div>
        <a href="index.php" class="btn btn-secondary">&#8592; Back</a>
    </div>
    <?php foreach ($errors as $err): ?><div class="alert alert-danger">&#9888; <?= e($err) ?></div><?php endforeach; ?>

    <form method="post">
        <div class="card">
            <div class="card-header"><span class="card-title">Order Details</span></div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Supplier *</label>
                        <select name="supplier_id" class="form-control" required>
                            <option value="">-- Select Supplier --</option>
                            <?php foreach ($suppliers as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= e($s['company_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Created By *</label>
                        <select name="employee_id" class="form-control" required>
                            <option value="">-- Select Employee --</option>
                            <?php foreach ($employees as $e): ?>
                            <option value="<?= $e['id'] ?>"><?= e($e['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Order Date</label>
                        <input type="date" name="order_date" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Expected Delivery</label>
                        <input type="date" name="expected_date" class="form-control">
                    </div>
                    <div class="form-group" style="grid-column:span 2;">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" placeholder="Optional notes..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">&#128138; Ordered Items</span>
                <button type="button" class="btn btn-primary btn-sm" onclick="addItem()">&#43; Add Item</button>
            </div>
            <div class="card-body">
                <table style="width:100%;border-collapse:collapse;">
                    <thead><tr>
                        <th style="padding:8px;background:#f8f9fc;font-weight:600;color:#5f6368;">Medicine</th>
                        <th style="padding:8px;background:#f8f9fc;font-weight:600;color:#5f6368;width:120px;">Batch No.</th>
                        <th style="padding:8px;background:#f8f9fc;font-weight:600;color:#5f6368;width:90px;">Qty Ord.</th>
                        <th style="padding:8px;background:#f8f9fc;font-weight:600;color:#5f6368;width:90px;">Qty Rec.</th>
                        <th style="padding:8px;background:#f8f9fc;font-weight:600;color:#5f6368;width:110px;">Unit Cost (&#2547;)</th>
                        <th style="padding:8px;background:#f8f9fc;font-weight:600;color:#5f6368;width:140px;">Expiry Date</th>
                        <th style="padding:8px;background:#f8f9fc;width:50px;"></th>
                    </tr></thead>
                    <tbody id="itemsBody"></tbody>
                </table>
                <div id="noItems" style="text-align:center;padding:20px;color:#5f6368;">Click <strong>+ Add Item</strong> to add medicines.</div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">&#128190; Save Purchase Order</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
const medicines = <?= json_encode(array_map(fn($m) => ['id'=>$m['id'],'name'=>$m['name'].' ('.$m['generic_name'].')'], $medicines)) ?>;
let idx = 0;

function addItem() {
    document.getElementById('noItems').style.display = 'none';
    const tr = document.createElement('tr');
    const i  = idx++;
    let opts = '<option value="">-- Medicine --</option>';
    medicines.forEach(m => { opts += `<option value="${m.id}">${m.name}</option>`; });
    tr.innerHTML = `
        <td style="padding:6px;"><select name="items[${i}][medicine_id]" class="form-control" required>${opts}</select></td>
        <td style="padding:6px;"><input type="text" name="items[${i}][batch_number]" class="form-control" placeholder="e.g. B001" required></td>
        <td style="padding:6px;"><input type="number" name="items[${i}][quantity_ordered]" class="form-control" min="1" value="1" required></td>
        <td style="padding:6px;"><input type="number" name="items[${i}][quantity_received]" class="form-control" min="0" value="0"></td>
        <td style="padding:6px;"><input type="number" name="items[${i}][unit_cost]" class="form-control" step="0.01" min="0" value="0" required></td>
        <td style="padding:6px;"><input type="date" name="items[${i}][expiry_date]" class="form-control" required></td>
        <td style="padding:6px;"><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove();checkEmpty()">&#10005;</button></td>
    `;
    document.getElementById('itemsBody').appendChild(tr);
}

function checkEmpty() {
    if (!document.getElementById('itemsBody').children.length)
        document.getElementById('noItems').style.display = 'block';
}
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
