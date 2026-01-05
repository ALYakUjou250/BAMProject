<?php
include "db.php";

// Fetch all products with current stock
$products = mysqli_query($conn, "
    SELECT product_id, product_name, stock_quantity
    FROM products
    ORDER BY product_name
");
?>

<h2>Available Products</h2>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Product</th>
            <th>Current Stock</th>
        </tr>
    </thead>
    <tbody>
        <?php while($p = mysqli_fetch_assoc($products)) { ?>
        <tr>
            <td><?= $p['product_name'] ?></td>
            <td><?= $p['stock_quantity'] ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>
