<?php
session_start();
include __DIR__ . '/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status"=>"error"]);
    exit;
}

$uid = $_SESSION['user_id'];
$profileImageName = null;

if(isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0){

    $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
    $profileImageName = "user_" . $uid . "_" . time() . "." . $ext;

    move_uploaded_file(
        $_FILES['profile_image']['tmp_name'],
        __DIR__ . "/../../uploads/" . $profileImageName
    );
}

if($profileImageName){
    $stmt = $conn->prepare("
        UPDATE users
        SET full_name=?, email=?, mobile=?, country=?, profile_image=?
        WHERE id=?
    ");
    $stmt->bind_param(
        "sssssi",
        $_POST['full_name'],
        $_POST['email'],
        $_POST['mobile'],
        $_POST['country'],
        $profileImageName,
        $uid
    );
} else {
    $stmt = $conn->prepare("
        UPDATE users
        SET full_name=?, email=?, mobile=?, country=?
        WHERE id=?
    ");
    $stmt->bind_param(
        "ssssi",
        $_POST['full_name'],
        $_POST['email'],
        $_POST['mobile'],
        $_POST['country'],
        $uid
    );
}

if($stmt->execute()){
    echo json_encode(["status"=>"success"]);
} else {
    echo json_encode(["status"=>"error"]);
}
exit;
