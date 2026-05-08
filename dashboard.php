<?php
    require_once('includes/header.php');

    // LOGIN CHECK
    if(!isset($_SESSION['customer_id'])){
        header("Location: login.php");
        exit();
    }

    $customer_id = $_SESSION['customer_id'];

    // USER DATA
    $userQuery = mysqli_query($conn, "SELECT * FROM customers WHERE id='$customer_id'");
    $user = mysqli_fetch_assoc($userQuery);
    $userEmail = $user['email'];

    // ORDERS
    $orderQuery = mysqli_query($conn, "
        SELECT * FROM orders 
        WHERE customer_id='$customer_id' 
        ORDER BY id DESC
    ");

    // STATS
    $totalOrders = mysqli_num_rows($orderQuery);

    // TOTAL SPENT
    $totalSpentRes = mysqli_query($conn, "
        SELECT SUM(total_amount) as total 
        FROM orders 
        WHERE customer_id='$customer_id' 
    ");
    $totalSpent = mysqli_fetch_assoc($totalSpentRes)['total'] ?? 0;

    // COMPLETED
    $completedRes = mysqli_query($conn, "
        SELECT COUNT(*) as total 
        FROM orders 
        WHERE customer_id='$customer_id'  AND status='completed'
    ");
    $completedOrders = mysqli_fetch_assoc($completedRes)['total'];

    // PENDING
    $pendingRes = mysqli_query($conn, "
        SELECT COUNT(*) as total 
        FROM orders 
        WHERE customer_id='$customer_id'  AND status='pending'
    ");
    $pendingOrders = mysqli_fetch_assoc($pendingRes)['total'];

?>

<style>
    
    .dashboard-wrapper {
        display: flex;
        gap: 20px;
    }

    .profile-sidebar {
        width: 300px;
        background: #fff;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        height: fit-content;
    }

    .profile-item {
        margin-bottom: 15px;
    }

    .profile-label {
        font-size: 13px;
        color: #888;
    }

    .profile-value {
        font-weight: 600;
    }

    /* RIGHT CONTENT */
    .dashboard-content {
        flex: 1;
    }

    /* STATS */
    .stat-card {
        border-radius: 12px;
        padding: 15px;
        color: #fff;
        font-size: 14px;
    }

    .stat-card h6 {
        font-size: 13px;
        margin-bottom: 5px;
    }

    .stat-card h4 {
        margin: 0;
    }

    /* COLORS */
    .bg-orders { background: #007bff; }
    .bg-money { background: #28a745; }
    .bg-completed { background: #20c997; }
    .bg-pending { background: #ffc107; color: #000; }

    /* ORDERS */
    .order-card {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        margin-top: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .table th {
        background: #212529;
        color: #fff;
    }

    .badge {
        padding: 6px 10px;
        font-size: 12px;
    }

</style>

<div class="container mt-4">

<div class="dashboard-wrapper">

    <!-- PROFILE -->
    <div class="profile-sidebar">

        <h4 class="mb-3">👤 My Profile</h4>

        <div class="profile-item">
            <div class="profile-label">Name</div>
            <div class="profile-value"><?php echo $user['name']; ?></div>
        </div>

        <div class="profile-item">
            <div class="profile-label">Email</div>
            <div class="profile-value"><?php echo $user['email']; ?></div>
        </div>

        <div class="profile-item">
            <div class="profile-label">Phone</div>
            <div class="profile-value"><?php echo $user['phone']; ?></div>
        </div>

        <div class="profile-item">
            <div class="profile-label">Address</div>
            <div class="profile-value"><?php echo $user['address']; ?></div>
        </div>

        <a href="edit_profile" class="btn btn-dark w-100 mt-3">
            <i class="bi bi-pencil-square"></i> Edit Profile
        </a>

    </div>

    <!-- RIGHT -->
    <div class="dashboard-content">

        <!-- SMALL STATS -->
        <div class="row g-3">

            <div class="col-md-3">
                <div class="stat-card bg-orders">
                    <h6>Total Orders</h6>
                    <h4><?php echo $totalOrders; ?></h4>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card bg-money">
                    <h6>Total Spent</h6>
                    <h4>₹<?php echo number_format($totalSpent); ?></h4>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card bg-completed">
                    <h6>Completed Orders</h6>
                    <h4><?php echo $completedOrders; ?></h4>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card bg-pending">
                    <h6>Pending Orders</h6>
                    <h4><?php echo $pendingOrders; ?></h4>
                </div>
            </div>

        </div>

        <!-- ORDERS -->
        <div class="order-card">

        <a href="order_history" class="btn btn-primary mb-3">
            View Full Order History
        </a>

            <h5 class="mb-3">📦 My Orders</h5>

            <?php if(mysqli_num_rows($orderQuery) > 0): ?>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>#Order ID</th>
                            <th>Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php 
                    mysqli_data_seek($orderQuery, 0);
                    while($order = mysqli_fetch_assoc($orderQuery)): 
                    ?>

                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td>₹<?php echo number_format($order['total_amount'], 0); ?></td>
                            <td><?php echo $order['payment_method']; ?></td>

                            <td>
                                <span class="badge 
                                <?php 
                                    if($order['status'] == 'pending') echo 'bg-warning';
                                    elseif($order['status'] == 'completed') echo 'bg-success';
                                    else echo 'bg-secondary';
                                ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>

                            <td><?php echo date("d M Y", strtotime($order['created_at'])); ?></td>
                        </tr>

                    <?php endwhile; ?>

                    </tbody>
                </table>
            </div>

            <?php else: ?>
                <p class="text-muted">No orders found.</p>
            <?php endif; ?>

        </div>

    </div>

</div>

</div>

<?php require_once('includes/footer.php'); ?>