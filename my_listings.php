<?php require 'inc.php'; need('farmer');
$st = $db->prepare('SELECT * FROM listings WHERE farmer_id=? ORDER BY created_at DESC'); $st->bind_param('i', $_SESSION['u']['id']); $st->execute();
$rows = $st->get_result();
head('My Listings'); ?>
<h2>My listings</h2>
<?php if (isset($_GET['m'])) echo '<div class="msg '.($_GET['t']??'ok').'">'.e($_GET['m']).'</div>'; ?>
<table><tr><th>Product</th><th>Location</th><th>Stock (kg)</th><th>₱/kg</th><th>Actions</th></tr>
<?php if (!$rows->num_rows) echo '<tr><td colspan="5">No listings yet. <a href="add_listing.php">Add your first one.</a></td></tr>';
while ($r = $rows->fetch_assoc()): ?>
<tr><td><?= e($r['product']) ?></td><td><?= e($r['location']) ?></td><td><?= $r['quantity'] ?></td><td><?= number_format($r['price'],2) ?></td>
<td><a class="btn" href="edit_listing.php?id=<?= $r['id'] ?>">Edit</a>
<form method="post" action="delete_listing.php" onsubmit="return confirm('Delete this listing?')"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="danger">Delete</button></form></td></tr>
<?php endwhile; ?></table>
<?php foot();
