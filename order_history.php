<?php
    require_once('includes/header.php');
    require_once('includes/db.php');

    // LOGIN CHECK
    if(!isset($_SESSION['customer_id'])){
        header("Location: login.php");
        exit();
    }

    $customer_id = $_SESSION['customer_id'];

    // FETCH ORDERS
    $orderQuery = $conn->prepare("
        SELECT * FROM orders 
        WHERE customer_id = ? 
        ORDER BY created_at DESC
    ");
    $orderQuery->bind_param("i", $customer_id);
    $orderQuery->execute();
    $orders = $orderQuery->get_result();
?>

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="text-center mb-4">📦 My Order History</h2>

        <?php if($orders->num_rows > 0){ ?>

        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while($order = $orders->fetch_assoc()){ ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>

                        <td>
                            <?php echo date("d M Y, h:i A", strtotime($order['created_at'])); ?>
                        </td>

                        <td>₹<?php echo number_format($order['total_amount'], 0); ?></td>

                        <td>
                            <?php 
                                $status = $order['status'];
                                if($status == 'Pending'){
                                    echo "<span class='badge bg-warning text-dark'>Pending</span>";
                                } elseif($status == 'Completed'){
                                    echo "<span class='badge bg-success'>Completed</span>";
                                } else {
                                    echo "<span class='badge bg-secondary'>$status</span>";
                                }
                            ?>
                        </td>

                        <td>
                            <a href="order_success?order_id=<?php echo $order['id']; ?>" 
                               class="btn btn-sm btn-primary">
                                View Details
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <?php } else { ?>

            <p class="text-center text-muted">No orders found 😔</p>

        <?php } ?>

        <div class="text-center mt-4">
            <a href="menu" class="btn btn-success">
                Order Now 🍽
            </a>
        </div>

    </div>

</div>

<style>
    .card {
        border-radius: 15px;
    }

    .table td, .table th {
        vertical-align: middle;
    }

    .badge {
        font-size: 14px;
        padding: 6px 10px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .card {
            padding: 20px;
        }
    }
</style>

<?php require_once('includes/footer.php'); ?>