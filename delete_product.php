<?php
include "db.php";

if(isset($_POST['product_id'])){
    $id = intval($_POST['product_id']);
    if(mysqli_query($conn, "DELETE FROM products WHERE product_id='$id'")){
        echo 'success';
    } else {
        echo 'error';
    }
}
?>
