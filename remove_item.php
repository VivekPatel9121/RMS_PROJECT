<?php
session_start();
require_once('includes/db.php');

if(isset($_GET['id'])){
    $id = $_GET['id'];

    if(isset($_SESSION['cart'][$id])){
        unset($_SESSION['cart'][$id]);

        // ✅ ALSO DELETE FROM DATABASE
        if(isset($_SESSION['customer_id'])){
            $customer_id = $_SESSION['customer_id'];

            mysqli_query($conn, "DELETE FROM cart 
                WHERE customer_id='$customer_id' AND menu_id='$id'");
        }

        // SUCCESS MESSAGE
        $_SESSION['msg'] = "Item removed from cart successfully!";
    }
}

header("Location: cart");
exit();
?>