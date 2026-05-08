<?php
    require_once('includes/header.php');

    // 🔐 LOGIN CHECK
    if(!isset($_SESSION['customer_id'])){
        header("Location: login.php");
        exit();
    }

    $customer_id = $_SESSION['customer_id'];

    // FETCH USER DATA
    $userQuery = mysqli_query($conn, "SELECT * FROM customers WHERE id='$customer_id'");
    $user = mysqli_fetch_assoc($userQuery);

    // UPDATE PROFILE
    if(isset($_POST['update_profile'])){
        
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $address = mysqli_real_escape_string($conn, $_POST['address']);

        mysqli_query($conn, "
            UPDATE customers 
            SET name='$name', email='$email', phone='$phone', address='$address'
            WHERE id='$customer_id'
        ");

        echo "<script>alert('Profile Updated Successfully'); window.location='dashboard';</script>";
    }
?>

<style>

    .profile-card {
        max-width: 600px;
        margin: auto;
        background: #fff;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .form-label {
        font-weight: 600;
    }

</style>

<div class="container mt-4">

    <div class="profile-card">

        <h4 class="mb-4">✏️ Edit Profile</h4>

        <form method="POST" id="profileForm">

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" id="name" class="form-control" 
                       value="<?php echo $user['name']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" 
                       value="<?php echo $user['email']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" id="phone" class="form-control" 
                       value="<?php echo $user['phone']; ?>" maxlength="10" required>
                <small class="text-muted">Only 10 digits allowed</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" id="address" class="form-control" required><?php echo $user['address']; ?></textarea>
            </div>

            <button type="submit" name="update_profile" id="updateBtn" class="btn btn-dark w-100" disabled>
                Update Profile
            </button>

        </form>

    </div>

</div>

<script>

    // STORE ORIGINAL VALUES
    const originalData = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        address: document.getElementById('address').value
    };

    const inputs = document.querySelectorAll('#profileForm input, #profileForm textarea');
    const updateBtn = document.getElementById('updateBtn');

    // ENABLE BUTTON ONLY IF CHANGES MADE
    inputs.forEach(input => {
        input.addEventListener('input', () => {
            let changed = false;

            inputs.forEach(field => {
                if(field.value !== originalData[field.id]){
                    changed = true;
                }
            });

            updateBtn.disabled = !changed;
        });
    });

    // PHONE VALIDATION (ONLY DIGITS + MAX 10)
    document.getElementById('phone').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');

        if(this.value.length > 10){
            this.value = this.value.slice(0,10);
        }
    });

</script>

<?php require_once('includes/footer.php'); ?>