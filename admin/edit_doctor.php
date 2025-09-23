<?php
include('../config/db.php');

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "No doctor selected.";
    exit;
}

$doctor_id = $_GET['id'];

// Fetch doctor details
$doctor_query = $conn->prepare("SELECT * FROM doctors WHERE doctor_id = ?");
$doctor_query->bind_param("i", $doctor_id);
$doctor_query->execute();
$doctor_result = $doctor_query->get_result();
$doctor = $doctor_result->fetch_assoc();

// Fetch cities for dropdown
$cities_result = $conn->query("SELECT * FROM cities");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $city_id = $_POST['city_id'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    $update = $conn->prepare("UPDATE doctors SET name = ?, specialization = ?, city_id = ?, email = ?, contact = ? WHERE doctor_id = ?");
    $update->bind_param("ssissi", $name, $specialization, $city_id, $email, $contact, $doctor_id);

    if ($update->execute()) {
        echo "Doctor details updated successfully.";
        echo "<br><a href='manage_doctors.php'>Go back</a>";
        exit;
    } else {
        echo "Update failed: " . $update->error;
    }
}
?>

<h2>Edit Doctor</h2>
<form method="POST">
    <label>Name:</label><input type="text" name="name" value="<?= $doctor['name'] ?>" required><br>
    <label>Specialization:</label><input type="text" name="specialization" value="<?= $doctor['specialization'] ?>"><br>
    <label>City:</label>
    <select name="city_id">
        <?php while($city = $cities_result->fetch_assoc()): ?>
            <option value="<?= $city['city_id'] ?>" <?= $city['city_id'] == $doctor['city_id'] ? 'selected' : '' ?>>
                <?= $city['city_name'] ?>
            </option>
        <?php endwhile; ?>
    </select><br>
    <label>Email:</label><input type="email" name="email" value="<?= $doctor['email'] ?>"><br>
    <label>Contact:</label><input type="text" name="contact" value="<?= $doctor['contact'] ?>"><br>
    <input type="submit" value="Update">
</form>