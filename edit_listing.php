<?php

require 'inc.php';
need('farmer');

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$farmerId = $_SESSION['u']['id'];

$statement = $db->prepare('SELECT * FROM listings WHERE id = ? AND farmer_id = ?');
$statement->bind_param('ii', $id, $farmerId);
$statement->execute();
$listing = $statement->get_result()->fetch_assoc();

if (!$listing) {
    die('Listing not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product = trim($_POST['product']);
    $quantity = (int) $_POST['quantity'];
    $price = (float) $_POST['price'];
    $location = trim($_POST['location']);

    if ($product !== '' && $location !== '' && $quantity >= 0 && $price > 0) {
        $statement = $db->prepare(
            'UPDATE listings
             SET product = ?, quantity = ?, price = ?, location = ?
             WHERE id = ? AND farmer_id = ?'
        );
        $statement->bind_param(
            'sidsii',
            $product,
            $quantity,
            $price,
            $location,
            $id,
            $farmerId
        );
        $statement->execute();

        header('Location: my_listings.php?m=Listing+updated');
        exit;
    }
}

head('Edit Listing');
?>
<h2>Edit listing</h2>
<form class="box" method="post">
  <input type="hidden" name="id" value="<?= $id ?>">
  <label>Product</label><input name="product" value="<?= e($listing['product']) ?>" required>
  <label>Quantity (kg)</label><input type="number" name="quantity" min="0" value="<?= $listing['quantity'] ?>" required>
  <label>Price per kg (₱)</label><input type="number" step="0.01" name="price" min="0.01" value="<?= $listing['price'] ?>" required>
  <label>Farm location</label><input name="location" value="<?= e($listing['location']) ?>" required>
  <button>Save changes</button>
  <a href="my_listings.php">Cancel</a>
</form>
<?php foot();
