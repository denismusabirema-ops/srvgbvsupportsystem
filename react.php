<?php
session_start();
include "config.php";

/* ================= AUTH CHECK ================= */
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$content_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$type = isset($_GET['type']) ? $_GET['type'] : "";

/* ================= VALIDATION ================= */
if(!$content_id || !in_array($type, ['like','dislike'])){
    header("Location: index.php");
    exit();
}

/* ================= ACTIVITY FUNCTION ================= */
function logActivity($conn, $user_id, $action){
    $stmt = $conn->prepare("INSERT INTO activity_logs(user_id, action) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $action);
    $stmt->execute();
}

/* ================= CHECK EXISTING REACTION ================= */
$stmt = $conn->prepare("SELECT reaction FROM reactions WHERE user_id=? AND content_id=?");
$stmt->bind_param("ii", $user_id, $content_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){

    $row = $result->fetch_assoc();

    /* ================= SAME REACTION (REMOVE) ================= */
    if($row['reaction'] == $type){

        // DELETE reaction
        $del = $conn->prepare("DELETE FROM reactions WHERE user_id=? AND content_id=?");
        $del->bind_param("ii", $user_id, $content_id);
        $del->execute();

        // UPDATE COUNTS
        if($type == 'like'){
            $upd = $conn->prepare("UPDATE content SET likes = likes - 1 WHERE id=?");
        } else {
            $upd = $conn->prepare("UPDATE content SET dislikes = dislikes - 1 WHERE id=?");
        }
        $upd->bind_param("i", $content_id);
        $upd->execute();

        // LOG
        logActivity($conn, $user_id, "Removed reaction on content ID $content_id");

    } 
    /* ================= SWITCH REACTION ================= */
    else {

        // UPDATE reaction
        $upd = $conn->prepare("UPDATE reactions SET reaction=? WHERE user_id=? AND content_id=?");
        $upd->bind_param("sii", $type, $user_id, $content_id);
        $upd->execute();

        // UPDATE COUNTS
        if($type == 'like'){
            $conn->query("UPDATE content SET likes = likes + 1, dislikes = dislikes - 1 WHERE id='$content_id'");
            logActivity($conn, $user_id, "Switched to LIKE on content ID $content_id");
        } else {
            $conn->query("UPDATE content SET dislikes = dislikes + 1, likes = likes - 1 WHERE id='$content_id'");
            logActivity($conn, $user_id, "Switched to DISLIKE on content ID $content_id");
        }
    }

} 
/* ================= FIRST TIME REACTION ================= */
else {

    // INSERT reaction
    $ins = $conn->prepare("INSERT INTO reactions(user_id, content_id, reaction) VALUES(?,?,?)");
    $ins->bind_param("iis", $user_id, $content_id, $type);
    $ins->execute();

    // UPDATE COUNTS
    if($type == 'like'){
        $upd = $conn->prepare("UPDATE content SET likes = likes + 1 WHERE id=?");
        $upd->bind_param("i", $content_id);
        $upd->execute();

        logActivity($conn, $user_id, "Liked content ID $content_id");

    } else {

        $upd = $conn->prepare("UPDATE content SET dislikes = dislikes + 1 WHERE id=?");
        $upd->bind_param("i", $content_id);
        $upd->execute();

        logActivity($conn, $user_id, "Disliked content ID $content_id");
    }
}

/* ================= REDIRECT ================= */
header("Location: index.php");
exit();
?>