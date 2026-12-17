<?php

require 'inc.php';
need('buyer');

$orderId = (int) $_POST['order_id'];
$buyerId = $_SESSION['u']['id'];
try {
    $db->begin_transaction();

    $statement = $db->prepare(
        'SELECT * FROM orders
         WHERE id = ? AND buyer_id = ? AND status = "escrow"
         FOR UPDATE'
    );
    $statement->bind_param('ii', $orderId, $buyerId);
    $statement->execute();
    $order = $statement->get_result()->fetch_assoc();

    if (!$order) {
        throw new Exception('Order not found or already delivered.');
    }

    $statement = $db->prepare(
        'UPDATE orders SET status = "delivered" WHERE id = ?'
    );
    $statement->bind_param('i', $orderId);
    $statement->execute();

    $statement = $db->prepare(
        'UPDATE users SET wallet = wallet + ? WHERE id = ?'
    );
    $statement->bind_param('di', $order['total'], $order['farmer_id']);
    $statement->execute();

    $db->commit();
    header(
        'Location: orders.php?' .
        'm=Delivery+confirmed.+Payment+released+to+the+farmer.'
    );
    exit;
} catch (Throwable $ex) {
    $db->rollback();
    header('Location: orders.php?t=err&m=' . urlencode($ex->getMessage()));
    exit;
}
