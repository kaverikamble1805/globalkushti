<?php
session_start();

if (
    !isset($_SESSION['role']) ||
    !in_array($_SESSION['role'], ['admin', 'super_admin', 'master_admin'])
) {
    header("Location: loginpages/admin-login.php");
    exit;
}

include __DIR__ . '/../loginpages/db.php';

$countQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM users
    WHERE role = 'user'
");
$countRow = mysqli_fetch_assoc($countQuery);
$totalUsers = $countRow['total'];

$result = mysqli_query($conn, "
    SELECT id, full_name, email, role
    FROM users
    WHERE role = 'user'
");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Global Kushti</title>

    <link rel="apple-touch-icon" href="../images/globallogo.png">
    <link rel="shortcut icon" type="image/x-icon" href="../images/globallogo.png">

    <link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../css/all.min.css">

    <link rel="stylesheet" type="text/css" href="../css/rt-icons.css">

    <link rel="stylesheet" type="text/css" href="../css/animate.min.css">

    <link rel="stylesheet" type="text/css" href="../css/magnific-popup.css">

    <link rel="stylesheet" type="text/css" href="../css/magnific.css">

    <link rel="stylesheet" type="text/css" href="../css/animate.min.css">
    <link rel="stylesheet" type="text/css" href="../css/swiper-bundle.min.css">

    <link rel="stylesheet" type="text/css" href="../css/metisMenu.css">

    <link rel="stylesheet" type="text/css" href="../css/rtsmenu.css">

    <link rel="stylesheet" type="text/css" href="../css/variables/variable2.css">

    <link rel="stylesheet" type="text/css" href="../css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


</head>

<body>
    <section class="section-gap admin-dash-bg">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="text-center">Admin Dashboard</h2>
                </div>

                <div class="col-md-12">
                    <div class="row pt-5">
                        <div class="col-md-4">
                            <h4>Welcome Admin: <b><?php echo $_SESSION['name']; ?></b></h4>
                        </div>
                        <div class="col-md-4">
                            <p class="text-dark fw-bold">Total Users: <b><?php echo $totalUsers; ?></b></p>
                        </div>
                        <div class="col-md-4">
                            <a href="logout.php">Logout</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="pt-5">
                        <!-- <a href="users.php">Manage Users</a><br> -->

                        <h2>All Users</h2>
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-striped table-dark text-center">
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                    </tr>

                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?= $row['id'] ?></td>
                                            <td><?= $row['full_name'] ?></td>
                                            <td><?= $row['email'] ?></td>
                                            <td><?= $row['role'] ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>

</html>