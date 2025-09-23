<?php
include('../config/db.php');

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$query = "SELECT d.doctor_id, d.name, d.specialization, c.city_name, d.email, d.contact 
          FROM doctors d 
          JOIN cities c ON d.city_id = c.city_id";
$result = $conn->query($query);
?>

<h2>Manage Doctors</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>Name</th>
        <th>Specialization</th>
        <th>City</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Actions</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['name'] ?></td>
        <td><?= $row['specialization'] ?></td>
        <td><?= $row['city_name'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['contact'] ?></td>
        <td><a href="edit_doctor.php?id=<?= $row['doctor_id'] ?>">Edit</a> |<a href="delete.php?type=doctor&id=<?= $row['doctor_id'] ?>" onclick="return confirm('Are you sure you want to delete this doctor?');">Delete</a></td>
    </tr>
    <?php endwhile; ?>
</table>