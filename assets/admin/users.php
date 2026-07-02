<?php
// include __DIR__ . '/admin-auth.php';
include __DIR__ . '/../loginpages/db.php';

$result = mysqli_query($conn, "
    SELECT id, full_name, email, role
    FROM users
    WHERE role = 'user'
");

?>

<h2>All Users</h2>

<table border="1" cellpadding="10">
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
