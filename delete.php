<?php
session_start();
include "config.php";

$id = $_GET['id'];
$user_id = $_SESSION['user']['id'];

// GET TITLE FIRST
$res = $conn->query("SELECT title FROM content WHERE id='$id'");
$data = $res->fetch_assoc();

$conn->query("DELETE FROM content WHERE id='$id'");

// LOG
$action = "Deleted post: " . $data['title'];
$stmt = $conn->prepare("INSERT INTO activity_logs(user_id, action) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $action);
$stmt->execute();

header("Location: admin.php");