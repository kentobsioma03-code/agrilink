<?php require 'inc.php'; need('farmer');
$id = (int)($_POST['id'] ?? 0); $fid = $_SESSION['u']['id'];
$st = $db->prepare('SELECT COUNT(*) c FROM orders WHERE listing_id=?'); $st->bind_param('i', $id); $st->execute();
if ($st->get_result()->fetch_assoc()['c'] > 0) { header('Location: my_listings.php?t=err&m=Cannot+delete+a+listing+that+has+orders.+Set+its+stock+to+0+instead.'); exit; }
$st = $db->prepare('DELETE FROM listings WHERE id=? AND farmer_id=?'); $st->bind_param('ii', $id, $fid); $st->execute();
header('Location: my_listings.php?m=Listing+deleted');
