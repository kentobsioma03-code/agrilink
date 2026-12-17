<?php

require 'inc.php';
need();

$me = $_SESSION['u'];
$ownerColumn = $me['role'] === 'buyer' ? 'buyer_id' : 'farmer_id';

$statement = $db->prepare(
    "SELECT o.*, l.product, b.name AS buyer, f.name AS farmer
     FROM orders o
     JOIN listings l ON l.id = o.listing_id
     JOIN users b ON b.id = o.buyer_id
     JOIN users f ON f.id = o.farmer_id
     WHERE o.$ownerColumn = ?
     ORDER BY o.created_at DESC"
);
$statement->bind_param('i', $me['id']);
$statement->execute();
$rows = $statement->get_result();

head('Orders');
?>
<h2>Orders</h2>
<?php if (isset($_GET['m'])): ?>
    <div class="msg <?= e($_GET['t'] ?? 'ok') ?>">
        <?= e($_GET['m']) ?>
    </div>
<?php endif; ?>

<table>
    <tr>
        <th>#</th>
        <th>Product</th>
        <th><?= $me['role'] === 'buyer' ? 'Farmer' : 'Buyer' ?></th>
        <th>Qty (kg)</th>
        <th>Total</th>
        <th>Status</th>
        <th></th>
    </tr>
<?php if (!$rows->num_rows): ?>
    <tr>
        <td colspan="7">No orders yet.</td>
    </tr>
<?php endif; ?>
<?php while ($order = $rows->fetch_assoc()): ?>
    <tr>
        <td><?= $order['id'] ?></td>
        <td><?= e($order['product']) ?></td>
        <td>
            <?= e($me['role'] === 'buyer' ? $order['farmer'] : $order['buyer']) ?>
        </td>
        <td><?= $order['qty'] ?></td>
        <td>₱<?= number_format($order['total'], 2) ?></td>
        <td><?= $order['status'] === 'escrow' ? 'In escrow' : 'Delivered, paid' ?></td>
        <td>
            <?php if ($me['role'] === 'buyer' && $order['status'] === 'escrow'): ?>
                <form method="post" action="confirm.php">
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <button>Confirm delivery</button>
                </form>
            <?php endif; ?>
        </td>
    </tr>
<?php endwhile; ?>
</table>

<?php foot(); ?>
