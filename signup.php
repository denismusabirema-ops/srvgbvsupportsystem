<?php 
include "config.php";

if(isset($_POST['submit'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $age = $_POST['age'];

    $password = md5($_POST['password']);
    $confirm = md5($_POST['confirm_password']);

    /* ================= AGE VALIDATION ================= */
    if($age < 18 || $age > 25){
        $error = "Your age is not allowed!";
    }
    else if($password !== $confirm){
        $error = "Passwords do not match!";
    }
    else {

        $check = $conn->query("SELECT * FROM users WHERE email='$email'");

        if($check->num_rows > 0){
            $error = "Email already exists!";
        } else {

            $conn->query("INSERT INTO users(username,email,password,age) 
            VALUES('$username','$email','$password','$age')");

            $success = "Account created successfully!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Signup</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* ===== BACKGROUND ===== */
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #6a1b9a, #00897b);
    font-family:Arial;
}

/* ===== SIGNUP BOX ===== */
.signup-box{
    width:400px;
    background:#ffffff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

/* ===== TITLE ===== */
.title{
    text-align:center;
    font-size:22px;
    font-weight:bold;
    margin-bottom:20px;
    color:#6a1b9a;
    letter-spacing:1px;
}

/* ===== INPUTS ===== */
.form-control{
    border-radius:10px;
    padding:12px;
    border:1px solid #ddd;
}

.form-control:focus{
    border-color:#6a1b9a;
    box-shadow:0 0 5px rgba(106,27,154,0.3);
}

/* ===== BUTTON ===== */
.btn-signup{
    background: linear-gradient(90deg, #6a1b9a, #00897b);
    color:#fff;
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    font-weight:bold;
    transition:0.3s;
}

.btn-signup:hover{
    opacity:0.9;
}

/* ===== ALERTS ===== */
.alert{
    font-size:14px;
    text-align:center;
    border-radius:8px;
}

/* ===== LINKS ===== */
.link{
    text-align:center;
    margin-top:15px;
    font-size:14px;
}

.link a{
    color:#6a1b9a;
    font-weight:bold;
    text-decoration:none;
}

.link a:hover{
    text-decoration:underline;
}

</style>

</head>

<body>

<div class="signup-box">

    <div class="title">Create Account</div>

    <?php if(isset($error)) { ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php } ?>

    <?php if(isset($success)) { ?>
        <div class="alert alert-success">
            <?= $success ?><br>
            <a href="login.php">Go to login</a>
        </div>
    <?php } ?>

    <form method="POST">

        <input name="username" class="form-control mb-3"
               placeholder="Username" required>

        <input type="email" name="email" class="form-control mb-3"
               placeholder="Email address" required>

        <input type="number" name="age" class="form-control mb-3"
               placeholder="Your age" required>

        <input type="password" name="password" class="form-control mb-3"
               placeholder="Password" required>

        <input type="password" name="confirm_password" class="form-control mb-3"
               placeholder="Confirm password" required>

        <button name="submit" class="btn-signup">
            SIGN UP
        </button>

    </form>

    <div class="link">
        Already have an account? <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>