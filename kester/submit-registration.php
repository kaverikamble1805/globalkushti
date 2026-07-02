<?php
header('Content-Type: application/json');
error_reporting(0);
ini_set('display_errors', 0);

$host = '127.0.0.1';
$port = 3307;
$user = 'root';
$pass = '';
$db   = 'wrestling_db';
// $host = 'localhost';
// $user = 'globalkushti_wrestling_user';
// $pass = 'Wrestling@vct2026';
// $db   = 'globalkushti_wrestling_db';


$conn = mysqli_connect($host, $user, $pass, $db, $port);
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ---------- BASIC DATA ----------
    $fullName  = mysqli_real_escape_string($conn, $_POST['full_name']);
    $contact   = mysqli_real_escape_string($conn, $_POST['contact']);
    $alternate_number = mysqli_real_escape_string($conn, $_POST['alternate_number']);
    $dob       = $_POST['dob']; // only if column exists
    $age       = $_POST['age'];
    $gender    = $_POST['gender'];
    $email     = $_POST['email'] ?? '';
    $country   = $_POST['country'];
    $state     = mysqli_real_escape_string($conn, $_POST['state']);
    $address   = mysqli_real_escape_string($conn, $_POST['address']);
    $current_address = mysqli_real_escape_string($conn, $_POST['current_address']);
    $ageGroup  = $_POST['age_group'];
    $height    = $_POST['height'];
    $signature = mysqli_real_escape_string($conn, $_POST['signature']);
    $place     = mysqli_real_escape_string($conn, $_POST['place'] ?? '');

    // ---------- WEIGHT ----------
    $weight = isset($_POST['weight']) ? implode(', ', $_POST['weight']) : '';

    // ---------- UPLOAD FOLDER ----------
    $uploadDir = "assets/uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // ---------- PHOTO UPLOAD ----------
    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== 0) {
        echo "error";
        exit;
    }

    $allowedImg = ['jpg', 'jpeg', 'png'];
    $photoName = time() . "_photo_" . basename($_FILES['photo']['name']);
    $photoExt = strtolower(pathinfo($photoName, PATHINFO_EXTENSION));

    if (!in_array($photoExt, $allowedImg)) {
        echo "error";
        exit;
    }

    move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $photoName);

    // ---------- ID PROOF UPLOAD ----------
    $allowedId = ['jpg', 'jpeg', 'png', 'pdf'];
    $idProofName = time() . "_id_" . basename($_FILES['id_proof']['name']);
    $idExt = strtolower(pathinfo($idProofName, PATHINFO_EXTENSION));

    if (!in_array($idExt, $allowedId)) {
        echo "error";
        exit;
    }

    move_uploaded_file($_FILES['id_proof']['tmp_name'], $uploadDir . $idProofName);

    // ---------- INSERT QUERY ----------
    $sql = "INSERT INTO registrations
    (full_name, contact, dob, age, gender, email, country, state,
     address, current_address, weight, height, age_group,alternate_number,
     photo, id_proof, signature, place, created_at)
    VALUES
    ('$fullName','$contact','$dob','$age','$gender','$email','$country','$state',
     '$address','$current_address','$weight','$height','$ageGroup', '$alternate_number',
     '$photoName','$idProofName','$signature','$place', NOW())";

    // if (mysqli_query($conn, $sql)) {
    //     echo "success"; // important for modal AJAX
    // } else {
    //     echo "error";
    // }
    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            "status" => "success"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "msg" => mysqli_error($conn)
        ]);
    }
    exit;
}
