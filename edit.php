<?php
include "config.php";
session_start();

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != "ADMIN"){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$post = $conn->query("SELECT * FROM content WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){

    $title = $_POST['title'];
    $desc = $_POST['description'];

    $image = $post['image'];

    if(!empty($_FILES['image']['name'])){
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$image);
    }

    $conn->query("
        UPDATE content 
        SET title='$title',
            description='$desc',
            image='$image'
        WHERE id=$id
    ");

    header("Location: admin.php#posts");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Post</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f5f5f5;}
.sidebar{
    position:fixed;
    width:220px;
    height:100vh;
    background:#111;
    color:white;
    padding:15px;
}
.sidebar a{
    display:block;
    color:white;
    margin:10px 0;
    text-decoration:none;
}
.main{
    margin-left:240px;
    padding:20px;
}
</style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h3>⚙ Admin</h3>
    <a href="admin.php">📊 Dashboard</a>
    <a href="admin.php#posts">📋 Posts</a>
    <a href="logout.php" style="color:red;">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h2>✏ Edit Post</h2>

<form method="POST" enctype="multipart/form-data" class="card p-3">

    <input name="title" value="<?= $post['title'] ?>" class="form-control mb-2">

    <textarea name="description" class="form-control mb-2"><?= $post['description'] ?></textarea>

    <p>Current Image:</p>
    <img src="uploads/<?= $post['image'] ?>" width="120" class="mb-2">

    <input type="file" name="image" class="form-control mb-2">

    <button name="update" class="btn btn-success">Update</button>

</form>

</div>

</body>
</html>