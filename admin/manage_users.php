<?php
include('../config/db.php');

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$result = $conn->query("SELECT * FROM users");
?>

<h2>Manage Users</h2>
<a href="add_user.php">➕ Add New User</a><br><br>
<table border="1" cellpadding="10">
    <tr>
        <th>User ID</th>
        <th>Username</th>
        <th>Role</th>
        <th>Actions</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['user_id'] ?></td>
        <td><?= $row['username'] ?></td>
        <td><?= ucfirst($row['role']) ?></td>
        <td>
            <!-- Optional edit: <a href="edit_user.php?id=<?= $row['user_id'] ?>">Edit</a> | -->
            <a href="delete.php?type=user&id=<?= $row['user_id'] ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>