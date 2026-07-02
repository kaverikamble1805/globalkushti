<?php
session_start();
include 'assets/loginpages/db.php';

$uid = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT full_name, email FROM users WHERE id=?");
$stmt->bind_param("i",$uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$adminEmail = "admin@example.com";

mail(
    $adminEmail,
    "Profile Deletion Request",
    "User ".$user['full_name']." has requested profile deletion."
);

$stmt = $conn->prepare("DELETE FROM users WHERE id=?");
$stmt->bind_param("i",$uid);
$stmt->execute();

session_destroy();

header("Location: index.php");
exit;
