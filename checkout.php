<?php
    session_start();
    require_once('includes/db.php');

    /* ================= FUNCTION ================= */
    function formatIndianPrice($num){
        $num = (string)$num;
        if(strlen($num) <= 3) return $num;

        $last3 = substr($num, -3);
        $rest = substr($num, 0, -3);
        $rest = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest);

        return $rest . "," . $last3;
    }

    /* ================= CART ================= */
    // FIX: Replaced ?? with ternary for PHP compatibility
    $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

    if(empty($cart)){
        echo "<h3 class='text-center mt-5'>Cart is empty</h3>";
        exit();
    }

    $isLoggedIn = isset($_SESSION['customer_id']);

    $name = $phone = $email = $address = "";

    /* ================= PREFILL ================= */
    if($isLoggedIn){
        $user_id = $_SESSION['customer_id'];
        $res = mysqli_query($conn, "SELECT * FROM customers WHERE id='$user_id'");
        $user = mysqli_fetch_assoc($res);

        $name = $user['name'];
        $phone = $user['phone'];
        $email = $user['email'];
        $address = $user['address'];
    }

    /* ================= TOTAL ================= */
    $total = 0;
    foreach($cart as $item){
        // FIX: Replaced ?? with ternary
        $qty = isset($item['qty']) ? $item['qty'] : 1;
        $total += $item['price'] * $qty;
    }

    /* ================= PLACE ORDER ================= */
    if(isset($_POST['place_order'])){

        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $address = mysqli_real_escape_string($conn, $_POST['address']);
        $payment_method = $_POST['payment_method'];

        if(!$isLoggedIn){
            // FIX: Replaced ?? with ternary
            $password = isset($_POST['password']) ? $_POST['password'] : '';

            $check = mysqli_query($conn, "SELECT * FROM customers WHERE email='$email'");
            
            if(mysqli_num_rows($check) > 0){
                $user = mysqli_fetch_assoc($check);
                $_SESSION['customer_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $user_id = $user['id'];
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                mysqli_query($conn, "INSERT INTO customers (name, phone, email, password, address) 
                                    VALUES ('$name','$phone','$email','$hashedPassword','$address')");

                $user_id = mysqli_insert_id($conn);
                $_SESSION['customer_id'] = $user_id;
                $_SESSION['user_name'] = $name;
            }

        } else {
            $user_id = $_SESSION['customer_id'];

            mysqli_query($conn, "UPDATE customers 
                                SET name='$name', phone='$phone', email='$email', address='$address' 
                                WHERE id='$user_id'");

            $_SESSION['user_name'] = $name;
        }

        $stmt = $conn->prepare("INSERT INTO orders 
        (customer_id, customer_name, phone, email, address, total_amount, payment_method, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
            
        $stmt->bind_param("issssds", $user_id, $name, $phone, $email, $address, $total, $payment_method);
        $stmt->execute();

        $order_id = $conn->insert_id;

        foreach($cart as $id => $item){
            // FIX: Replaced ?? with ternary
            $qty = isset($item['qty']) ? $item['qty'] : 1;
            $price = $item['price'];

            $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, menu_id, quantity, price) 
                                    VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("iiid", $order_id, $id, $qty, $price);
            $stmt2->execute();
        }

        unset($_SESSION['cart']);

        // Clear cart from database also
        mysqli_query($conn, "DELETE FROM cart WHERE customer_id='$user_id'");

        header("Location: order_success?order_id=".$order_id);
        exit();
    }

    require_once('includes/header.php');
?>

<div class="container mt-5 mb-5">
    <h3 class="text-center mb-4"><b>🧾 Checkout</b></h3>

    <p style="color:#666; font-size:14px;">
        Fields marked with <span style="color:red">*</span> are required
    </p>

    <div class="row">
        <!-- FORM -->
        <div class="col-md-6">
            <form method="POST" id="checkoutForm">

                <div class="mb-3">
                    <label><b>Name</b> <span style="color:red">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="Enter your name" value="<?php echo $name; ?>">
                </div>

                <div class="mb-3">
                    <label><b>Phone</b> <span style="color:red">*</span></label>
                    <input type="text" name="phone" class="form-control" required placeholder="Enter phone number" pattern="[0-9]{10}" maxlength="10"
                        value="<?php echo $phone; ?>">
                </div>

                <div class="mb-3">
                    <label><b>Email</b> <span style="color:red">*</span></label>
                    <input type="email" name="email" class="form-control" required placeholder="Enter your email" value="<?php echo $email; ?>">
                </div>

                <?php if(!$isLoggedIn){ ?>
                <div class="mb-3">
                    <label><b>Password</b> <span style="color:red">*</span></label>
                    <input type="password" name="password" class="form-control" required placeholder="Enter password">
                </div>
                <?php } ?>

                <div class="mb-3">
                    <label><b>Address</b> <span style="color:red">*</span></label>
                    <textarea name="address" class="form-control" required placeholder="Enter your address"><?php echo $address; ?></textarea>
                </div>

                <button type="submit" name="place_order" id="placeOrderBtn"
                    class="btn btn-success w-100 mt-3 mb-4" disabled>
                    <b>Place Order</b>
                </button>

                <?php if(!$isLoggedIn){ ?>
                <div class="text-center mt-2">
                    <div style="color:#555; font-size:14px;">Already have an account?</div>
                    <a href="login?redirect=checkout" style="font-weight:600; text-decoration:none;">
                        Login
                    </a>
                </div>
                <?php } ?>

            </form>
        </div>

        <!-- SUMMARY -->
        <div class="col-md-6">
            <h5><b>Order Summary</b></h5>

            <ul class="list-group mb-3">
                <?php foreach($cart as $item){ 
                    $qty = isset($item['qty']) ? $item['qty'] : 1;
                    $itemTotal = $item['price'] * $qty;
                ?>
                <li class="list-group-item d-flex justify-content-between">
                    <?php echo $item['name']; ?> (x<?php echo $qty; ?>)
                    <span>₹<?php echo formatIndianPrice($itemTotal); ?></span>
                </li>
                <?php } ?>
            </ul>

            <h5 class="mb-4">Total: ₹<?php echo formatIndianPrice($total); ?></h5>

            <div class="card p-3">
                <h6><b>Select Payment Method</b> <span style="color:red">*</span></h6>

                <select name="payment_method" form="checkoutForm" 
                    class="form-control mt-2" id="paymentSelect" required>
                    <option value="">Choose Payment Option</option>
                    <option value="COD">💵 Cash on Delivery</option>
                    <option value="UPI">📱 UPI</option>
                    <option value="Card">💳 Credit / Debit Card</option>
                    <option value="NetBanking">🏦 Net Banking</option>
                </select>

                <div id="paymentIcon" class="mt-3 text-center" style="font-size:28px;"></div>
            </div>
        </div>

    </div>
</div>

<script>
    const isLoggedIn = <?php echo json_encode($isLoggedIn); ?>;

    const form = document.getElementById('checkoutForm');
    const inputs = form.querySelectorAll('input, textarea');
    const btn = document.getElementById('placeOrderBtn');
    const phoneInput = document.querySelector('input[name="phone"]');
    const paymentSelect = document.querySelector('select[name="payment_method"]');

    phoneInput.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    function checkForm(){
        let valid = true;

        if(isLoggedIn){
            if(paymentSelect.value === ""){
                valid = false;
            }
        } else {
            inputs.forEach(input => {
                if(input.hasAttribute('required') && input.value.trim() === ''){
                    valid = false;
                }
            });

            if(phoneInput.value.length !== 10){
                valid = false;
            }

            if(paymentSelect.value === ""){
                valid = false;
            }
        }

        btn.disabled = !valid;
    }

    inputs.forEach(input => {
        input.addEventListener('keyup', checkForm);
        input.addEventListener('change', checkForm);
    });

    paymentSelect.addEventListener('change', checkForm);
    window.addEventListener('load', checkForm);
</script>

<?php require_once('includes/footer.php'); ?>