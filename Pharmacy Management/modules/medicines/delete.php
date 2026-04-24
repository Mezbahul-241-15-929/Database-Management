<?php
require_once __DIR__ . '/../../config/db.php';
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    try {
        dbExecute("DELETE FROM medicines WHERE id = ?", [$id]);
        header('Location: index.php?msg=' . urlencode('Medicine deleted.'));
    } catch (\PDOException $e) {
        header('Location: index.php?msg=' . urlencode('Cannot delete: medicine is used in sales or purchases.'));
    }
} else {
    header('Location: index.php');
}
exit;
