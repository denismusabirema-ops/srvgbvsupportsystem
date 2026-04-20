<?php
session_start();
include "config.php";

$user_id = $_SESSION['user']['id'];
$post_id = $_GET['id'];

$post = $conn->query("SELECT * FROM content WHERE id=$post_id")->fetch_assoc();

$likes = $post['like_users'] ? explode(",", $post['like_users']) : [];
$dislikes = $post['dislike_users'] ? explode(",", $post['dislike_users']) : [];

/* REMOVE FROM LIKE FIRST */
$likes = array_diff($likes, [$user_id]);

/* TOGGLE DISLIKE */
if(in_array($user_id, $dislikes)){
    $dislikes = array_diff($dislikes, [$user_id]);
    $conn->query("UPDATE content SET dislikes = dislikes - 1 WHERE id=$post_id");
} else {
    $dislikes[] = $user_id;
    $conn->query("UPDATE content SET dislikes = dislikes + 1 WHERE id=$post_id");
}

/* SAVE */
$conn->query("UPDATE content 
SET like_users='" . implode(",", $likes) . "',
    dislike_users='" . implode(",", $dislikes) . "'
WHERE id=$post_id");

header("Location: index.php");
exit();
?>