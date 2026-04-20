<?php 
session_start(); 
include "config.php"; 

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $res = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");
    $user = $res->fetch_assoc();

    if($user){
    $_SESSION['user'] = $user;

    // LOG LOGIN
    $uid = $user['id'];
    $conn->query("INSERT INTO activity_logs(user_id, action) 
                  VALUES('$uid', 'Logged in')");

    if($user['role'] == "ADMIN"){
        header("Location: admin.php");
    } else {
        header("Location: about_system.php");
    }
    exit();
} else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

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

/* ===== LOGIN BOX ===== */
.login-box{
    width:380px;
    background:#ffffff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

/* ===== TITLE ===== */
.login-title{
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
.btn-login{
    background: linear-gradient(90deg, #6a1b9a, #00897b);
    color:#fff;
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    font-weight:bold;
    transition:0.3s;
}

.btn-login:hover{
    opacity:0.9;
}

/* ===== ERROR ===== */
.error{
    background:#ffe5e5;
    color:#b00020;
    padding:10px;
    border-radius:8px;
    margin-bottom:10px;
    text-align:center;
    font-size:14px;
}

/* ===== SIGNUP LINK ===== */
.signup{
    text-align:center;
    margin-top:15px;
    font-size:14px;
}

.signup a{
    color:#6a1b9a;
    font-weight:bold;
    text-decoration:none;
}

.signup a:hover{
    text-decoration:underline;
}

</style>

</head>

<body>

<div class="login-box">

    <div class="login-title">Welcome Back</div>

    <?php if(isset($error)) { ?>
        <div class="error"><?= $error ?></div>
    <?php } ?>

    <form method="POST">

        <input type="email" name="email" class="form-control mb-3"
               placeholder="Email address" required>

        <input type="password" name="password" class="form-control mb-3"
               placeholder="Password" required>

        <button name="login" class="btn-login">
            SIGN IN
        </button>

    </form>

    <div class="signup">
        Don't have an account? <a href="signup.php">Signup</a>
    </div>

</div>

</body>
</html>