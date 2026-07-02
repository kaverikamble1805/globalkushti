<?php
session_start();
// include './db.php';
// include './assets/loginpages/db.php';
include __DIR__ . '/db.php';
header('Content-Type: application/json');

$email = $_POST['email'] ?? '';
$pass  = $_POST['password'] ?? '';

$q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");

if (!$q || mysqli_num_rows($q) !== 1) {
    echo json_encode([
        "status" => "error",
        "msg" => "Invalid email or password"
    ]);
    exit;
}

$user = mysqli_fetch_assoc($q);

if (!password_verify($pass, $user['password'])) {
    echo json_encode([
        "status" => "error",
        "msg" => "Incorrect password"
    ]);
    exit;
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['name']    = $user['full_name'];
$_SESSION['role']    = $user['role'];

echo json_encode([
    "status" => "success",
    "msg" => "Login successful",
    "redirect" => ($user['role'] === 'admin')
        ? "admin/dashboard.php"
        : "../../index.php"
]);
exit;
