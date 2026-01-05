<?php
include "db.php";

if(!isset($_GET['customer_id'])) {
    echo "<p>No customer selected.</p>";
    exit();
}

$customer_id = intval($_GET['customer_id']);

// Fetch customer info
$customer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT first_name, last_name, loyalty_points FROM customers WHERE customer_id='$customer_id'"));
if(!$customer){
    echo "<p>Customer not found.</p>";
    exit();
}

// Fetch loyalty transactions
$transactions = mysqli_query($conn, "SELECT * FROM loyalty_transactions WHERE customer_id='$customer_id' ORDER BY transaction_date DESC");

echo "<p>Current Points: <strong>{$customer['loyalty_points']}</strong></p>";

if(mysqli_num_rows($transactions) == 0){
    echo "<p>No transactions yet.</p>";
    exit();
}

// Build HTML table
echo "<table class='table table-bordered'>";
echo "<thead><tr>
        <th>Order ID</th>
        <th>Points Earned</th>
        <th>Points Redeemed</th>
        <th>Balance</th>
        <th>Date</th>
      </tr></thead><tbody>";

while($row = mysqli_fetch_assoc($transactions)){
    echo "<tr>
        <td>".($row['order_id'] ?? "-")."</td>
        <td>{$row['points_earned']}</td>
        <td>{$row['points_redeemed']}</td>
        <td>{$row['balance']}</td>
        <td>".date("d-M-Y H:i", strtotime($row['transaction_date']))."</td>
    </tr>";
}

echo "</tbody></table>";
?>
