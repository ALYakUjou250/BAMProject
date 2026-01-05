<?php
include "db.php";

// Notification message
$notify = "";
$notify_type = "success";

// ADD PRODUCT
if (isset($_POST['add_product'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['product_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price    = mysqli_real_escape_string($conn, $_POST['price']);
    $stock    = mysqli_real_escape_string($conn, $_POST['initial_stock']);

    $sql = "INSERT INTO products (product_name, category, price, stock_quantity) 
            VALUES ('$name','$category','$price','$stock')";

    if (mysqli_query($conn, $sql)) {
        $notify = "✔ Product added successfully!";
    } else {
        $notify = "❌ Error adding product!";
        $notify_type = "danger";
    }
}

// FETCH PRODUCTS HISTORY
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY date_added DESC");
?>

<h2>Add Product</h2>

<?php if($notify): ?>
<div class="alert alert-<?= $notify_type ?>"><?= $notify ?></div>
<?php endif; ?>

<form method="post" style="max-width:400px;" class="mb-4">
    <input type="text" name="product_name" class="form-control mb-2" placeholder="Product Name" required>
    <input type="text" name="category" class="form-control mb-2" placeholder="Category" required>
    <input type="number" step="0.01" name="price" class="form-control mb-2" placeholder="Price" required>
    <input type="number" name="initial_stock" class="form-control mb-2" placeholder="Initial Stock" required>
    <button name="add_product" class="btn btn-success w-100">Add Product</button>
</form>

<hr>

<h3>Products History</h3>
<table class="table table-bordered table-striped" id="productsTable">
    <thead>
        <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Date Added</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($p = mysqli_fetch_assoc($products)) { ?>
        <tr id="row-<?= $p['product_id'] ?>">
            <td><?= htmlspecialchars($p['product_name']) ?></td>
            <td><?= htmlspecialchars($p['category']) ?></td>
            <td><?= number_format($p['price'],2) ?></td>
            <td><?= $p['stock_quantity'] ?></td>
            <td><?= $p['date_added'] ?></td>
            <td>
                <button class="btn btn-primary btn-sm" 
                        onclick="editProduct(<?= $p['product_id'] ?>,'<?= addslashes($p['product_name']) ?>','<?= addslashes($p['category']) ?>','<?= $p['price'] ?>','<?= $p['stock_quantity'] ?>')">Edit</button>
                <button class="btn btn-danger btn-sm" onclick="deleteProduct(<?= $p['product_id'] ?>)">Delete</button>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<!-- Edit Modal -->
<div id="editModal" class="modal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" id="editForm">
        <div class="modal-header">
          <h5 class="modal-title">Edit Product</h5>
          <button type="button" class="btn-close" onclick="closeModal()"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="id" id="edit_id">
            <input type="text" name="product_name" id="edit_product_name" class="form-control mb-2" required>
            <input type="text" name="category" id="edit_category" class="form-control mb-2" required>
            <input type="number" step="0.01" name="price" id="edit_price" class="form-control mb-2" required>
            <input type="number" name="stock_quantity" id="edit_stock_quantity" class="form-control mb-2" required>
        </div>
        <div class="modal-footer">
          <button type="submit" name="edit_product" class="btn btn-primary">Save Changes</button>
          <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// Open edit modal
function editProduct(id, name, category, price, stock) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_product_name').value = name;
    document.getElementById('edit_category').value = category;
    document.getElementById('edit_price').value = price;
    document.getElementById('edit_stock_quantity').value = stock;
    document.getElementById('editModal').style.display = 'block';
}

// Close modal
function closeModal() {
    document.getElementById('editModal').style.display = 'none';
}

// Auto-hide notifications
setTimeout(() => {
    const alert = document.querySelector('.alert');
    if(alert){
        alert.classList.remove('show');
        alert.classList.add('hide');
    }
}, 4000);

// DELETE PRODUCT via AJAX
function deleteProduct(productId) {
    if(!confirm("Are you sure you want to delete this product?")) return;

    fetch('delete_product.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'product_id=' + productId
    })
    .then(res => res.text())
    .then(data => {
        if(data === 'success'){
            document.getElementById('row-' + productId).remove();
            const notify = document.createElement('div');
            notify.className = 'alert alert-success mt-2';
            notify.innerText = '✔ Product deleted successfully!';
            document.body.prepend(notify);
            setTimeout(() => notify.remove(), 4000);
        } else {
            alert('Error deleting product.');
        }
    });
}
</script>

<style>
.modal {
    display: none;
    position: fixed;
    z-index: 1050;
    top: 0; left: 0;
    width: 100%; height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.5);
    padding-top: 50px;
}
</style>
