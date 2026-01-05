<?php
include "db.php";

$notify = "";

// ADD STOCK
if (isset($_POST['add_stock'])) {

    $product_id  = mysqli_real_escape_string($conn, $_POST['product_id']);
    $supplier_id = mysqli_real_escape_string($conn, $_POST['supplier_id']);
    $quantity    = mysqli_real_escape_string($conn, $_POST['quantity']);

    // insert stock history
    $sql = "INSERT INTO stocks (product_id, supplier_id, quantity)
            VALUES ('$product_id', '$supplier_id', '$quantity')";

    if (mysqli_query($conn, $sql)) {

        // update total stock in products table
        mysqli_query($conn, "
            UPDATE products 
        SET stock_quantity = stock_quantity + $quantity
        WHERE product_id = '$product_id'
        ");

        $notify = "✔ Stock added successfully!";
    } else {
        $notify = "❌ Error adding stock!";
    }
}

// FETCH PRODUCTS
$products = mysqli_query($conn, "
    SELECT product_id, product_name
    FROM products
    ORDER BY product_name
");

// FETCH SUPPLIERS
$suppliers = mysqli_query($conn, "
    SELECT supplier_id, supplier_name
    FROM suppliers
    ORDER BY supplier_name
");

// FETCH STOCK HISTORY
$stocks = mysqli_query($conn, "
    SELECT s.stock_id, p.product_name, sp.supplier_name, s.quantity, s.date_added
    FROM stocks s
    JOIN products p ON s.product_id = p.product_id
    JOIN suppliers sp ON s.supplier_id = sp.supplier_id
    ORDER BY s.date_added DESC
");
?>

<h2>Add Stock</h2>

<?php if($notify): ?>
<div class="alert alert-success"><?= $notify ?></div>
<?php endif; ?>

<form method="post" style="max-width:500px;">
    <select name="product_id" class="form-control mb-2" required>
        <option value="">Select Product</option>
        <?php while($p = mysqli_fetch_assoc($products)) { ?>
            <option value="<?= $p['product_id'] ?>"><?= $p['product_name'] ?></option>
        <?php } ?>
    </select>

    <select name="supplier_id" class="form-control mb-2" required>
        <option value="">Select Supplier</option>
        <?php while($s = mysqli_fetch_assoc($suppliers)) { ?>
            <option value="<?= $s['supplier_id'] ?>"><?= $s['supplier_name'] ?></option>
        <?php } ?>
    </select>

    <input type="number" name="quantity" class="form-control mb-2" placeholder="Quantity" required>

    <button name="add_stock" class="btn btn-success w-100">Add Stock</button>
</form>

<hr>

<h3>Stock History</h3>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Product</th>
            <th>Supplier</th>
            <th>Quantity</th>
            <th>Date Added</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($stocks)) { ?>
        <tr>
            <td><?= $row['product_name'] ?></td>
            <td><?= $row['supplier_name'] ?></td>
            <td><?= $row['quantity'] ?></td>
            <td><?= $row['date_added'] ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>
