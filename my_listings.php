<?php

require 'inc.php';
need('farmer');

$statement = $db->prepare(
    'SELECT * FROM listings WHERE farmer_id = ? ORDER BY created_at DESC'
);
$statement->bind_param('i', $_SESSION['u']['id']);
$statement->execute();
$rows = $statement->get_result();

head('My Listings');
?>
<h2>My listings</h2>
<?php if (isset($_GET['m'])): ?>
    <div class="msg <?= e($_GET['t'] ?? 'ok') ?>">
        <?= e($_GET['m']) ?>
    </div>
<?php endif; ?>

<table>
    <tr>
        <th>Product</th>
        <th>Location</th>
        <th>Stock (kg)</th>
        <th>₱/kg</th>
        <th>Actions</th>
    </tr>
<?php if (!$rows->num_rows): ?>
    <tr>
        <td colspan="5">
            No listings yet.
            <a href="add_listing.php">Add your first one.</a>
        </td>
    </tr>
<?php endif; ?>
<?php while ($listing = $rows->fetch_assoc()): ?>
    <tr>
        <td><?= e($listing['product']) ?></td>
        <td><?= e($listing['location']) ?></td>
        <td><?= $listing['quantity'] ?></td>
        <td><?= number_format($listing['price'], 2) ?></td>
        <td>
            <a class="btn" href="edit_listing.php?id=<?= $listing['id'] ?>">Edit</a>
            <form
                method="post"
                action="delete_listing.php"
                onsubmit="return confirm('Delete this listing?')"
            >
                <input type="hidden" name="id" value="<?= $listing['id'] ?>">
                <button class="danger">Delete</button>
            </form>
        </td>
    </tr>
<?php endwhile; ?>
</table>

<?php foot(); ?>
