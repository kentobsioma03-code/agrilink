<?php require 'inc.php'; need('farmer');
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0); $fid = $_SESSION['u']['id'];
$st = $db->prepare('SELECT * FROM listings WHERE id=? AND farmer_id=?'); $st->bind_param('ii', $id, $fid); $st->execute();
$l = $st->get_result()->fetch_assoc(); if (!$l) die('Listing not found.');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $p = trim($_POST['product']); $q = (int)$_POST['quantity']; $pr = (float)$_POST['price']; $loc = trim($_POST['location']);
  if ($p !== '' && $loc !== '' && $q >= 0 && $pr > 0) {
    $st = $db->prepare('UPDATE listings SET product=?,quantity=?,price=?,location=? WHERE id=? AND farmer_id=?');
    $st->bind_param('sidsii', $p, $q, $pr, $loc, $id, $fid); $st->execute();
    header('Location: my_listings.php?m=Listing+updated'); exit;
  }
}
head('Edit Listing'); ?>
<h2>Edit listing</h2>
<form class="box" method="post"><input type="hidden" name="id" value="<?= $id ?>">
  <label>Product</label><input name="product" value="<?= e($l['product']) ?>" required>
  <label>Quantity (kg)</label><input type="number" name="quantity" min="0" value="<?= $l['quantity'] ?>" required>
  <label>Price per kg (₱)</label><input type="number" step="0.01" name="price" min="0.01" value="<?= $l['price'] ?>" required>
  <label>Farm location</label><input name="location" value="<?= e($l['location']) ?>" required>
  <button>Save changes</button> <a href="my_listings.php">Cancel</a>
</form>
<?php foot();
