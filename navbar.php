<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SRH & GBV Support System</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* ===== NAVBAR DESIGN ===== */
.navbar{
    background: linear-gradient(90deg, #6a1b9a, #00897b);
    padding:12px 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}

.navbar-brand{
    color:#fff !important;
    font-weight:bold;
    letter-spacing:1px;
    font-size:18px;
}

.nav-link{
    color:#e0e0e0 !important;
    font-weight:500;
    margin:0 6px;
    padding:8px 14px !important;
    border-radius:8px;
    transition:0.3s;
}

.nav-link:hover{
    background:#ffffff;
    color:#6a1b9a !important;
}

.nav-link:active{
    transform:scale(0.95);
}

/* Logout Button */
.navbar .nav-link.logout{
    color:#ff5252 !important;
    font-weight:bold;
}

.navbar .nav-link.logout:hover{
    background:#ff5252;
    color:#fff !important;
}

/* Toggle button */
.navbar-toggler{
    border:1px solid #ddd;
}

.navbar-toggler-icon{
    filter:invert(1);
}

/* Optional: Active Link Highlight */
.nav-link.active{
    background:#ffffff;
    color:#6a1b9a !important;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

    <!-- LOGO -->
    <a class="navbar-brand" href="index.php">
        SRH & GBV Care Hub
    </a>

    <!-- TOGGLE -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <!-- MENU -->
    <div class="collapse navbar-collapse" id="menu">

        <ul class="navbar-nav ms-auto align-items-center">

            <!-- ABOUT -->
            <li class="nav-item">
                <a class="nav-link" href="about_system.php">About System</a>
            </li>

            <!-- HOME -->
            <li class="nav-item">
                <a class="nav-link" href="index.php">Home</a>
            </li>

            <!-- CONTACT -->
            <li class="nav-item">
                <a class="nav-link" href="contact.php">Contact Us</a>
            </li>

            <?php if(isset($_SESSION['user'])) { ?>

                <?php if($_SESSION['user']['role'] == "ADMIN") { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php">Admin</a>
                    </li>
                <?php } ?>

                <!-- LOGOUT -->
                <li class="nav-item">
                    <a class="nav-link logout" href="logout.php">Logout</a>
                </li>

            <?php } else { ?>

                <!-- LOGIN -->
                <li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                </li>

                <!-- SIGNUP -->
                <li class="nav-item">
                    <a class="nav-link" href="signup.php">Signup</a>
                </li>

            <?php } ?>

        </ul>

    </div>

</div>

</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>