<?php

require 'inc.php';
need('farmer');

$id = (int) ($_POST['id'] ?? 0);
$farmerId = $_SESSION['u']['id'];

$statement = $db->prepare('SELECT COUNT(*) AS order_count FROM orders WHERE listing_id = ?');
$statement->bind_param('i', $id);
$statement->execute();
$orderCount = $statement->get_result()->fetch_assoc()['order_count'];

if ($orderCount > 0) {
    header(
        'Location: my_listings.php?t=err&m=' .
        'Cannot+delete+a+listing+that+has+orders.+Set+its+stock+to+0+instead.'
    );
    exit;
}

$statement = $db->prepare('DELETE FROM listings WHERE id = ? AND farmer_id = ?');
$statement->bind_param('ii', $id, $farmerId);
$statement->execute();

header('Location: my_listings.php?m=Listing+deleted');
exit;
