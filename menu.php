<?php
    require_once('includes/header.php');

    // Get filters
    $category = isset($_GET['category']) ? $_GET['category'] : '';
    $type = isset($_GET['type']) ? $_GET['type'] : '';

    // Active function
    function active($value, $current){
        return $value == $current ? 'active' : '';
    }

    // Query logic
    if($category && $type){
        $stmt = $conn->prepare("SELECT * FROM menu WHERE category = ? AND type = ? AND status = 1");
        $stmt->bind_param("ss", $category, $type);
    }
    elseif($category){
        $stmt = $conn->prepare("SELECT * FROM menu WHERE category = ? AND status = 1");
        $stmt->bind_param("s", $category);
    }
    elseif($type){
        $stmt = $conn->prepare("SELECT * FROM menu WHERE type = ? AND status = 1");
        $stmt->bind_param("s", $type);
    }
    else{
        $result = $conn->query("SELECT * FROM menu WHERE status = 1");
    }

    if(isset($stmt)){
        $stmt->execute();
        $result = $stmt->get_result();
    }

    $catQuery = $conn->query("SELECT DISTINCT category FROM menu WHERE status = 1 ORDER BY category ASC");
?>

<div id="cartMsg" 
     style="position: fixed; top: 80px; right: 20px; z-index: 9999; display:none;"
     class="alert alert-success shadow">
     Item added to cart successfully!
</div>

<style>
    .container.mt-4 { margin-top: 30px !important; }

    .card-img-top {
        height: 220px;
        width: 100%;
        object-fit: contain;
        background: #f8f9fa;
        padding: 10px;
    }

    .filter-buttons a { min-width: 120px; }

    .btn.active {
        font-weight: bold;
        transform: scale(1.05);
        border: none !important;
    }

    .btn-outline-primary.active { background-color: #0d6efd; color: #fff; }
    .btn-outline-success.active { background-color: #198754; color: #fff; }
    .btn-outline-danger.active { background-color: #dc3545; color: #fff; }
    .btn-outline-dark.active { background-color: #212529; color: #fff; }

    .card:hover {
        transform: translateY(-5px);
        transition: 0.3s;
        cursor: pointer;
    }

    @media (max-width: 768px) {
        .card-img-top { height: 180px; }
        .filter-buttons { overflow-x: auto; flex-wrap: nowrap; }
    }
</style>

<!-- CATEGORY FILTER -->
<div class="container mt-4">
    <h4 class="text-center mb-3"><b>Menu</b></h4>

    <div class="d-flex justify-content-center flex-wrap gap-2 filter-buttons mb-4">

        <!-- ALL -->
        <a href="menu" 
           class="btn btn-outline-dark <?php echo ($category=='' && $type=='') ? 'active' : ''; ?>">
           All
        </a>

        <!-- DYNAMIC CATEGORIES -->
        <?php while($cat = $catQuery->fetch_assoc()){ 
            $catName = $cat['category'];
        ?>
            <a href="menu?category=<?php echo urlencode($catName); ?>" 
               class="btn btn-outline-primary <?php echo active($catName, $category); ?>">
               <?php echo $catName; ?>
            </a>
        <?php } ?>

        <!-- VEG -->
        <a href="menu?type=veg" 
           class="btn btn-outline-success <?php echo active('veg', $type); ?>">
           Veg
        </a>

        <!-- NON-VEG -->
        <a href="menu?type=non-veg" 
           class="btn btn-outline-danger <?php echo active('non-veg', $type); ?>">
           Non-Veg
        </a>

    </div>
</div>

<!-- MENU ITEMS -->
<div class="container">
    <div class="row">

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>

        <div class="col-lg-4 col-md-6 col-sm-12 mb-4">

            <a href="item_details?id=<?php echo $row['id']; ?>" 
               style="text-decoration:none; color:inherit;">

                <div class="card h-100 shadow-sm">

                    <img src="assets/images/<?php echo $row['image']; ?>" 
                         class="card-img-top" 
                         alt="<?php echo $row['name']; ?>">

                    <div class="card-body d-flex flex-column text-center">
                        
                        <h5 class="card-title"><?php echo $row['name']; ?></h5>

                        <p class="card-text text-muted">
                            <?php echo $row['description']; ?>
                        </p>

                        <p class="mb-1">
                            <span class="badge bg-info text-dark">
                                <?php echo $row['category']; ?>
                            </span>
                        </p>

                        <p class="mb-2">
                            <?php if($row['type'] == 'veg'){ ?>
                                <span class="badge bg-success">Veg</span>
                            <?php } else { ?>
                                <span class="badge bg-danger">Non-Veg</span>
                            <?php } ?>
                        </p>

                        <h6 class="text-success mb-3">
                            ₹<?php echo number_format($row['price'], 0, '.', ','); ?>
                        </h6>

                        <button 
                            onclick="event.preventDefault(); event.stopPropagation();" 
                            class="btn btn-warning mt-auto add-to-cart-btn" 
                            data-id="<?php echo $row['id']; ?>">
                            Add to Cart
                        </button>

                    </div>

                </div>

            </a>

        </div>

        <?php
            }
        } else {
            echo "<p class='text-center'>No items available</p>";
        }
        ?>

    </div>
</div>

<script>
    document.querySelectorAll(".add-to-cart-btn").forEach(button => {
    button.addEventListener("click", function(){
        
        let itemId = this.getAttribute("data-id");

        fetch("add_to_cart.php?id=" + itemId)
        .then(response => response.json())
        .then(data => {

            if(data.status === "success"){

                // ✅ UPDATE CART COUNT
                updateCartBadge(data.count);

                // MESSAGE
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
            }

        });

    });
});
</script>

<?php require_once('includes/footer.php'); ?>