<?php

require 'inc.php';
need();

$me = $_SESSION['u'];
$walletResult = $db->query(
    'SELECT wallet FROM users WHERE id = ' . (int) $me['id']
);
$wallet = $walletResult->fetch_assoc()['wallet'];

$rows = $db->query(
    'SELECT l.*, u.name AS farmer
     FROM listings l
     JOIN users u ON u.id = l.farmer_id
     WHERE l.quantity > 0
     ORDER BY l.created_at DESC'
);

head('Marketplace');
?>
<h2>Marketplace</h2>
<?php if (isset($_GET['m'])): ?>
    <div class="msg <?= e($_GET['t'] ?? 'ok') ?>">
        <?= e($_GET['m']) ?>
    </div>
<?php endif; ?>

<p>Wallet balance: <b>₱<?= number_format($wallet, 2) ?></b></p>

<table>
    <tr>
        <th>Product</th>
        <th>Farmer</th>
        <th>Location</th>
        <th>Stock (kg)</th>
        <th>₱/kg</th>
        <?php if ($me['role'] === 'buyer'): ?>
            <th>Order</th>
        <?php endif; ?>
    </tr>
<?php while ($r = $rows->fetch_assoc()): ?>
    <tr>
        <td><?= e($r['product']) ?></td>
        <td><?= e($r['farmer']) ?></td>
        <td><?= e($r['location']) ?></td>
        <td><?= $r['quantity'] ?></td>
        <td><?= number_format($r['price'], 2) ?></td>
        <?php if ($me['role'] === 'buyer'): ?>
            <td>
                <form method="post" action="buy.php">
                    <input type="hidden" name="listing_id" value="<?= $r['id'] ?>">
                    <input type="number" name="qty" min="1" max="<?= $r['quantity'] ?>" value="1">
                    <button>Buy</button>
                </form>
            </td>
        <?php endif; ?>
    </tr>
<?php endwhile; ?>
</table>

<?php foot(); ?>
