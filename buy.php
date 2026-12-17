<?php

require 'inc.php';
need('buyer');

$listingId = (int) $_POST['listing_id'];
$quantity = (int) $_POST['qty'];
$buyerId = $_SESSION['u']['id'];
try {
    if ($quantity < 1) {
        throw new Exception('Quantity must be at least 1.');
    }

    $db->begin_transaction();

    $statement = $db->prepare('SELECT * FROM listings WHERE id = ? FOR UPDATE');
    $statement->bind_param('i', $listingId);
    $statement->execute();
    $listing = $statement->get_result()->fetch_assoc();

    if (!$listing || $listing['quantity'] < $quantity) {
        throw new Exception('Not enough stock available.');
    }

    $total = $quantity * $listing['price'];

    $statement = $db->prepare('SELECT wallet FROM users WHERE id = ? FOR UPDATE');
    $statement->bind_param('i', $buyerId);
    $statement->execute();
    $wallet = $statement->get_result()->fetch_assoc()['wallet'];

    if ($wallet < $total) {
        throw new Exception('Insufficient wallet balance.');
    }

    $statement = $db->prepare('UPDATE users SET wallet = wallet - ? WHERE id = ?');
    $statement->bind_param('di', $total, $buyerId);
    $statement->execute();

    $statement = $db->prepare(
        'UPDATE listings SET quantity = quantity - ? WHERE id = ?'
    );
    $statement->bind_param('ii', $quantity, $listingId);
    $statement->execute();

    $statement = $db->prepare(
        'INSERT INTO orders (listing_id, buyer_id, farmer_id, qty, total, status)
         VALUES (?, ?, ?, ?, ?, "escrow")'
    );
    $statement->bind_param(
        'iiiid',
        $listingId,
        $buyerId,
        $listing['farmer_id'],
        $quantity,
        $total
    );
    $statement->execute();

    $db->commit();
    header(
        'Location: orders.php?' .
        'm=Order+placed.+Payment+is+held+in+escrow+until+you+confirm+delivery.'
    );
    exit;
} catch (Throwable $ex) {
    $db->rollback();
    header('Location: dashboard.php?t=err&m=' . urlencode($ex->getMessage()));
    exit;
}
