<?php
include "db.php";

$notify = "";
$notify_type = "success";

/* FETCH CUSTOMERS */
$customers = mysqli_query($conn, "
    SELECT customer_id, CONCAT(first_name,' ',last_name) AS name
    FROM customers
    ORDER BY name
");

/* FETCH PRODUCTS WITH STOCK */
$products = mysqli_query($conn, "
    SELECT product_id, product_name, price, stock_quantity
    FROM products
    WHERE stock_quantity > 0
    ORDER BY product_name
");

/* CREATE ORDER */
if (isset($_POST['create_order'])) {

    $customer_id = intval($_POST['customer_id']);
    $product_ids = $_POST['product_id'];
    $quantities  = $_POST['quantity'];

    mysqli_begin_transaction($conn);

    try {
        // Create order
        mysqli_query($conn, "
            INSERT INTO orders (customer_id)
            VALUES ('$customer_id')
        ");
        $order_id = mysqli_insert_id($conn);

        $total = 0;

        foreach ($product_ids as $index => $pid) {
            $pid = intval($pid);
            $qty = intval($quantities[$index]);

            if ($qty <= 0) continue;

            // get product
            $p = mysqli_fetch_assoc(mysqli_query($conn, "
                SELECT price, stock_quantity 
                FROM products 
                WHERE product_id='$pid'
            "));

            if ($qty > $p['stock_quantity']) {
                throw new Exception("Not enough stock!");
            }

            $subtotal = $p['price'] * $qty;
            $total += $subtotal;

            // insert order item
            mysqli_query($conn, "
                INSERT INTO order_items (order_id, product_id, quantity, price, subtotal)
                VALUES ('$order_id','$pid','$qty','{$p['price']}','$subtotal')
            ");

            // reduce stock
            mysqli_query($conn, "
                UPDATE products
                SET stock_quantity = stock_quantity - $qty
                WHERE product_id='$pid'
            ");
        }

        // update order total
        mysqli_query($conn, "
            UPDATE orders
            SET total_amount = '$total'
            WHERE order_id='$order_id'
        ");

        mysqli_commit($conn);
        $notify = "✔ Order created successfully!";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $notify = "❌ Error creating order!";
        $notify_type = "danger";
    }
}
?>

<h2>Create Order</h2>

<?php if($notify): ?>
<div class="alert alert-<?= $notify_type ?>"><?= $notify ?></div>
<?php endif; ?>

<form method="post">

    <!-- CUSTOMER -->
    <div class="mb-3">
        <label class="form-label">Customer</label>
        <select name="customer_id" class="form-control" required>
            <option value="">Select Customer</option>
            <?php while($c = mysqli_fetch_assoc($customers)) { ?>
                <option value="<?= $c['customer_id'] ?>">
                    <?= $c['name'] ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <!-- PRODUCTS -->
    <h4>Products</h4>

    <?php while($p = mysqli_fetch_assoc($products)) { ?>
    <div class="row mb-2">
        <div class="col-md-5">
            <?= $p['product_name'] ?> (₱<?= number_format($p['price'],2) ?>)
            <br><small>Stock: <?= $p['stock_quantity'] ?></small>
            <input type="hidden" name="product_id[]" value="<?= $p['product_id'] ?>">
        </div>
        <div class="col-md-3">
            <input type="number" name="quantity[]" class="form-control"
                   min="0" max="<?= $p['stock_quantity'] ?>" placeholder="Qty">
        </div>
    </div>
    <?php } ?>

    <button name="create_order" class="btn btn-success mt-3">
        Place Order
    </button>

</form>
