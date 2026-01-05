<?php
include "db.php"; // database connection

$notify = "";
$notify_type = "success";

// Handle notifications
if (isset($_GET['notify'])) {
    switch($_GET['notify']){
        case 'deleted':
            $notify = "Customer deleted successfully!";
            $notify_type = "success";
            break;
        case 'added':
            $notify = "Customer added successfully!";
            $notify_type = "success";
            break;
        case 'updated':
            $notify = "Customer updated successfully!";
            $notify_type = "success";
            break;
        case 'error_delete':
            $notify = "Error deleting customer!";
            $notify_type = "danger";
            break;
    }
}



// Add new customer
if (isset($_POST['add_customer'])) {
    $first_name = mysqli_real_escape_string($conn, $_POST["first_name"]);
    $last_name  = mysqli_real_escape_string($conn, $_POST["last_name"]);
    $gender     = mysqli_real_escape_string($conn, $_POST["gender"]);
    $birth_date = mysqli_real_escape_string($conn, $_POST["birth_date"]);
    $city       = mysqli_real_escape_string($conn, $_POST["city"]);

    $sql = "INSERT INTO customers (first_name, last_name, gender, birth_date, city, loyalty_points)
            VALUES ('$first_name','$last_name','$gender','$birth_date','$city',0)";
    if (mysqli_query($conn, $sql)) {
      
    } else {
        $notify = "Error: " . mysqli_error($conn);
        $notify_type = "danger";
    }
}

// Edit customer
if (isset($_POST['edit_customer'])) {
    $id         = mysqli_real_escape_string($conn, $_POST['id']);
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name  = mysqli_real_escape_string($conn, $_POST['last_name']);
    $gender     = mysqli_real_escape_string($conn, $_POST['gender']);
    $birth_date = mysqli_real_escape_string($conn, $_POST['birth_date']);
    $city       = mysqli_real_escape_string($conn, $_POST['city']);

    $sql = "UPDATE customers 
            SET first_name='$first_name', last_name='$last_name', gender='$gender', birth_date='$birth_date', city='$city'
            WHERE customer_id='$id'";
    if (mysqli_query($conn, $sql)) {
        header("Location: ?page=add_customer&notify=updated");
        exit();
    } else {
        $notify = "Error: " . mysqli_error($conn);
        $notify_type = "danger";
    }
}

if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);

    // Optionally check loyalty transactions to avoid FK error
    $check = mysqli_query($conn, "SELECT * FROM loyalty_transactions WHERE customer_id='$id'");
    if(mysqli_num_rows($check) > 0){
        header("Location: ?page=add_customer&notify=error_delete");
        exit();
    }

    if (mysqli_query($conn, "DELETE FROM customers WHERE customer_id='$id'")) {
      
    } else {
        header("Location: ?page=add_customer&notify=error_delete");
        exit();
    }
}

// Fetch customers
$result = mysqli_query($conn, "SELECT * FROM customers ORDER BY customer_id DESC");
?>

<div class="container mt-4">
<h2>Add Customer</h2>

<?php if($notify): ?>
<div class="alert alert-<?= $notify_type ?> alert-dismissible fade show" role="alert">
    <?= $notify ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form method="post" class="mb-4" style="max-width: 500px;">
    <input type="text" name="first_name" placeholder="First Name" class="form-control mb-2" required>
    <input type="text" name="last_name" placeholder="Last Name" class="form-control mb-2" required>
    <input type="text" name="gender" placeholder="Gender" class="form-control mb-2" required>
    <input type="text" name="birth_date" id="birthday" placeholder="Birthday" class="form-control mb-2" required>
    <input type="text" name="city" placeholder="City" class="form-control mb-2" required>
    <button type="submit" name="add_customer" class="btn btn-success w-100">Add Customer</button>
</form>

<h2>Customer List</h2>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Gender</th>
            <th>Birthday</th>
            <th>City</th>
            <th>Loyalty Points</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['customer_id'] ?></td>
            <td><?= $row['first_name'] ?></td>
            <td><?= $row['last_name'] ?></td>
            <td><?= $row['gender'] ?></td>
            <td><?= date("d-M-Y", strtotime($row['birth_date'])) ?></td>
            <td><?= $row['city'] ?></td>
            <td><?= $row['loyalty_points'] ?></td>
            <td>
                <button class="btn btn-primary btn-sm" 
                    onclick="editCustomer(
                        <?= $row['customer_id'] ?>,
                        '<?= addslashes($row['first_name']) ?>',
                        '<?= addslashes($row['last_name']) ?>',
                        '<?= addslashes($row['gender']) ?>',
                        '<?= $row['birth_date'] ?>',
                        '<?= addslashes($row['city']) ?>'
                    )">Edit</button>
                <a href="?page=add_customer&delete=<?= $row['customer_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this customer?')">Delete</a>
                <button class="btn btn-info btn-sm" onclick="showLoyaltyHistory(<?= $row['customer_id'] ?>, '<?= addslashes($row['first_name']." ".$row['last_name']) ?>')">Points History</button>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
</div>

<!-- Edit Customer Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title">Edit Customer</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="id" id="edit_id">
            <input type="text" name="first_name" id="edit_first_name" class="form-control mb-2" required>
            <input type="text" name="last_name" id="edit_last_name" class="form-control mb-2" required>
            <input type="text" name="gender" id="edit_gender" class="form-control mb-2" required>
            <input type="text" name="birth_date" id="edit_birth_date" class="form-control mb-2" required>
            <input type="text" name="city" id="edit_city" class="form-control mb-2" required>
        </div>
        <div class="modal-footer">
          <button type="submit" name="edit_customer" class="btn btn-primary">Save Changes</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Loyalty History Modal -->
<div class="modal fade" id="loyaltyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Loyalty Points History</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="loyaltyBody">
            <!-- AJAX content will load here -->
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
    </div>
  </div>
</div>

<!-- JS & Flatpickr -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
flatpickr("#birthday", {dateFormat:"Y-m-d", altInput:true, altFormat:"d-M-Y", allowInput:true});
flatpickr("#edit_birth_date", {dateFormat:"Y-m-d", altInput:true, altFormat:"d-M-Y", allowInput:true});

// Open edit modal
function editCustomer(id, first, last, gender, birth, city){
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_first_name').value = first;
    document.getElementById('edit_last_name').value = last;
    document.getElementById('edit_gender').value = gender;
    document.getElementById('edit_birth_date').value = birth;
    document.getElementById('edit_city').value = city;
    var editModal = new bootstrap.Modal(document.getElementById('editModal'));
    editModal.show();
}

function showLoyaltyHistory(customer_id, customer_name){
    $('#loyaltyBody').html('<p>Loading...</p>');
    var modal = new bootstrap.Modal(document.getElementById('loyaltyModal'));
    modal.show();

    $.get('fetch_loyal_history.php', {customer_id: customer_id}, function(data){
        $('#loyaltyBody').html('<h6>Customer: '+customer_name+'</h6>'+data);
    });
}

</script>
