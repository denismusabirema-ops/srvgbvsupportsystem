<?php 
session_start();
include "config.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
/* ================= AUTO INCREASE VIEWS ================= */
if(isset($_SESSION['viewed_once']) == false){
    $_SESSION['viewed_once'] = [];
}

/* increase views for each post only once per session refresh */
$allPosts = $conn->query("SELECT id FROM content");

while($p = $allPosts->fetch_assoc()){
    $postId = $p['id'];

    if(!in_array($postId, $_SESSION['viewed_once'])){
        $conn->query("UPDATE content SET views = views + 1 WHERE id = $postId");
        $_SESSION['viewed_once'][] = $postId;
    }
}

/* FILTER */
$type = isset($_GET['type']) ? $_GET['type'] : 'all';
?>

<!DOCTYPE html>
<html>
<head>
<title>Home</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f8f9fa;
}

.card-img-top{
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 10px 10px 0 0;
}
.active-like{
    background: green !important;
    color: white !important;
}
.active-dislike{
    background: red !important;
    color: white !important;
}
</style>

</head>

<body>

<?php include "navbar.php"; ?>

<div class="container mt-4">

<h2 class="text-center mb-3">Content</h2>

<!-- FILTER -->
<div class="text-center mb-3">
<a href="index.php?type=all" class="btn btn-dark btn-sm">All</a>
<a href="index.php?type=SRH" class="btn btn-primary btn-sm">SRH</a>
<a href="index.php?type=GBV" class="btn btn-danger btn-sm">GBV</a>
</div>

<div class="row">

<?php
if($type == 'all'){
    $result = $conn->query("SELECT * FROM content ORDER BY id DESC");
} else {
    $stmt = $conn->prepare("SELECT * FROM content WHERE content_type=? ORDER BY id DESC");
    $stmt->bind_param("s", $type);
    $stmt->execute();
    $result = $stmt->get_result();
}

while($row = $result->fetch_assoc()) {

    // CHECK USER REACTION
    $check = $conn->prepare("SELECT reaction FROM reactions WHERE user_id=? AND content_id=?");
    $check->bind_param("ii", $user_id, $row['id']);
    $check->execute();
    $res = $check->get_result();

    $userReaction = "";
    if($res->num_rows > 0){
        $userReaction = $res->fetch_assoc()['reaction'];
    }
?>

<div class="col-md-4">

<div class="card mb-3 shadow-sm">

<a href="view.php?id=<?= $row['id'] ?>">
    <img src="uploads/<?php echo $row['image']; ?>" class="card-img-top">
</a>
<div class="card-body">

<h5><?php echo $row['title']; ?></h5>
<p><?php echo $row['description']; ?></p>

<?php if($row['content_type'] == "SRH"){ ?>
    <span class="badge bg-primary">SRH</span>
<?php } else { ?>
    <span class="badge bg-danger">GBV</span>
<?php } ?>

<div class="d-flex justify-content-between mt-2">
    <small>👁 <?= $row['views'] ?></small>
    <small>👍 <?= $row['likes'] ?></small>
    <small>👎 <?= $row['dislikes'] ?></small>
</div>

<!-- ACTION BUTTONS -->
<div class="mt-2">

<a href="react.php?id=<?= $row['id'] ?>&type=like"
   class="btn btn-sm <?= ($userReaction=='like') ? 'active-like' : 'btn-outline-success' ?>">
   Like
</a>

<a href="react.php?id=<?= $row['id'] ?>&type=dislike"
   class="btn btn-sm <?= ($userReaction=='dislike') ? 'active-dislike' : 'btn-outline-danger' ?>">
   Dislike
</a>

</div>

</div>
</div>
</div>

<?php } ?>

</div>
</div>

</body>
</html>