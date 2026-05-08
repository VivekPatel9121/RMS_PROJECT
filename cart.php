<?php
    require_once('includes/header.php');

    $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();
    $total = 0;

    function formatPrice($price){
        return number_format((float)$price, 0, '.', ',');
    }

?>

<style>
    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button{ -webkit-appearance:none; margin:0; }
    input[type=number]{ -moz-appearance:textfield; }

    .cart-box, .summary-box, .empty-box{
        background:#fff;
        border-radius:18px;
        box-shadow:0 8px 24px rgba(0,0,0,0.06);
    }

    .item-img{
        width:85px;
        height:85px;
        object-fit:cover;
        border-radius:12px;
        background:#f8f9fa;
        padding:6px;
    }

    .empty-box{
        max-width:600px;
        margin:40px auto;
        padding:45px 25px;
        text-align:center;
    }

    .empty-icon{
        width:90px;
        height:90px;
        margin:0 auto 18px;
        border-radius:50%;
        background:#fff3cd;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:40px;
    }

    .qty-btn{
        width:34px;
        height:34px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        border-radius:8px;
        text-decoration:none;
        font-weight:bold;
    }

    .summary-box{ padding:20px; }

    @media (max-width:768px){
        .item-img{ width:70px; height:70px; }
        .table th, .table td{ font-size:14px; }
    }
    
</style>

<div class="container mt-5 mb-5">
    <h3 class="text-center mb-4"><b>🛒 Your Cart</b></h3>

    <?php if(isset($_SESSION['msg'])){ ?>
        <div id="msgBox" class="alert alert-success text-center rounded-3 shadow-sm">
            <?php
                echo htmlspecialchars($_SESSION['msg'], ENT_QUOTES, 'UTF-8');
                unset($_SESSION['msg']);
            ?>
        </div>
    <?php } ?>

    <?php if(empty($cart)){ ?>

        <div class="empty-box">
            <div class="empty-icon">🛍️</div>
            <h2 class="mb-2">Your cart is empty</h2>
            <p class="text-muted mb-4">
                No tasty items added yet.<br>
                Go to menu and add your favorite food.
            </p>
            <a href="menu" class="btn btn-warning px-4 py-2 rounded-3">
                🍽 Browse Menu
            </a>
        </div>

    <?php } else { ?>

        <div class="table-responsive cart-box p-3">
            <table class="table table-bordered text-center align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width:30%;">Item</th>
                        <th style="width:15%;">Price</th>
                        <th style="width:25%;">Quantity</th>
                        <th style="width:15%;">Total</th>
                        <th style="width:15%;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($cart as $id => $item){
                        $qty = isset($item['qty']) ? (int)$item['qty'] : 1;
                        $price = isset($item['price']) ? (float)$item['price'] : 0;
                        $name = isset($item['name']) ? $item['name'] : 'Item';
                        $image = isset($item['image']) ? $item['image'] : 'default.png';

                        $itemTotal = $price * $qty;
                        $total += $itemTotal;
                    ?>
                    <tr>
                        <td>
                            <div class="d-flex flex-column align-items-center">
                                <img src="assets/images/<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>"
                                     alt="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"
                                     class="item-img mb-2">
                                <strong><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></strong>
                            </div>
                        </td>

                        <td>₹<?php echo formatPrice($price); ?></td>

                        <td>
                            <form action="update_cart" method="POST" class="d-flex justify-content-center align-items-center gap-2">
                                <input type="hidden" name="id" value="<?php echo (int)$id; ?>">

                                <a href="update_cart?id=<?php echo (int)$id; ?>&action=decrease"
                                   class="btn btn-danger btn-sm qty-btn">-</a>

                                <input type="number"
                                       name="qty"
                                       value="<?php echo $qty; ?>"
                                       min="1"
                                       class="form-control text-center"
                                       style="width:70px;"
                                       onkeydown="if(event.key==='Enter'){ event.preventDefault(); this.form.submit(); }">

                                <a href="update_cart?id=<?php echo (int)$id; ?>&action=increase"
                                   class="btn btn-success btn-sm qty-btn">+</a>
                            </form>
                        </td>

                        <td>₹<?php echo formatPrice($itemTotal); ?></td>

                        <td>
                            <a href="remove_item?id=<?php echo (int)$id; ?>" class="btn btn-warning btn-sm rounded-3">
                                Remove
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="summary-box mt-4">
            <h4 class="text-end mb-3">Total: ₹<?php echo formatPrice($total); ?></h4>
            <div class="text-end">
                <a href="checkout" class="btn btn-success px-4 py-2 rounded-3">
                    Proceed to Checkout
                </a>
            </div>
        </div>

    <?php } ?>
</div>

<script>
    setTimeout(function(){
        var msg = document.getElementById("msgBox");
        if(msg){
            msg.style.transition = "opacity 0.5s ease";
            msg.style.opacity = "0";
            setTimeout(function(){
                if(msg.parentNode){ msg.parentNode.removeChild(msg); }
            }, 500);
        }
    }, 2000);
</script>

<?php require_once('includes/footer.php'); ?>