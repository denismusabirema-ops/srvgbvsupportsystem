<?php
session_start();
include "config.php";

if(isset($_SESSION['user'])){
    $uid = $_SESSION['user']['id'];

    $conn->query("INSERT INTO activity_logs(user_id, action) 
                  VALUES('$uid', 'Logged out')");
}

session_destroy();
header("Location: login.php");