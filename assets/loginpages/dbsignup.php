<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json; charset=utf-8');

// include './assets/loginpages/db.php';
include __DIR__ . '/db.php';
$response = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = mysqli_real_escape_string($conn, $_POST['full_name'] ?? '');
    $email   = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $mobile  = mysqli_real_escape_string($conn, $_POST['mobile'] ?? '');
    $country = mysqli_real_escape_string($conn, $_POST['country'] ?? '');
    $pass    = $_POST['password'] ?? '';
    $cpass   = $_POST['confirm_password'] ?? '';

    if ($pass !== $cpass) {
        echo json_encode([
            "status" => "error",
            "msg" => "Passwords do not match"
        ]);
        exit;
    }

    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo json_encode([
            "status" => "error",
            "msg" => "Email already exists"
        ]);
        exit;
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users 
            (full_name, email, mobile, country, password, role)
            VALUES 
            ('$name','$email','$mobile','$country','$hash','user')";

    if (!mysqli_query($conn, $sql)) {
        echo json_encode([
            "status" => "error",
            "msg" => mysqli_error($conn)
        ]);
        exit;
    }

    echo json_encode([
        "status" => "success",
        "msg" => "Registration successful"
    ]);
    exit;
}
