<?php
include('../config/db.php');

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "No patient selected.";
    exit;
}

$patient_id = $_GET['id'];

// Fetch patient details
$patient_query = $conn->prepare("SELECT * FROM patients WHERE patient_id = ?");
$patient_query->bind_param("i", $patient_id);
$patient_query->execute();
$result = $patient_query->get_result();
$patient = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    $update = $conn->prepare("UPDATE patients SET name = ?, age = ?, gender = ?, email = ?, contact = ? WHERE patient_id = ?");
    $update->bind_param("sisssi", $name, $age, $gender, $email, $contact, $patient_id);

    if ($update->execute()) {
        echo "Patient details updated successfully.";
        echo "<br><a href='manage_patients.php'>Go back</a>";
        exit;
    } else {
        echo "Update failed: " . $update->error;
    }
}
?>

<h2>Edit Patient</h2>
<form method="POST">
    <label>Name:</label><input type="text" name="name" value="<?= $patient['name'] ?>" required><br>
    <label>Age:</label><input type="number" name="age" value="<?= $patient['age'] ?>"><br>
    <label>Gender:</label>
    <select name="gender">
        <option value="Male" <?= $patient['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
        <option value="Female" <?= $patient['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
        <option value="Other" <?= $patient['gender'] == 'Other' ? 'selected' : '' ?>>Other</option>
    </select><br>
    <label>Email:</label><input type="email" name="email" value="<?= $patient['email'] ?>"><br>
    <label>Contact:</label><input type="text" name="contact" value="<?= $patient['contact'] ?>"><br>
    <input type="submit" value="Update">
</form>