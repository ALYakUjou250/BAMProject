<?php
include "db.php";

$notify = ""; 
$notify_type = "success";

// Add new supplier
if (isset($_POST['add_supplier'])) {
    $name = mysqli_real_escape_string($conn, $_POST["supplier_name"]);
    $contact = mysqli_real_escape_string($conn, $_POST["contact_number"]);
    $city = mysqli_real_escape_string($conn, $_POST["city"]);

    $sql = "INSERT INTO suppliers (supplier_name, contact_number, city)
            VALUES ('$name','$contact','$city')";

    if (mysqli_query($conn, $sql)) {
       
    } else {
        $notify = "Error: " . mysqli_error($conn);
        $notify_type = "danger";
    }
}

// Edit supplier
if (isset($_POST['edit_supplier'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST["supplier_name"]);
    $contact = mysqli_real_escape_string($conn, $_POST["contact_number"]);
    $city = mysqli_real_escape_string($conn, $_POST["city"]);

    $sql = "UPDATE suppliers 
            SET supplier_name='$name', contact_number='$contact', city='$city'
            WHERE supplier_id='$id'";

    if (mysqli_query($conn, $sql)) {
        
    } else {
        $notify = "Error: " . mysqli_error($conn);
        $notify_type = "danger";
    }
}

// Delete supplier
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    if (mysqli_query($conn, "DELETE FROM suppliers WHERE supplier_id='$id'")) {
       
    } else {
        $notify = "Error deleting supplier!";
        $notify_type = "danger";
    }
}

// Notification from URL
if (isset($_GET['notify'])) {
    switch($_GET['notify']){
        case 'added': $notify="Supplier added successfully!"; break;
        case 'updated': $notify="Supplier updated successfully!"; break;
        case 'deleted': $notify="Supplier deleted successfully!"; break;
    }
}

// Fetch all suppliers
$result = mysqli_query($conn, "SELECT * FROM suppliers ORDER BY supplier_id DESC");
?>

<h2>Add Supplier</h2>

<!-- Notification -->
<?php if($notify): ?>
<div class="alert alert-<?= $notify_type ?> alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3" role="alert" style="z-index:9999;">
    <?= $notify ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<!-- Add Supplier Form -->
<form method="post" class="mb-4" style="max-width: 400px;">
    <input type="text" name="supplier_name" placeholder="Supplier Name" class="form-control mb-2" required>
    <input type="text" name="contact_number" placeholder="Contact Number" class="form-control mb-2" required>
    <input type="text" name="city" placeholder="City" class="form-control mb-2" required>
    <button type="submit" name="add_supplier" class="btn btn-success w-100">Add Supplier</button>
</form>

<h2>Supplier List</h2>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Supplier Name</th>
            <th>Contact Number</th>
            <th>City</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['supplier_id'] ?></td>
            <td><?= $row['supplier_name'] ?></td>
            <td><?= $row['contact_number'] ?></td>
            <td><?= $row['city'] ?></td>
            <td>
                <button class="btn btn-primary btn-sm" onclick="editSupplier(<?= $row['supplier_id'] ?>,'<?= $row['supplier_name'] ?>','<?= $row['contact_number'] ?>','<?= $row['city'] ?>')">Edit</button>
                <a href="?page=add_supplier&delete=<?= $row['supplier_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this supplier?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<!-- Edit Modal -->
<div id="editModal" class="modal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title">Edit Supplier</h5>
          <button type="button" class="btn-close" onclick="closeModal()"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="id" id="edit_id">
            <input type="text" name="supplier_name" id="edit_supplier_name" class="form-control mb-2" required>
            <input type="text" name="contact_number" id="edit_contact_number" class="form-control mb-2" required>
            <input type="text" name="city" id="edit_city" class="form-control mb-2" required>
        </div>
        <div class="modal-footer">
          <button type="submit" name="edit_supplier" class="btn btn-primary">Save Changes</button>
          <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// Open edit modal
function editSupplier(id, name, contact, city) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_supplier_name').value = name;
    document.getElementById('edit_contact_number').value = contact;
    document.getElementById('edit_city').value = city;
    document.getElementById('editModal').style.display = 'block';
}

// Close modal
function closeModal() {
    document.getElementById('editModal').style.display = 'none';
}

// Auto-hide notification after 4 seconds
setTimeout(() => {
    const alert = document.querySelector('.alert');
    if(alert){
        alert.classList.remove('show');
        alert.classList.add('hide');
    }
}, 4000);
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
