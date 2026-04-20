<?php
session_start();
include "config.php";

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

/* ================= INCREASE VIEW ================= */
$conn->query("UPDATE content SET views = views + 1 WHERE id = $id");

/* ================= LOG ACTIVITY ================= */
if(isset($_SESSION['user'])){
    $user_id = $_SESSION['user']['id'];

    $stmt = $conn->prepare("INSERT INTO activity_logs(user_id, action) VALUES (?, ?)");
    $action = "Viewed post ID $id";
    $stmt->bind_param("is", $user_id, $action);
    $stmt->execute();
}

/* ================= GET CONTENT ================= */
$stmt = $conn->prepare("
    SELECT content.*, users.username 
    FROM content 
    LEFT JOIN users ON content.user_id = users.id
    WHERE content.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

if(!$post){
    echo "Post not found!";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?= $post['title'] ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<h2><?= $post['title'] ?></h2>

<p><b>Type:</b> <?= $post['content_type'] ?></p>
<p><b>By:</b> <?= $post['username'] ?></p>
<p><b>Views:</b> <?= $post['views'] ?></p>

<img src="uploads/<?= $post['image'] ?>" width="400">

<p class="mt-3"><?= $post['description'] ?></p>

<a href="index.php" class="btn btn-secondary mt-3">Back</a>

</body>
</html>