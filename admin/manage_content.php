<?php
include('../config/db.php');

$result = $conn->query("SELECT * FROM content ORDER BY date_posted DESC");
?>

<h2>Manage Website Content</h2>
<a href="add_content.php">➕ Add New Content</a><br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>Title</th>
        <th>Type</th>
        <th>Date Posted</th>
        <th>Actions</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['title'] ?></td>
        <td><?= ucfirst($row['content_type']) ?></td>
        <td><?= $row['date_posted'] ?></td>
        <td>
            <a href="edit_content.php?id=<?= $row['content_id'] ?>">Edit</a> |
            <a href="delete.php?type=content&id=<?= $row['content_id'] ?>" onclick="return confirm('Delete this content?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>