<?php
require_once __DIR__ . '/../../config/db.php';
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    try { dbExecute("DELETE FROM customers WHERE id = ?", [$id]); header('Location: index.php?msg=' . urlencode('Customer deleted.')); }
    catch (\PDOException $e) { header('Location: index.php?msg=' . urlencode('Cannot delete: customer has sales records.')); }
} else { header('Location: index.php'); }
exit;
