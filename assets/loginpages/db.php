<?php
// for live server

// $host = "localhost";
// $user = "globalkushti_userlogin";
// $pass = "GlobalWrestling@2026";
// $db   = "globalkushti_auth";



$host = '127.0.0.1'; // or 'localhost'
$port = 3307; // correct MySQL port
$user = 'root';
$pass = '';   // make sure root has no password
$db   = 'global_auth';

$conn = mysqli_connect($host, $user, $pass, $db, $port); // include port

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// echo "Connected successfully!";


?>
