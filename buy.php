<?php require 'inc.php'; need('buyer');
$lid = (int)$_POST['listing_id']; $qty = (int)$_POST['qty']; $bid = $_SESSION['u']['id'];
try {
  if ($qty < 1) throw new Exception('Quantity must be at least 1.');
  $db->begin_transaction();
  $st = $db->prepare('SELECT * FROM listings WHERE id=? FOR UPDATE'); $st->bind_param('i', $lid); $st->execute();
  $l = $st->get_result()->fetch_assoc();
  if (!$l || $l['quantity'] < $qty) throw new Exception('Not enough stock available.');
  $total = $qty * $l['price'];
  $st = $db->prepare('SELECT wallet FROM users WHERE id=? FOR UPDATE'); $st->bind_param('i', $bid); $st->execute();
  if ($st->get_result()->fetch_assoc()['wallet'] < $total) throw new Exception('Insufficient wallet balance.');
  $st = $db->prepare('UPDATE users SET wallet=wallet-? WHERE id=?'); $st->bind_param('di', $total, $bid); $st->execute();      // 1. money leaves buyer (held in escrow)
  $st = $db->prepare('UPDATE listings SET quantity=quantity-? WHERE id=?'); $st->bind_param('ii', $qty, $lid); $st->execute(); // 2. stock reduced
  $st = $db->prepare('INSERT INTO orders(listing_id,buyer_id,farmer_id,qty,total,status) VALUES(?,?,?,?,?,"escrow")');
  $st->bind_param('iiiid', $lid, $bid, $l['farmer_id'], $qty, $total); $st->execute();                                          // 3. order recorded
  $db->commit();
  header('Location: orders.php?m=Order+placed.+Payment+is+held+in+escrow+until+you+confirm+delivery.');
} catch (Throwable $ex) {
  $db->rollback();
  header('Location: dashboard.php?t=err&m='.urlencode($ex->getMessage()));
}
