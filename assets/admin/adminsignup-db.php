<?php
header('Content-Type: application/json');

// DO NOT CHECK SESSION HERE ❌
// session_start();  

include __DIR__ . '/../loginpages/db.php';

$name    = $_POST['full_name'] ?? '';
$email   = $_POST['email'] ?? '';
$mobile  = $_POST['mobile'] ?? '';
$country = $_POST['country'] ?? '';
$role    = $_POST['role'] ?? '';
$pass    = $_POST['password'] ?? '';
$cpass   = $_POST['confirm_password'] ?? '';

if ($pass !== $cpass) {
    echo json_encode(["status"=>"error","msg"=>"Passwords do not match"]);
    exit;
}

$allowedRoles = ['admin','super_admin','master_admin'];
if (!in_array($role, $allowedRoles)) {
    echo json_encode(["status"=>"error","msg"=>"Invalid admin role"]);
    exit;
}

$check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
if (mysqli_num_rows($check) > 0) {
    echo json_encode(["status"=>"error","msg"=>"Email already exists"]);
    exit;
}

$hash = password_hash($pass, PASSWORD_DEFAULT);

$sql = "INSERT INTO users
(full_name,email,mobile,country,password,role)
VALUES
('$name','$email','$mobile','$country','$hash','$role')";

if (!mysqli_query($conn, $sql)) {
    echo json_encode(["status"=>"error","msg"=>mysqli_error($conn)]);
    exit;
}

echo json_encode([
    "status" => "success",
    "msg" => "Admin created successfully"
]);
