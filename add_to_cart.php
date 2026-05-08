<?php
session_start();
require_once('includes/db.php');

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $query = $conn->prepare("SELECT * FROM menu WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();

        // SESSION CART
        if(isset($_SESSION['cart'][$id])){
            $_SESSION['cart'][$id]['qty'] += 1;
        } else {
            $_SESSION['cart'][$id] = [
                "name" => $row['name'],
                "price" => $row['price'],
                "image" => $row['image'],
                "qty" => 1
            ];
        }

        // DATABASE CART (ONLY IF LOGGED IN)
        if(isset($_SESSION['customer_id'])){
            $customer_id = $_SESSION['customer_id'];

            $check = mysqli_query($conn, "SELECT * FROM cart 
                WHERE customer_id='$customer_id' AND menu_id='$id'");

            if(mysqli_num_rows($check) > 0){
                mysqli_query($conn, "UPDATE cart 
                    SET quantity = quantity + 1 
                    WHERE customer_id='$customer_id' AND menu_id='$id'");
            } else {
                mysqli_query($conn, "INSERT INTO cart (customer_id, menu_id, quantity) 
                    VALUES ('$customer_id', '$id', 1)");
            }
        }

        // ✅ CALCULATE TOTAL CART COUNT
        $totalCount = 0;
        if(!empty($_SESSION['cart'])){
            foreach($_SESSION['cart'] as $item){
                $totalCount += isset($item['qty']) ? (int)$item['qty'] : 1;
            }
        }

        // ✅ RETURN JSON (IMPORTANT)
        echo json_encode([
            "status" => "success",
            "count" => $totalCount
        ]);

    } else {
        echo json_encode([
            "status" => "error"
        ]);
    }
}
?>