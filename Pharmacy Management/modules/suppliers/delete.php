<?php
require_once __DIR__ . '/../../config/db.php';
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    try {
        dbExecute("DELETE FROM suppliers WHERE id = ?", [$id]);
        header('Location: index.php?msg=' . urlencode('Supplier deleted.'));
    } catch (\PDOException $e) {
        header('Location: index.php?msg=' . urlencode('Cannot delete: supplier has purchase orders.'));
    }
} else { header('Location: index.php'); }
exit;
