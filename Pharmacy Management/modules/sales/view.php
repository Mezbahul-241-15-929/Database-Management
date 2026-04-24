<?php
require_once __DIR__ . '/../../config/db.php';
$pageTitle = 'Sale Receipt';
$id   = (int)($_GET['id'] ?? 0);
$sale = dbSelectOne("
    SELECT s.*, COALESCE(c.name,'Walk-in') AS customer_name, c.phone AS customer_phone,
           e.name AS cashier_name, p.doctor_name
    FROM   sales s
    LEFT JOIN customers c     ON s.customer_id     = c.id
    JOIN   employees e        ON s.employee_id     = e.id
    LEFT JOIN prescriptions p ON s.prescription_id = p.id
    WHERE  s.id = ?
", [$id]);
if (!$sale) { header('Location: index.php'); exit; }

$items = dbSelect("
    SELECT si.quantity, si.unit_price, si.discount_percent, si.subtotal,
           m.name AS medicine_name, m.generic_name
    FROM   sale_items si
    JOIN   medicines m ON si.medicine_id = m.id
    WHERE  si.sale_id = ?
", [$id]);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<div class="main-content">
    <div class="page-header no-print">
        <div>
            <div class="page-title">Sale Receipt</div>
            <div class="page-subtitle">Receipt #<?= str_pad($id, 6, '0', STR_PAD_LEFT) ?></div>
        </div>
        <div class="d-flex gap-1">
            <a href="index.php" class="btn btn-secondary">&#8592; Back</a>
            <button onclick="window.print()" class="btn btn-primary">&#128438; Print</button>
        </div>
    </div>

    <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">&#10003; <?= e($_GET['msg']) ?></div>
    <?php endif; ?>

    <div class="card" style="max-width:680px;margin:0 auto;">
        <!-- Receipt Header -->
        <div class="receipt-header">
            <div class="receipt-logo">&#9764; PharmaSys</div>
            <div class="receipt-sub">Pharmacy Management System &mdash; Official Receipt</div>
        </div>

        <div class="card-body">
            <!-- Meta info -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:22px;">
                <div>
                    <div style="font-size:11px;font-weight:600;text-transform:uppercase;color:var(--muted);margin-bottom:4px;">Bill To</div>
                    <div style="font-weight:600;font-size:15px;"><?= e($sale['customer_name']) ?></div>
                    <?php if ($sale['customer_phone']): ?>
                    <div style="color:var(--muted);font-size:13px;"><?= e($sale['customer_phone']) ?></div>
                    <?php endif; ?>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:11px;font-weight:600;text-transform:uppercase;color:var(--muted);margin-bottom:4px;">Receipt Details</div>
                    <div style="font-size:13px;"><strong>Receipt #:</strong> <?= str_pad($id, 6, '0', STR_PAD_LEFT) ?></div>
                    <div style="font-size:13px;"><strong>Date:</strong> <?= date('d M Y, h:i A', strtotime($sale['sale_date'])) ?></div>
                    <div style="font-size:13px;"><strong>Cashier:</strong> <?= e($sale['cashier_name']) ?></div>
                </div>
            </div>

            <?php if ($sale['doctor_name']): ?>
            <div class="alert alert-info" style="margin-bottom:18px;">
                &#128196; Prescription &mdash; Dr. <?= e($sale['doctor_name']) ?>
            </div>
            <?php endif; ?>

            <!-- Items Table -->
            <table style="width:100%;border-collapse:collapse;margin-bottom:18px;">
                <thead>
                    <tr style="background:#f7f8fc;border-bottom:2px solid var(--border);">
                        <th style="padding:9px 12px;text-align:left;font-size:11px;text-transform:uppercase;color:var(--muted);letter-spacing:.5px;">Medicine</th>
                        <th style="padding:9px 12px;text-align:center;font-size:11px;text-transform:uppercase;color:var(--muted);">Qty</th>
                        <th style="padding:9px 12px;text-align:right;font-size:11px;text-transform:uppercase;color:var(--muted);">Unit Price</th>
                        <th style="padding:9px 12px;text-align:center;font-size:11px;text-transform:uppercase;color:var(--muted);">Disc%</th>
                        <th style="padding:9px 12px;text-align:right;font-size:11px;text-transform:uppercase;color:var(--muted);">Amount</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                <tr style="border-bottom:1px solid var(--border-lt);">
                    <td style="padding:9px 12px;">
                        <div style="font-weight:600;"><?= e($item['medicine_name']) ?></div>
                        <div style="font-size:12px;color:var(--muted);"><?= e($item['generic_name']) ?></div>
                    </td>
                    <td style="padding:9px 12px;text-align:center;"><?= $item['quantity'] ?></td>
                    <td style="padding:9px 12px;text-align:right;">&#2547;<?= number_format($item['unit_price'], 2) ?></td>
                    <td style="padding:9px 12px;text-align:center;"><?= $item['discount_percent'] > 0 ? $item['discount_percent'].'%' : '&mdash;' ?></td>
                    <td style="padding:9px 12px;text-align:right;font-weight:600;">&#2547;<?= number_format($item['subtotal'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot style="border-top:2px solid var(--border);">
                    <tr>
                        <td colspan="4" style="padding:8px 12px;text-align:right;color:var(--muted);">Subtotal</td>
                        <td style="padding:8px 12px;text-align:right;">&#2547;<?= number_format($sale['subtotal'], 2) ?></td>
                    </tr>
                    <?php if ($sale['discount_amount'] > 0): ?>
                    <tr>
                        <td colspan="4" style="padding:4px 12px;text-align:right;color:var(--danger);">Discount</td>
                        <td style="padding:4px 12px;text-align:right;color:var(--danger);">-&#2547;<?= number_format($sale['discount_amount'], 2) ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr style="background:#f0f7ff;">
                        <td colspan="4" style="padding:12px;text-align:right;font-size:16px;font-weight:700;">Total</td>
                        <td style="padding:12px;text-align:right;font-size:18px;font-weight:700;color:var(--primary);">&#2547;<?= number_format($sale['total_amount'], 2) ?></td>
                    </tr>
                </tfoot>
            </table>

            <!-- Footer row -->
            <div style="display:flex;justify-content:space-between;align-items:center;padding-top:14px;border-top:1px solid var(--border);">
                <div style="display:flex;gap:8px;align-items:center;">
                    <?php
                    $sc = match($sale['payment_status']) {
                        'Paid'     => 'badge-success',
                        'Pending'  => 'badge-warning',
                        default    => 'badge-danger'
                    };
                    ?>
                    <span class="badge <?= $sc ?>"><?= e($sale['payment_status']) ?></span>
                    <span class="badge badge-secondary"><?= e($sale['payment_method']) ?></span>
                </div>
                <div style="font-size:12px;color:var(--muted);">Thank you for your visit!</div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
