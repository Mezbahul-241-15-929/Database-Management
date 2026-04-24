<?php
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'New Sale';

$customers     = dbSelect("SELECT id, name, phone FROM customers ORDER BY name");
$employees     = dbSelect("SELECT id, name FROM employees WHERE is_active = 1 ORDER BY name");
$prescriptions = dbSelect("SELECT p.id, c.name AS customer_name, p.issue_date, p.doctor_name
                            FROM prescriptions p JOIN customers c ON p.customer_id = c.id
                            WHERE p.expiry_date >= CURDATE() ORDER BY p.issue_date DESC");
$medicines     = dbSelect("SELECT medicine_id AS id, medicine_name AS name, unit_price, total_stock
                            FROM vw_stock_summary WHERE total_stock > 0 ORDER BY medicine_name");

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerId     = $_POST['customer_id']     ? (int)$_POST['customer_id']     : null;
    $employeeId     = (int)($_POST['employee_id'] ?? 0);
    $prescriptionId = $_POST['prescription_id'] ? (int)$_POST['prescription_id'] : null;
    $paymentMethod  = $_POST['payment_method']  ?? 'Cash';
    $discount       = (float)($_POST['discount_amount'] ?? 0);
    $items          = $_POST['items'] ?? [];

    if ($employeeId === 0)  $errors[] = 'Please select a cashier.';
    if (empty($items))      $errors[] = 'Add at least one medicine to the sale.';

    if (empty($errors)) {
        $subtotal = 0;
        $lineItems = [];
        foreach ($items as $item) {
            $medId = (int)$item['medicine_id'];
            $qty   = (int)$item['quantity'];
            $price = (float)$item['unit_price'];
            $disc  = (float)($item['discount_percent'] ?? 0);
            if ($medId === 0 || $qty <= 0) continue;
            $lineSubtotal = round($qty * $price * (1 - $disc / 100), 2);
            $subtotal    += $lineSubtotal;
            $lineItems[]  = [$medId, $qty, $price, $disc, $lineSubtotal];
        }

        if (empty($lineItems)) { $errors[] = 'No valid items added.'; }
        else {
            $total = max(0, $subtotal - $discount);

            try {
                $pdo = getPDO();
                $pdo->beginTransaction();

                $pdo->prepare("INSERT INTO sales (customer_id, employee_id, prescription_id, subtotal, discount_amount, total_amount, payment_method)
                               VALUES (?,?,?,?,?,?,?)")
                    ->execute([$customerId, $employeeId, $prescriptionId, $subtotal, $discount, $total, $paymentMethod]);
                $saleId = $pdo->lastInsertId();

                $stmt = $pdo->prepare("INSERT INTO sale_items (sale_id, medicine_id, quantity, unit_price, discount_percent, subtotal) VALUES (?,?,?,?,?,?)");
                foreach ($lineItems as $li) {
                    $stmt->execute(array_merge([$saleId], $li));
                }
                $pdo->commit();
                header('Location: view.php?id=' . $saleId . '&msg=Sale+recorded+successfully.');
                exit;
            } catch (\PDOException $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                $errors[] = 'Error: ' . $e->getMessage();
            }
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<div class="main-content">
    <div class="page-header">
        <div><div class="page-title">&#43; New Sale</div><div class="page-subtitle">Record a medicine sale</div></div>
        <a href="index.php" class="btn btn-secondary">&#8592; Back</a>
    </div>

    <?php foreach ($errors as $err): ?><div class="alert alert-danger">&#9888; <?= e($err) ?></div><?php endforeach; ?>

    <form method="post" id="saleForm">
        <div class="dash-grid">
            <!-- Sale Header -->
            <div class="card">
                <div class="card-header"><span class="card-title">Sale Information</span></div>
                <div class="card-body">
                    <div class="form-grid" style="grid-template-columns:1fr 1fr;">
                        <div class="form-group">
                            <label class="form-label">Customer</label>
                            <select name="customer_id" class="form-control">
                                <option value="">Walk-in Customer</option>
                                <?php foreach ($customers as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= e($c['name']) ?> (<?= e($c['phone']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Cashier / Employee *</label>
                            <select name="employee_id" class="form-control" required>
                                <option value="">-- Select --</option>
                                <?php foreach ($employees as $emp): ?>
                                <option value="<?= $emp['id'] ?>"><?= e($emp['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Prescription (optional)</label>
                            <select name="prescription_id" class="form-control">
                                <option value="">No Prescription (OTC)</option>
                                <?php foreach ($prescriptions as $p): ?>
                                <option value="<?= $p['id'] ?>">#<?= $p['id'] ?> — <?= e($p['customer_name']) ?> (Dr. <?= e($p['doctor_name']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-control">
                                <option>Cash</option><option>Card</option><option>Mobile</option><option>Credit</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Discount (&#2547;)</label>
                            <input type="number" name="discount_amount" class="form-control" step="0.01" min="0" value="0" id="discountInput" oninput="calcTotal()">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Totals -->
            <div class="card">
                <div class="card-header"><span class="card-title">&#128200; Sale Summary</span></div>
                <div class="card-body">
                    <table style="width:100%;">
                        <tr><td>Subtotal:</td><td class="text-right"><strong id="subtotalDisplay">&#2547;0.00</strong></td></tr>
                        <tr><td>Discount:</td><td class="text-right text-danger" id="discountDisplay">-&#2547;0.00</td></tr>
                        <tr style="border-top:2px solid #dadce0;font-size:18px;">
                            <td><strong>Total:</strong></td>
                            <td class="text-right"><strong id="totalDisplay">&#2547;0.00</strong></td>
                        </tr>
                    </table>
                    <div class="form-actions mt-2">
                        <button type="submit" class="btn btn-success" style="width:100%;justify-content:center;padding:12px;">&#128176; Confirm Sale</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Medicine Items -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">&#128138; Medicine Items</span>
                <button type="button" class="btn btn-primary btn-sm" onclick="addItem()">&#43; Add Item</button>
            </div>
            <div class="card-body">
                <table id="itemsTable" style="width:100%;border-collapse:collapse;">
                    <thead>
                        <tr>
                            <th style="padding:8px;background:#f8f9fc;font-weight:600;color:#5f6368;">Medicine</th>
                            <th style="padding:8px;background:#f8f9fc;font-weight:600;color:#5f6368;width:100px;">Qty</th>
                            <th style="padding:8px;background:#f8f9fc;font-weight:600;color:#5f6368;width:110px;">Unit Price</th>
                            <th style="padding:8px;background:#f8f9fc;font-weight:600;color:#5f6368;width:90px;">Disc%</th>
                            <th style="padding:8px;background:#f8f9fc;font-weight:600;color:#5f6368;width:110px;">Subtotal</th>
                            <th style="padding:8px;background:#f8f9fc;width:60px;"></th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody"></tbody>
                </table>
                <div id="noItems" style="text-align:center;padding:20px;color:#5f6368;">
                    Click <strong>+ Add Item</strong> to add medicines to this sale.
                </div>
            </div>
        </div>
    </form>
</div>

<script>
const medicines = <?= json_encode(array_map(fn($m) => ['id'=>$m['id'],'name'=>$m['name'],'price'=>(float)$m['unit_price'],'stock'=>(int)$m['total_stock']], $medicines)) ?>;
let itemCount = 0;

function addItem() {
    const body = document.getElementById('itemsBody');
    document.getElementById('noItems').style.display = 'none';
    const idx = itemCount++;
    const tr = document.createElement('tr');
    tr.id = 'item_' + idx;

    let opts = '<option value="">-- Select Medicine --</option>';
    medicines.forEach(m => {
        opts += `<option value="${m.id}" data-price="${m.price}" data-stock="${m.stock}">${m.name} (Stock: ${m.stock})</option>`;
    });

    tr.innerHTML = `
        <td style="padding:6px;">
            <select name="items[${idx}][medicine_id]" class="form-control" onchange="onMedChange(this,${idx})" required>
                ${opts}
            </select>
        </td>
        <td style="padding:6px;">
            <input type="number" name="items[${idx}][quantity]" id="qty_${idx}" class="form-control" min="1" value="1" oninput="calcRow(${idx})">
        </td>
        <td style="padding:6px;">
            <input type="number" name="items[${idx}][unit_price]" id="price_${idx}" class="form-control" step="0.01" min="0" value="0" oninput="calcRow(${idx})">
        </td>
        <td style="padding:6px;">
            <input type="number" name="items[${idx}][discount_percent]" id="disc_${idx}" class="form-control" step="0.01" min="0" max="100" value="0" oninput="calcRow(${idx})">
        </td>
        <td style="padding:6px;">
            <input type="text" id="sub_${idx}" class="form-control" value="0.00" readonly style="background:#f8f9fc;">
        </td>
        <td style="padding:6px;">
            <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(${idx})">&#10005;</button>
        </td>
    `;
    body.appendChild(tr);
}

function onMedChange(sel, idx) {
    const opt = sel.options[sel.selectedIndex];
    const price = opt.dataset.price || 0;
    document.getElementById('price_' + idx).value = price;
    calcRow(idx);
}

function calcRow(idx) {
    const qty   = parseFloat(document.getElementById('qty_'   + idx)?.value) || 0;
    const price = parseFloat(document.getElementById('price_' + idx)?.value) || 0;
    const disc  = parseFloat(document.getElementById('disc_'  + idx)?.value) || 0;
    const sub   = qty * price * (1 - disc / 100);
    const el    = document.getElementById('sub_' + idx);
    if (el) el.value = sub.toFixed(2);
    calcTotal();
}

function calcTotal() {
    const rows = document.querySelectorAll('#itemsBody tr');
    let subtotal = 0;
    rows.forEach(tr => {
        const idx = tr.id.replace('item_', '');
        const sub = parseFloat(document.getElementById('sub_' + idx)?.value) || 0;
        subtotal += sub;
    });
    const discount = parseFloat(document.getElementById('discountInput').value) || 0;
    const total    = Math.max(0, subtotal - discount);
    document.getElementById('subtotalDisplay').textContent = '৳' + subtotal.toFixed(2);
    document.getElementById('discountDisplay').textContent = '-৳' + discount.toFixed(2);
    document.getElementById('totalDisplay').textContent    = '৳' + total.toFixed(2);
}

function removeItem(idx) {
    document.getElementById('item_' + idx)?.remove();
    if (document.getElementById('itemsBody').children.length === 0)
        document.getElementById('noItems').style.display = 'block';
    calcTotal();
}
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
