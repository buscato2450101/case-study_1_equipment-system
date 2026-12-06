<?php
require_once 'config.php';
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function valid_id($v) { return filter_var($v, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) !== false; }

$id = $_GET['id'] ?? $_POST['id'] ?? '';
if (!valid_id($id)) exit('Record not found. <a href="index.php">Back</a>');
$s=$pdo->prepare("SELECT * FROM equipment WHERE id=:id"); $s->execute(['id'=>$id]); $record=$s->fetch();
if (!$record) exit('Record not found. <a href="index.php">Back</a>');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s=$pdo->prepare("DELETE FROM equipment WHERE id=:id"); $s->execute(['id'=>$id]);
    header('Location: index.php'); exit;
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Confirm Delete</title></head><body>
<h1>Confirm Deletion</h1><p>Are you sure you want to delete this record?</p>
<p><strong>ID:</strong> <?= h($record['id']) ?></p><p><strong>Equipment Name:</strong> <?= h($record['equipment_name']) ?></p><p><strong>Storage Location:</strong> <?= h($record['storage_location']) ?></p>
<form method="post"><input type="hidden" name="id" value="<?= h($id) ?>"><button type="submit">Confirm Delete</button></form>
<p><a href="index.php">Cancel</a></p></body></html>
