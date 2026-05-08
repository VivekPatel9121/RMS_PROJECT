<?php
    require_once('includes/header.php');

    // GET ITEM ID
    if(!isset($_GET['id'])){
        header("Location: menu");
        exit();
    }

    $id = $_GET['id'];

    // FETCH ITEM
    $stmt = $conn->prepare("SELECT * FROM menu WHERE id = ? AND status = 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 0){
        echo "<h3 class='text-center mt-5'>Item not found</h3>";
        exit();
    }

    $item = $result->fetch_assoc();

    // Ingredients array
    $ingredients = [];
    if(!empty($item['ingredients'])){
        $ingredients = explode(",", $item['ingredients']);
    }
?>

<style>
    .details-container {
        max-width: 1100px;
        margin: 40px auto;
    }

    /* CARD */
    .details-card {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }

    /* IMAGE */
    .image-section {
        background: #f8f9fa;
        padding: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .details-img {
        max-width: 100%;
        max-height: 300px;
        object-fit: contain;
        border-radius: 10px;
    }

    /* CONTENT */
    .content-section {
        padding: 25px;
    }

    .item-title {
        font-weight: 600;
        margin-bottom: 10px;
    }

    .price {
        font-size: 24px;
        font-weight: 600;
        color: #198754;
    }

    .badge {
        font-size: 12px;
    }

    .category-badge {
        background-color: #e0f2fe;
        color: black;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 8px;
        font-size: 12px;

        margin-right: 8px;   /* space from Veg badge */
        margin-bottom: 6px;  /* space from price below */
        display: inline-block;
    }

    /* INGREDIENT TABLE */
    .ingredients-box {
        margin-top: 20px;
    }

    .ingredients-table {
        width: 100%;
        border-collapse: collapse;
    }

    .ingredients-table td {
        padding: 10px;
        border-bottom: 1px solid #eee;
        color: #444;
        width: 50%;
    }

    /* BUTTON */
    .add-btn {
        margin-top: 15px;
        padding: 10px 20px;
        font-weight: 500;
        border-radius: 6px;
    }

    /* BACK BUTTON */
    .back-btn {
        text-decoration: none;
        font-size: 16px;
        color: #555;
    }

    .back-btn:hover {
        text-decoration: underline;
    }
</style>

<!-- CART MESSAGE -->
<div id="cartMsg" 
     style="position: fixed; top: 80px; right: 20px; z-index: 9999; display:none;"
     class="alert alert-success shadow">
     Item added to cart successfully!
</div>

<div class="container details-container">

    <!-- BACK -->
    <a href="menu" class="back-btn">⬅ Back to Menu</a>

    <div class="card details-card mt-3">
        <div class="row g-0">

            <!-- LEFT IMAGE -->
            <div class="col-md-6 image-section">
                <img src="assets/images/<?php echo $item['image']; ?>" 
                     class="details-img" 
                     alt="<?php echo $item['name']; ?>">
            </div>

            <!-- RIGHT CONTENT -->
            <div class="col-md-6 content-section">

                <h3 class="item-title"><?php echo $item['name']; ?></h3>

                <p class="text-muted">
                    <?php echo $item['description']; ?>
                </p>

                <div class="mb-2">
                    <span class="category-badge">
                        <?php echo $item['category']; ?>
                    </span>

                    <?php if($item['type'] == 'veg'){ ?>
                        <span class="badge bg-success">Veg</span>
                    <?php } else { ?>
                        <span class="badge bg-danger">Non-Veg</span>
                    <?php } ?>
                </div>

                <div class="price mb-2">
                    ₹<?php echo number_format($item['price'], 0, '.', ','); ?>
                </div>

                <!-- ADD TO CART -->
                <button 
                    class="btn btn-warning add-btn add-to-cart-btn" 
                    data-id="<?php echo $item['id']; ?>">
                    Add to Cart
                </button>

                <!-- INGREDIENTS TABLE -->
                <?php if(!empty($ingredients)){ 

                    $total = count($ingredients);
                    $half = ceil($total / 2);

                    $leftIngredients = array_slice($ingredients, 0, $half);
                    $rightIngredients = array_slice($ingredients, $half);
                ?>

                <div class="ingredients-box">
                    <h6><b>Ingredients</b></h6>

                    <table class="ingredients-table">
                        <tbody>
                            <?php for($i = 0; $i < $half; $i++){ ?>
                                <tr>
                                    <td>
                                        <?php echo isset($leftIngredients[$i]) ? trim($leftIngredients[$i]) : ""; ?>
                                    </td>
                                    <td>
                                        <?php echo isset($rightIngredients[$i]) ? trim($rightIngredients[$i]) : ""; ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                </div>

                <?php } ?>

            </div>

        </div>
    </div>

</div>

<script>
document.querySelectorAll(".add-to-cart-btn").forEach(button => {
    button.addEventListener("click", function(){
        
        let itemId = this.getAttribute("data-id");

        fetch("add_to_cart.php?id=" + itemId)
        .then(response => response.json())   // ✅ FIXED
        .then(data => {

            if(data.status === "success"){

                // ✅ SHOW MESSAGE
                let msg = document.getElementById("cartMsg");
                msg.style.display = "block";
                msg.style.opacity = "1";

                setTimeout(() => {
                    msg.style.transition = "opacity 0.5s";
                    msg.style.opacity = "0";

                    setTimeout(() => {
                        msg.style.display = "none";
                    }, 500);
                }, 2000);

                // ✅ UPDATE CART COUNT
                let badge = document.getElementById("cart-badge-count");

                if(badge){
                    badge.innerText = data.cartCount;

                    if(data.cartCount > 0){
                        badge.style.display = "flex";
                    } else {
                        badge.style.display = "none";
                    }
                }
            }

        })
        .catch(error => {
            console.log("Error:", error);
        });

    });
});
</script>

<?php require_once('includes/footer.php'); ?>