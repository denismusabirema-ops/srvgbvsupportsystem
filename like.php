<?php
session_start();
include "config.php";

$user_id = $_SESSION['user']['id'];
$post_id = $_GET['id'];

$post = $conn->query("SELECT * FROM content WHERE id=$post_id")->fetch_assoc();

/* convert to arrays */
$likes = $post['like_users'] ? explode(",", $post['like_users']) : [];
$dislikes = $post['dislike_users'] ? explode(",", $post['dislike_users']) : [];

/* REMOVE FROM DISLIKE FIRST */
$dislikes = array_diff($dislikes, [$user_id]);

/* TOGGLE LIKE */
if(in_array($user_id, $likes)){
    // remove like
    $likes = array_diff($likes, [$user_id]);
    $conn->query("UPDATE content SET likes = likes - 1 WHERE id=$post_id");
} else {
    // add like
    $likes[] = $user_id;
    $conn->query("UPDATE content SET likes = likes + 1 WHERE id=$post_id");
}

/* SAVE */
$conn->query("UPDATE content 
SET like_users='" . implode(",", $likes) . "',
    dislike_users='" . implode(",", $dislikes) . "'
WHERE id=$post_id");

header("Location: index.php");
exit();
?>