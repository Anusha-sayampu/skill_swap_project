<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$favorite_user_id = $_GET['id']; // user ID of the person to favorite

$sql = "INSERT INTO favorites (user_id, favorite_user_id) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $favorite_user_id);

if ($stmt->execute()) {
    header("Location: favorites.php");
} else {
    echo "Error adding favorite.";
}
?>
