<?php
require_once 'config.php';
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function valid_id($v) { return filter_var($v, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) !== false; }

$id = $_GET['id'] ?? $_POST['id'] ?? '';
if (!valid_id($id)) exit('Record not found. <a href="index.php">Back</a>');
$s=$pdo->prepare("SELECT * FROM equipment WHERE id=:id"); $s->execute(['id'=>$id]); $existing=$s->fetch();
if (!$existing) exit('Record not found. <a href="index.php">Back</a>');
$data=[]; foreach (["equipment_name", "brand", "storage_location", "quantity"] as $field) $data[$field]=$existing[$field];
$errors=[];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!valid_id($_POST['id'] ?? '') || (int)$_POST['id'] !== (int)$id) $errors[] = 'Invalid record ID.';
    $data['equipment_name'] = trim((string)($_POST['equipment_name'] ?? ''));
    if ($data['equipment_name'] === '') $errors[] = 'Equipment Name is required.';
    if (mb_strlen($data['equipment_name']) > 150) $errors[] = 'Equipment Name must not exceed 150 characters.';
    $data['brand'] = trim((string)($_POST['brand'] ?? ''));
    if ($data['brand'] === '') $errors[] = 'Brand is required.';
    if (mb_strlen($data['brand']) > 100) $errors[] = 'Brand must not exceed 100 characters.';
    $data['storage_location'] = trim((string)($_POST['storage_location'] ?? ''));
    if ($data['storage_location'] === '') $errors[] = 'Storage Location is required.';
    if (mb_strlen($data['storage_location']) > 50) $errors[] = 'Storage Location must not exceed 50 characters.';
    $data['quantity'] = trim((string)($_POST['quantity'] ?? ''));
    if ($data['quantity'] === '') $errors[] = 'Quantity is required.';
    if ($data['quantity'] !== '' && !preg_match('/^(0|[1-9][0-9]*)$/', $data['quantity'])) $errors[] = 'Quantity must be a whole number greater than or equal to zero.';
    if (!$errors) {
        $s=$pdo->prepare("UPDATE equipment SET equipment_name = :equipment_name, brand = :brand, storage_location = :storage_location, quantity = :quantity WHERE id=:id");
        $data['id']=$id; $s->execute($data);
        header('Location: index.php'); exit;
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Edit Record</title></head><body>
<h1>Edit Record</h1>
<?php if ($errors): ?><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
<form method="post"><input type="hidden" name="id" value="<?= h($id) ?>"><p><label>Equipment Name: <input type="text" name="equipment_name" value="<?= h($data['equipment_name'] ?? '') ?>" maxlength="150" required></label></p>
<p><label>Brand: <input type="text" name="brand" value="<?= h($data['brand'] ?? '') ?>" maxlength="100" required></label></p>
<p><label>Storage Location: <input type="text" name="storage_location" value="<?= h($data['storage_location'] ?? '') ?>" maxlength="50" required></label></p>
<p><label>Quantity: <input type="number" name="quantity" value="<?= h($data['quantity'] ?? '') ?>" min="0" step="1" required></label></p><button type="submit">Save</button></form>
<p><a href="index.php">Cancel / Back to List</a></p></body></html>
