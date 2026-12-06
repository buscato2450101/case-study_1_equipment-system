<?php
require_once 'config.php';
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function valid_id($v) { return filter_var($v, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) !== false; }

$id = $_GET['id'] ?? '';
$record = false;
if (valid_id($id)) { $s=$pdo->prepare("SELECT * FROM equipment WHERE id=:id"); $s->execute(['id'=>$id]); $record=$s->fetch(); }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>View Record</title></head><body>
<h1>Record Details</h1><?php if (!$record): ?><p>Record not found.</p><?php else: ?>
<p><strong>ID:</strong> <?= h($record['id']) ?></p><p><strong>Equipment Name:</strong> <?= h($record['equipment_name']) ?></p><p><strong>Brand:</strong> <?= h($record['brand']) ?></p><p><strong>Storage Location:</strong> <?= h($record['storage_location']) ?></p><p><strong>Quantity:</strong> <?= h($record['quantity']) ?></p><?php endif; ?>
<p><a href="index.php">Back to List</a></p></body></html>
