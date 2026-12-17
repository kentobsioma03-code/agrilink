<?php require 'inc.php'; need('buyer');
$oid = (int)$_POST['order_id']; $bid = $_SESSION['u']['id'];
try {
  $db->begin_transaction();
  $st = $db->prepare('SELECT * FROM orders WHERE id=? AND buyer_id=? AND status="escrow" FOR UPDATE'); $st->bind_param('ii', $oid, $bid); $st->execute();
  $o = $st->get_result()->fetch_assoc(); if (!$o) throw new Exception('Order not found or already delivered.');
  $st = $db->prepare('UPDATE orders SET status="delivered" WHERE id=?'); $st->bind_param('i', $oid); $st->execute();
  $st = $db->prepare('UPDATE users SET wallet=wallet+? WHERE id=?'); $st->bind_param('di', $o['total'], $o['farmer_id']); $st->execute();
  $db->commit();
  header('Location: orders.php?m=Delivery+confirmed.+Payment+released+to+the+farmer.');
} catch (Throwable $ex) {
  $db->rollback();
  header('Location: orders.php?t=err&m='.urlencode($ex->getMessage()));
}
