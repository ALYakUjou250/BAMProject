<?php
include "db.php";

$order_id = intval($_POST['order_id']);
$customer_id = intval($_POST['customer_id']);
$status = $_POST['payment_status'];
$method = $_POST['payment_method'];
$redeem_points = isset($_POST['redeem_points']) ? intval($_POST['redeem_points']) : 0;

// Get order info
$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT total_amount, points_redeemed FROM orders WHERE order_id='$order_id'"));
$original_amount = $order['total_amount']; // original total
$already_redeemed = $order['points_redeemed'] ?? 0; // check if points already redeemed
$final_amount = $original_amount;

// Insert or update payment
$payment_exist = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM payments WHERE order_id='$order_id'"));
if($payment_exist){
    mysqli_query($conn, "UPDATE payments 
        SET payment_status='$status', payment_method='$method', payment_date=NOW()
        WHERE order_id='$order_id'");
} else {
    mysqli_query($conn, "INSERT INTO payments (order_id, payment_status, payment_method, payment_date)
        VALUES ('$order_id','$status','$method',NOW())");
}

// Loyalty / Redeem Logic
$cust = mysqli_fetch_assoc(mysqli_query($conn, "SELECT loyalty_points FROM customers WHERE customer_id='$customer_id'"));
$current_points = $cust['loyalty_points'];

$points_earned = 0;
$points_redeemed = 0;

if($status == 'Paid'){

    // --- Redeem points (only once per order) ---
    if($redeem_points > 0 && $current_points >= $redeem_points && $already_redeemed == 0){
        $points_redeemed = $redeem_points;
        $current_points -= $redeem_points;

        // Apply discount
        if($redeem_points == 100) $final_amount -= 5;
        if($redeem_points == 300) $final_amount -= 10;
        if($redeem_points == 500) $final_amount -= 20;

        if($final_amount < 0) $final_amount = 0;

        // Update the order's total_amount and mark points_redeemed
        mysqli_query($conn, "UPDATE orders 
            SET total_amount='$final_amount', points_redeemed='$points_redeemed'
            WHERE order_id='$order_id'");
    }

    // --- Earn points: 1 point per $2 spent on final amount ---
    $points_earned = floor($final_amount / 2);
    $current_points += $points_earned;

    // Update customer's points
    mysqli_query($conn, "UPDATE customers SET loyalty_points='$current_points' WHERE customer_id='$customer_id'");

    // Insert transaction log
    mysqli_query($conn, "INSERT INTO loyalty_transactions
        (customer_id, order_id, points_earned, points_redeemed, balance)
        VALUES ('$customer_id','$order_id','$points_earned','$points_redeemed','$current_points')");
}

echo "success";
