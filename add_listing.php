<?php require 'inc.php'; need('farmer');
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $p = trim($_POST['product']); $q = (int)$_POST['quantity']; $pr = (float)$_POST['price']; $loc = trim($_POST['location']);
  if ($p === '' || $loc === '' || $q < 1 || $pr <= 0) { $msg = '<div class="msg err">Enter a product, location, quantity above 0, and price above 0.</div>'; }
  else {
    $st = $db->prepare('INSERT INTO listings(farmer_id,product,quantity,price,location) VALUES(?,?,?,?,?)');
    $st->bind_param('isids', $_SESSION['u']['id'], $p, $q, $pr, $loc); $st->execute();
    header('Location: my_listings.php?m=Listing+added'); exit;
  }
}
head('Add Listing'); ?>
<h2>Add produce listing</h2><?= $msg ?>
<form class="box" method="post">
  <label>Product</label><input name="product" required>
  <label>Quantity (kg)</label><input type="number" name="quantity" min="1" required>
  <label>Price per kg (₱)</label><input type="number" step="0.01" name="price" min="0.01" required>
  <label>Farm location</label><input name="location" required>
  <button>Save listing</button>
</form>
<?php foot();
