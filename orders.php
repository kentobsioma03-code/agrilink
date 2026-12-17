<?php require 'inc.php'; need();
$me = $_SESSION['u']; $col = $me['role'] === 'buyer' ? 'buyer_id' : 'farmer_id';
$st = $db->prepare("SELECT o.*, l.product, b.name AS buyer, f.name AS farmer FROM orders o JOIN listings l ON l.id=o.listing_id JOIN users b ON b.id=o.buyer_id JOIN users f ON f.id=o.farmer_id WHERE o.$col=? ORDER BY o.created_at DESC");
$st->bind_param('i', $me['id']); $st->execute(); $rows = $st->get_result();
head('Orders'); ?>
<h2>Orders</h2>
<?php if (isset($_GET['m'])) echo '<div class="msg '.($_GET['t']??'ok').'">'.e($_GET['m']).'</div>'; ?>
<table><tr><th>#</th><th>Product</th><th><?= $me['role']==='buyer' ? 'Farmer' : 'Buyer' ?></th><th>Qty (kg)</th><th>Total</th><th>Status</th><th></th></tr>
<?php if (!$rows->num_rows) echo '<tr><td colspan="7">No orders yet.</td></tr>';
while ($r = $rows->fetch_assoc()): ?>
<tr><td><?= $r['id'] ?></td><td><?= e($r['product']) ?></td><td><?= e($me['role']==='buyer' ? $r['farmer'] : $r['buyer']) ?></td><td><?= $r['qty'] ?></td><td>₱<?= number_format($r['total'],2) ?></td>
<td><?= $r['status']==='escrow' ? 'In escrow' : 'Delivered, paid' ?></td>
<td><?php if ($me['role']==='buyer' && $r['status']==='escrow'): ?><form method="post" action="confirm.php"><input type="hidden" name="order_id" value="<?= $r['id'] ?>"><button>Confirm delivery</button></form><?php endif; ?></td></tr>
<?php endwhile; ?></table>
<?php foot();
