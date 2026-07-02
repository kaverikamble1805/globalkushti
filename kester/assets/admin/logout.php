<?php
session_start();
session_destroy();
header("Location: loginpages/admin-login.php");
?>
