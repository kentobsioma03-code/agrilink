<?php

require 'inc.php';
need('farmer');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product = trim($_POST['product']);
    $quantity = (int) $_POST['quantity'];
    $price = (float) $_POST['price'];
    $location = trim($_POST['location']);

    if ($product === '' || $location === '' || $quantity < 1 || $price <= 0) {
        $message = '<div class="msg err">Enter a product, location, quantity above 0, and price above 0.</div>';
    } else {
        $statement = $db->prepare(
            'INSERT INTO listings (farmer_id, product, quantity, price, location) VALUES (?, ?, ?, ?, ?)'
        );
        $statement->bind_param(
            'isids',
            $_SESSION['u']['id'],
            $product,
            $quantity,
            $price,
            $location
        );
        $statement->execute();

        header('Location: my_listings.php?m=Listing+added');
        exit;
    }
}

head('Add Listing');
?>
<h2>Add produce listing</h2><?= $message ?>
<form class="box" method="post">
  <label>Product</label><input name="product" required>
  <label>Quantity (kg)</label><input type="number" name="quantity" min="1" required>
  <label>Price per kg (₱)</label><input type="number" step="0.01" name="price" min="0.01" required>
  <label>Farm location</label><input name="location" required>
  <button>Save listing</button>
</form>
<?php foot();
