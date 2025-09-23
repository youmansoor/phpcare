<?php
include('../config/db.php');

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$result = $conn->query("SELECT * FROM cities");
?>

<h2>Manage Cities</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>City Name</th>
        <th>Actions</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['city_name'] ?></td>
        <td>
            <a href="delete.php?type=city&id=<?= $row['city_id'] ?>" onclick="return confirm('Are you sure you want to delete this city?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>