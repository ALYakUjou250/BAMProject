<?php
include "db.php";

if(!isset($_GET['customer_id'])){
    echo "<div class='alert alert-warning'>No customer selected.</div>";
    exit;
}

$customer_id = intval($_GET['customer_id']);

// Fetch customer info
$customer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM customers WHERE customer_id='$customer_id'"));
if(!$customer){
    echo "<div class='alert alert-danger'>Customer not found.</div>";
    exit;
}

// Fetch loyalty transactions
$history = mysqli_query($conn, "
    SELECT * FROM loyalty_transactions 
    WHERE customer_id='$customer_id'
    ORDER BY transaction_date DESC
");
?>

<h2>Loyalty History for <?= htmlspecialchars($customer['first_name'].' '.$customer['last_name']) ?></h2>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Points Earned</th>
            <th>Points Redeemed</th>
            <th>Balance</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php if(mysqli_num_rows($history) == 0): ?>
            <tr>
                <td colspan="5">No loyalty history available.</td>
            </tr>
        <?php else: ?>
            <?php while($row = mysqli_fetch_assoc($history)): ?>
                <tr>
                    <td><?= $row['order_id'] ?? '-' ?></td>
                    <td><?= $row['points_earned'] ?></td>
                    <td><?= $row['points_redeemed'] ?></td>
                    <td><?= $row['balance'] ?></td>
                    <td><?= date("d-M-Y H:i", strtotime($row['transaction_date'])) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php endif; ?>
    </tbody>
</table>
