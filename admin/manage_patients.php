<?php
include('../config/db.php');

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$query = "SELECT p.patient_id, p.name, p.age, p.gender, p.email, p.contact
          FROM patients p";
$result = $conn->query($query);
?>

<h2>Manage Patients</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Gender</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Actions</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['name'] ?></td>
        <td><?= $row['age'] ?></td>
        <td><?= $row['gender'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['contact'] ?></td>
        <td><a href="edit_patient.php?id=<?= $row['patient_id'] ?>">Edit</a> | <a href="delete.php?type=patient&id=<?= $row['patient_id'] ?>" onclick="return confirm('Are you sure you want to delete this patient?');">Delete</a></td>
    </tr>
    <?php endwhile; ?>
</table>