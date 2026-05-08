<?php
    session_start();
    require_once('includes/db.php');

    // POST (manual qty update)
    if(isset($_POST['id']) && isset($_POST['qty'])){
        $id = $_POST['id'];
        $qty = max(1, intval($_POST['qty']));

        if(isset($_SESSION['cart'][$id])){
            $_SESSION['cart'][$id]['qty'] = $qty;
        }

        // ✅ UPDATE DB
        if(isset($_SESSION['customer_id'])){
            $customer_id = $_SESSION['customer_id'];

            mysqli_query($conn, "UPDATE cart 
                SET quantity='$qty' 
                WHERE customer_id='$customer_id' AND menu_id='$id'");
        }

        header("Location: cart");
        exit();
    }

    // GET (increase/decrease)
    if(isset($_GET['id']) && isset($_GET['action'])){
        $id = $_GET['id'];

        if($_GET['action'] == 'increase'){
            $_SESSION['cart'][$id]['qty']++;
        }
        elseif($_GET['action'] == 'decrease'){
            $_SESSION['cart'][$id]['qty']--;
            if($_SESSION['cart'][$id]['qty'] < 1){
                $_SESSION['cart'][$id]['qty'] = 1;
            }
        }

        // UPDATE DB
        if(isset($_SESSION['customer_id'])){
            $customer_id = $_SESSION['customer_id'];
            $qty = $_SESSION['cart'][$id]['qty'];

            mysqli_query($conn, "UPDATE cart 
                SET quantity='$qty' 
                WHERE customer_id='$customer_id' AND menu_id='$id'");
        }

        header("Location: cart");
        exit();
    }
?>