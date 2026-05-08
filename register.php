<?php
session_start();
require_once('includes/db.php');

if(isset($_POST['register'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = $_POST['phone'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $password = $_POST['password'];

    // ✅ PHONE VALIDATION (ONLY 10 DIGITS)
    if(!preg_match('/^[0-9]{10}$/', $phone)){
        $error = "Phone must be exactly 10 digits!";
    }
    else{

        // ✅ CHECK DUPLICATE EMAIL
        $check = mysqli_query($conn, "SELECT * FROM customers WHERE email='$email'");

        if(mysqli_num_rows($check) > 0){
            $error = "Email already registered!";
        } else {

            // ✅ HASH PASSWORD
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insert = "INSERT INTO customers (name, email, phone, address, password) 
                    VALUES ('$name', '$email', '$phone', '$address', '$hashedPassword')";

            if(mysqli_query($conn, $insert)){

                // ✅ SET SESSION FOR LOGIN STATE (IMPORTANT FIX)
                $_SESSION['customer_id'] = mysqli_insert_id($conn);
                $_SESSION['user_name'] = $name;

                header("Location: index");
                exit();
            } else {
                $error = "Something went wrong!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - FoodHub</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

<style>

    body{
        height:100vh;
        margin:0;
        display:flex;
        justify-content:center;
        align-items:center;
        font-family: 'Segoe UI', sans-serif;

        background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.85)),
                url('assets/images/banner.jpg');
        background-size: cover;
        background-position: center;
    }

    .login-card{
        width:100%;
        max-width:420px;
        padding:35px;
        border-radius:18px;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(12px);
        border:1px solid rgba(255,255,255,0.2);
        box-shadow:0 15px 40px rgba(0,0,0,0.4);
        color:#fff;
    }

    .brand-icon {
        width: 45px;
        height: 45px;
        display:flex;
        align-items:center;
        justify-content:center;
        background:#ffc107;
        border-radius:12px;
        font-size:24px;
        color:#000;
    }

    .brand-text {
        font-size:22px;
        font-weight:700;
    }

    .brand-sub {
        font-size:11px;
        color:#ddd;
        letter-spacing:1px;
    }

    .form-control{
        background: rgba(255,255,255,0.15);
        border:none;
        color:#fff;
    }

    .form-control::placeholder{
        color:#ddd;
    }

    .form-control:focus{
        background: rgba(255,255,255,0.2);
        color:#fff;
        box-shadow:none;
    }

    /* PASSWORD */
    .password-wrapper{
        position: relative;
    }

    .password-wrapper input{
        padding-right: 40px;
    }

    .toggle-password{
        position: absolute;
        right: 12px;
        top: 30px;
        cursor: pointer;
        color: #fff;
        font-size: 18px;
    }

    input[type="password"]::-ms-reveal,
    input[type="password"]::-ms-clear {
        display: none;
    }

    input[type="password"]::-webkit-credentials-auto-fill-button,
    input[type="password"]::-webkit-textfield-decoration-container {
        display: none !important;
    }

    textarea.form-control{
        resize:none;
    }

    .btn-login{
        background:#ffc107;
        border:none;
        font-weight:600;
        padding:10px;
        transition:0.3s;
    }

    .btn-login:hover{
        background:#e0a800;
        transform: scale(1.03);
    }

    .extra-links{
        text-align:center;
        margin-top:12px;
    }

    .extra-links a{
        color:#ffc107;
        text-decoration:none;
    }

    .extra-links a:hover{
        text-decoration:underline;
    }

    .alert{
        background:#ff4d4d;
        color:#fff;
        border:none;
    }

    /* ✅ Fade animation */
    #alertMsg {
        transition: opacity 0.5s ease;
    }

</style>
</head>

<body>

<div class="login-card">

    <!-- LOGO -->
    <div class="text-center mb-4">
        <div class="d-flex justify-content-center align-items-center gap-2 mb-2">
            <div class="brand-icon">
                <i class="bi bi-fork-knife"></i>
            </div>

            <div>
                <div class="brand-text">FoodHub</div>
                <div class="brand-sub">Your Food Partner</div>
            </div>
        </div>
    </div>

    <!-- ERROR -->
    <?php if(isset($error)){ ?>
        <div class="alert text-center" id="alertMsg"><?php echo $error; ?></div>
    <?php } ?>

    <!-- FORM -->
    <form method="POST">

        <div class="mb-3">
            <label><b>Name</b></label>
            <input type="text" name="name" class="form-control" required placeholder="Enter your name">
        </div>

        <div class="mb-3">
            <label><b>Email</b></label>
            <input type="email" name="email" class="form-control" required placeholder="Enter your email">
        </div>

        <div class="mb-3">
            <label><b>Phone</b></label>
            <input type="text" name="phone" class="form-control" required 
                placeholder="Enter phone number"
                maxlength="10"
                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)">
        </div>

        <div class="mb-3">
            <label><b>Address</b></label>
            <textarea name="address" class="form-control" rows="2" required placeholder="Enter your address"></textarea>
        </div>

        <!-- PASSWORD -->
        <div class="mb-2 password-wrapper">
            <label><b>Password</b></label>
            <input type="password" name="password" id="password" 
                class="form-control" required placeholder="Enter password">

            <span class="toggle-password" onclick="togglePassword()">
                <i class="bi bi-eye"></i>
            </span>
        </div>

        <button type="submit" name="register" class="btn btn-login w-100 mt-3">
            Register
        </button>

    </form>

    <!-- LOGIN LINK -->
    <div class="extra-links">
        <span>Already have an account? </span>
        <a href="login"><b>Login</b></a>
    </div>

</div>

<script>
    // PASSWORD TOGGLE
    function togglePassword(){
        const password = document.getElementById("password");
        const icon = document.querySelector(".toggle-password i");

        if(password.type === "password"){
            password.type = "text";
            icon.classList.replace("bi-eye", "bi-eye-slash");
        } else {
            password.type = "password";
            icon.classList.replace("bi-eye-slash", "bi-eye");
        }
    }

    // ✅ AUTO FADE ALERT (NOW WORKS)
    window.onload = function(){
        let alertBox = document.getElementById("alertMsg");

        if(alertBox){
            setTimeout(() => {
                alertBox.style.opacity = "0";

                setTimeout(() => {
                    alertBox.style.display = "none";
                }, 500);

            }, 2500);
        }
    }
</script>

</body>
</html>