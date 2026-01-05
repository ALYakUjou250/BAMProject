<?php
include "db.php";

$order_id = intval($_GET['order_id']);

// Order info
$order = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT o.order_id, o.total_amount, o.order_date,
           CONCAT(c.first_name,' ',c.last_name) AS customer
    FROM orders o
    JOIN customers c ON o.customer_id = c.customer_id
    WHERE o.order_id = '$order_id'
"));

// Order items
$items = mysqli_query($conn, "
    SELECT p.product_name, oi.quantity, oi.price,
           (oi.quantity * oi.price) AS subtotal
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = '$order_id'
");

// Loyalty discount
$loyal = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT points_redeemed
    FROM loyalty_transactions
    WHERE order_id = '$order_id'
    LIMIT 1
"));

$discount = 0;
if($loyal){
    if($loyal['points_redeemed'] == 100) $discount = 5;
    if($loyal['points_redeemed'] == 300) $discount = 10;
    if($loyal['points_redeemed'] == 500) $discount = 20;
}

$original_total = $order['total_amount'] + $discount;
?>

<div>
    <h5>Order #<?= $order['order_id'] ?></h5>
    <p>
        Customer: <strong><?= $order['customer'] ?></strong><br>
        Date: <?= date("M d, Y h:i A", strtotime($order['order_date'])) ?>
    </p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($items)) { ?>
            <tr>
                <td><?= $row['product_name'] ?></td>
                <td><?= $row['quantity'] ?></td>
                <td>$<?= number_format($row['price'],2) ?></td>
                <td>$<?= number_format($row['subtotal'],2) ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <div class="text-end">
        <p>Subtotal: <strong>$<?= number_format($original_total,2) ?></strong></p>
        <hr>
        <h5>Total Paid: $<?= number_format($order['total_amount'],2) ?></h5>
    </div>
</div>
