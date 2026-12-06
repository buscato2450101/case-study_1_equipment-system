<?php
require_once 'config.php';
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function valid_id($v) { return filter_var($v, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) !== false; }

$records = $pdo->query("SELECT * FROM equipment ORDER BY id DESC")->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Equipment Information System</title></head><body>
<h1>Equipment Information System</h1><p><a href="create.php">Add New Record</a></p>
<?php if (!$records): ?><p>No records found.</p><?php else: ?>
<table border="1" cellpadding="8" cellspacing="0"><thead><tr><th>ID</th><th>Equipment Name</th><th>Brand</th><th>Storage Location</th><th>Quantity</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($records as $record): ?><tr><td><?= h($record['id']) ?></td><td><?= h($record['equipment_name']) ?></td><td><?= h($record['brand']) ?></td><td><?= h($record['storage_location']) ?></td><td><?= h($record['quantity']) ?></td>
<td><a href="view.php?id=<?= h($record['id']) ?>">View</a> |
<a href="edit.php?id=<?= h($record['id']) ?>">Edit</a> |
<a href="delete.php?id=<?= h($record['id']) ?>">Delete</a></td></tr><?php endforeach; ?>
</tbody></table><?php endif; ?></body></html>
