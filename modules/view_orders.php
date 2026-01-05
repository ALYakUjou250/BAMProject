<?php
include "db.php";

// Fetch orders with payment info
$result = mysqli_query($conn, "
    SELECT 
        o.order_id,
        o.customer_id,
        CONCAT(c.first_name,' ',c.last_name) AS customer_name,
        o.total_amount,
        o.order_date,
        IFNULL(p.payment_status, 'Pending') AS payment_status,
        p.payment_method,
        p.payment_date
    FROM orders o
    JOIN customers c ON o.customer_id = c.customer_id
    LEFT JOIN payments p ON o.order_id = p.order_id
    ORDER BY o.order_date DESC
");
?>

<h2>Orders</h2>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Method</th>
            <th>Payment Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['order_id'] ?></td>
            <td><?= $row['customer_name'] ?></td>
            <td>$<?= number_format($row['total_amount'],2) ?></td>
            <td>
                <span class="badge bg-<?= 
                    $row['payment_status']=='Paid'?'success':
                    ($row['payment_status']=='Cancelled'?'danger':'warning') ?>">
                    <?= $row['payment_status'] ?>
                </span>
            </td>
            <td><?= $row['payment_method'] ?? '-' ?></td>
            <td><?= $row['payment_date'] ?? '-' ?></td>
           <td>
    <button class="btn btn-primary btn-sm editBtn"
        data-id="<?= $row['order_id'] ?>"
        data-customer="<?= $row['customer_id'] ?>"
        data-status="<?= $row['payment_status'] ?>"
        data-method="<?= $row['payment_method'] ?? '' ?>">
        Edit Payment
    </button>

    <button class="btn btn-secondary btn-sm receiptBtn"
        data-id="<?= $row['order_id'] ?>">
        Receipt
    </button>
</td>

        </tr>
    <?php } ?>
    </tbody>
</table>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Payment / Redeem Points</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="order_id">
        <input type="hidden" id="customer_id">

        <label>Status</label>
        <select id="payment_status" class="form-control mb-2">
          <option>Pending</option>
          <option>Paid</option>
          <option>Cancelled</option>
        </select>

        <label>Payment Method</label>
        <select id="payment_method" class="form-control mb-2">
          <option value="">---</option>
          <option>Cash</option>
          <option>Card</option>
          <option>Online</option>
        </select>

        <label>Redeem Points</label>
        <select id="redeem_points" class="form-control">
            <option value="0">-- None --</option>
            <option value="100">100 Points ($5)</option>
            <option value="300">300 Points ($10)</option>
            <option value="500">500 Points ($20)</option>
        </select>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button class="btn btn-success" id="savePayment">Save</button>
      </div>
    </div>
  </div>
</div>

<!-- Receipt Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Order Receipt</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="receiptBody">
        Loading...
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button class="btn btn-primary" onclick="window.print()">Print</button>
      </div>
    </div>
  </div>
</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function(){

    /* =========================
       EDIT PAYMENT MODAL
    ========================== */
    $('.editBtn').click(function(){
        $('#order_id').val($(this).data('id'));
        $('#customer_id').val($(this).data('customer'));
        $('#payment_status').val($(this).data('status'));
        $('#payment_method').val($(this).data('method'));
        $('#redeem_points').val(0);

        let modal = new bootstrap.Modal(document.getElementById('paymentModal'), {
            backdrop: 'static',
            keyboard: true
        });
        modal.show();
    });

    /* =========================
       SAVE PAYMENT
    ========================== */
    $('#savePayment').click(function(){
        $.post('update_payment.php',{
            order_id: $('#order_id').val(),
            customer_id: $('#customer_id').val(),
            payment_status: $('#payment_status').val(),
            payment_method: $('#payment_method').val(),
            redeem_points: $('#redeem_points').val()
        }, function(){
            location.reload();
        });
    });

    /* =========================
       RECEIPT MODAL
    ========================== */
    $('.receiptBtn').click(function(){
        let order_id = $(this).data('id');

        $('#receiptBody').html('<p>Loading receipt...</p>');

        let receiptModal = new bootstrap.Modal(document.getElementById('receiptModal'), {
            backdrop: true,
            keyboard: true
        });
        receiptModal.show();

        $.get('order_receipt.php', { order_id: order_id }, function(data){
            $('#receiptBody').html(data);
        });
    });

});
</script>
