<?php
    require_once('includes/header.php');
    require_once('includes/db.php');

    // Get order ID
    $order_id = isset($_GET['order_id']) ? $_GET['order_id'] : 0;

    // Fetch order details
    $orderQuery = $conn->prepare("SELECT * FROM orders WHERE id = ?");
    $orderQuery->bind_param("i", $order_id);
    $orderQuery->execute();
    $orderResult = $orderQuery->get_result();
    $order = $orderResult->fetch_assoc();

    // Fetch order items
    $itemQuery = $conn->prepare("
        SELECT oi.*, m.name, m.image 
        FROM order_items oi
        JOIN menu m ON oi.menu_id = m.id
        WHERE oi.order_id = ?
    ");
    $itemQuery->bind_param("i", $order_id);
    $itemQuery->execute();
    $items = $itemQuery->get_result();

    $total = 0;
?>

<div class="container mt-5">

    <div class="card shadow p-4">

        <div class="text-center mb-3">

        <!-- ORDER ID -->
        <h2 style="font-weight:500;">
            Order ID: #<?php echo $order_id; ?>
        </h2>

        <!-- SUCCESS -->
        <h3 class="text-success mt-2">
            <b> ✅ Order Placed Successfully! </b>
        </h3>

        <p class="mt-2">
            Thank you for your order <br>
            Your food will be delivered soon 🍕
        </p>

    </div>

    <hr>

        <!-- ITEMS -->
        <h5 class="mt-4">Ordered Details:</h5>

        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>Image</th>
                        <th>Item</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while($item = $items->fetch_assoc()){ 
                        $itemTotal = $item['price'] * $item['quantity'];
                        $total += $itemTotal;
                    ?>
                    <tr>
                        <td>
                            <div class="img-box">
                                <img src="assets/images/<?php echo $item['image']; ?>">
                            </div>
                        </td>

                        <td><?php echo $item['name']; ?></td>

                        <td>₹<?php echo number_format($item['price'], 0); ?></td>

                        <td><?php echo $item['quantity']; ?></td>

                        <td>₹<?php echo number_format($itemTotal, 0); ?></td>
                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

        <!-- TOTAL -->
        <h4 class="text-end mt-3">
            <b>Total Paid: ₹<?php echo number_format($total, 0); ?></b>
            <br>
            <small style="font-size:14px; color:#555;">
                Pay via : <?php echo $order['payment_method']; ?>
            </small>
        </h4>
        <hr>

        <div class="text-center mt-4">
            <a href="menu" class="btn btn-primary me-2">
                Order More 🍽
            </a>

            <a href="order_history" class="btn btn-outline-dark">
                View Order History 📦
            </a>
        </div>

    </div>

</div>

<style>
    .card {
        border-radius: 15px;
    }

    .img-box {
        width: 90px;
        height: 70px;
        overflow: hidden;      
        border-radius: 10px;
        margin: auto;
    }

    .img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;      
    }

    .table td, .table th {
        vertical-align: middle;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .card {
            padding: 20px;
        }

        .img-box {
            width: 70px;
            height: 55px;
        }
    }
</style>

<?php require_once('includes/footer.php'); ?>