<?php
session_start();
include "config.php";

/* ================= AUTO DELETE OLD LOGS (7 DAYS) ================= */
$conn->query("
    DELETE FROM activity_logs 
    WHERE created_at < NOW() - INTERVAL 7 DAY
");

/* ================= ACTIVITY FUNCTION ================= */
function logActivity($conn, $user_id, $action){
    $stmt = $conn->prepare("INSERT INTO activity_logs(user_id, action) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $action);
    $stmt->execute();
}

/* ================= ADMIN CHECK ================= */
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != "ADMIN"){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
/* ================= DELETE ALL LOGS ================= */
if(isset($_POST['delete_logs'])){
    $conn->query("DELETE FROM activity_logs");

    logActivity($conn, $user_id, "Deleted all activity logs");
}
/* ================= UPLOAD CONTENT ================= */
if(isset($_POST['upload'])){
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $type = $_POST['content_type'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if(!empty($image)){
        move_uploaded_file($tmp, "uploads/".$image);
    }

    $stmt = $conn->prepare("
        INSERT INTO content(title, description, image, user_id, content_type)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sssis", $title, $desc, $image, $user_id, $type);
    $stmt->execute();

    logActivity($conn, $user_id, "Uploaded: $title ($type)");
}

/* ================= STATS ================= */
$totalPosts = $conn->query("SELECT COUNT(*) as t FROM content")->fetch_assoc()['t'];
$totalUsers = $conn->query("SELECT COUNT(*) as t FROM users")->fetch_assoc()['t'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    :root{
    --primary: #6a1b9a;
    --secondary: #00897b;
    --light-bg: #f5f6f8;
    --white: #ffffff;
}
body{
    background: var(--light-bg);
}

.sidebar{
    position:fixed;
    width:230px;
    height:100vh;
    background: linear-gradient(180deg, var(--primary), var(--secondary));
    color:#fff;
    padding:20px;
}

.sidebar h3{
    color:#fff;
    margin-bottom:20px;
}

.sidebar a{
    color:#e0e0e0;
    display:block;
    margin:10px 0;
    text-decoration:none;
    padding:8px;
    border-radius:8px;
    transition:0.3s;
}

.sidebar a:hover{
    background:#fff;
    color:var(--primary);
}

/* Logout special */
.sidebar a:last-child{
    color:#ff5252;
}

.sidebar a:last-child:hover{
    background:#ff5252;
    color:#fff;
}

.main{
    margin-left:250px;
    padding:20px;
}

.card-box{
    background:var(--white);
    padding:15px;
    border-radius:12px;
    margin-bottom:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}
img{
    object-fit: cover;
    border-radius: 8px;
}
.table{
    border-radius:10px;
    overflow:hidden;
}

.table th{
    background: var(--primary);
    color:#fff;
}
table img{
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
}
h2, h3{
    color: var(--primary);
    font-weight:bold;
}
</style>

</head>

<body>

<!-- ================= SIDEBAR ================= -->
<div class="sidebar">
<h3>⚙ Admin</h3>

<a href="#dash">Dashboard</a>
<a href="#upload">Upload</a>
<a href="#posts">Posts</a>
<a href="#users">Users</a>
<a href="#logs">Activity Logs</a>
<a href="#contact">Contact Messages</a>
<a href="logout.php" style="color:red;">Logout</a>
</div>

<!-- ================= MAIN ================= -->
<div class="main">

<h2 id="dash">📊 Dashboard</h2>

<div class="card-box">
Total Posts: <?= $totalPosts ?><br>
Total Users: <?= $totalUsers ?>
</div>

<!-- ================= UPLOAD ================= -->
<h3 id="upload">⬆ Upload Content</h3>

<div class="card-box">

<form method="POST" enctype="multipart/form-data">

<input name="title" class="form-control mb-2" placeholder="Title" required>

<textarea name="description" class="form-control mb-2" placeholder="Description" required></textarea>

<!-- CONTENT TYPE -->
<select name="content_type" class="form-control mb-2" required>
    <option value="">Select Content Type</option>
    <option value="SRH">Sexual Reproductive Health</option>
    <option value="GBV">Gender Based Violence</option>
</select>

<input type="file" name="image" class="form-control mb-2" required>

<button name="upload" class="btn" style="background:linear-gradient(90deg, var(--primary), var(--secondary)); color:#fff;">
Upload
</button>

</form>

</div>

<!-- ================= POSTS ================= -->
<h3 id="posts">📋 Posts</h3>

<div class="card-box">

<table class="table">
<tr>
<th>ID</th>
<th>Title</th>
<th>Type</th>
<th>Image</th>
<th>User</th>
<th>Actions</th>
</tr>

<?php
$posts = $conn->query("
SELECT content.*, users.username 
FROM content 
LEFT JOIN users ON content.user_id = users.id
ORDER BY content.id DESC
");

while($p = $posts->fetch_assoc()):
?>

<tr>
<td><?= $p['id'] ?></td>

<td><?= $p['title'] ?></td>

<td>
    <?php if($p['content_type'] == "SRH"){ ?>
        <span class="badge bg-primary">SRH</span>
    <?php } else { ?>
        <span class="badge bg-danger">GBV</span>
    <?php } ?>
</td>

<td>
    <img src="uploads/<?= $p['image'] ?>" width="60">
</td>

<td><?= $p['username'] ?? 'Unknown' ?></td>

<!-- ✅ ACTIONS -->
<td>

<a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">
✏ Edit
</a>

<a href="delete.php?id=<?= $p['id'] ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Are you sure you want to delete this post?')">
🗑 Delete
</a>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

<!-- ================= USERS ================= -->
<h3 id="users">👥 Users</h3>

<div class="card-box">

<table class="table">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>

<?php
$users = $conn->query("SELECT * FROM users");

while($u = $users->fetch_assoc()):
?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= $u['username'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['role'] ?></td>
</tr>
<?php endwhile; ?>

</table>

</div>

<!-- ================= LOGS ================= -->
<h3 id="logs">📡 Activity Logs</h3>

<div class="card-box">
<form method="POST" onsubmit="return confirm('Are you sure you want to delete ALL logs?')">
    <button name="delete_logs" class="btn btn-danger btn-sm mb-2">
        🗑 Delete All Logs
    </button>
</form>
<table class="table">
<tr><th>User</th><th>Action</th><th>Time</th></tr>

<?php
$logs = $conn->query("
SELECT activity_logs.*, users.username 
FROM activity_logs 
LEFT JOIN users ON activity_logs.user_id = users.id
ORDER BY activity_logs.id DESC
LIMIT 100
");

while($l = $logs->fetch_assoc()):
?>
<tr>
<td><?= $l['username'] ?? 'Unknown' ?></td>
<td><?= $l['action'] ?></td>
<td><?= $l['created_at'] ?></td>
</tr>
<?php endwhile; ?>

</table>

</div>

<!-- ================= CONTACT ================= -->
<h3 id="contact">📩 Contact Messages</h3>

<div class="card-box">

<table class="table">
<tr>
<th>Name</th>
<th>Email</th>
<th>Message</th>
<th>Method</th>
<th>Action</th>

</tr>

<?php
$msg = $conn->query("SELECT * FROM contact_messages ORDER BY id DESC");

while($m = $msg->fetch_assoc()):
?>
<tr>
<td><?= $m['name'] ?></td>
<td><?= $m['email'] ?></td>
<td><?= $m['message'] ?></td>
<td><?= $m['contact_method'] ?></td>

<td>
<?php if($m['contact_method'] == "whatsapp"){ ?>
    <a class="btn btn-success btn-sm" target="_blank"
    href="https://wa.me/2507XXXXXXXX?text=<?= urlencode($m['message']) ?>">
    WhatsApp
    </a>
<?php } else { ?>
    <a class="btn btn-primary btn-sm"
    href="mailto:<?= $m['email'] ?>">
    Email
    </a>
<?php } ?>
</td>

</tr>
<?php endwhile; ?>

</table>

</div>

</div>

</body>
</html>