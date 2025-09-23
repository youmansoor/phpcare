<?php
include('../config/db.php');

// Fetch cities for dropdown
$cities = $conn->query("SELECT * FROM cities");

if (isset($_POST['doctor'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $city_id = $_POST['city_id'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    // Create user
    $docU = $conn->prepare("INSERT INTO users (username, password, role) VALUES ('$username','$password', 'doctor')");
    $docU->execute();
    if ($docU) {
        $user_id = $conn->insert_id;

        // Insert into doctors table
        $doctors = $conn->prepare("INSERT INTO doctors (user_id, name, specialization, city_id, contact, email) VALUES ('$user_id','$name','$specialization','$city_id','$contact','$email')");
        $doctors->execute();
        if ($doctors) {
            echo "Doctor added successfully.";
    } else {
        echo "Error creating user: " . $stmt->error;
    }
}
}
?>

<form method="POST">
    <label>Username:</label><input type="text" name="username" required><br>
    <label>Password:</label><input type="password" name="password" required><br>
    <label>Full Name:</label><input type="text" name="name" required><br>
    <label>Specialization:</label><input type="text" name="specialization"><br>
    <label>City:</label>
    <?php foreach($cities as $city):?>
        <select name="city_id">
            <option value="">Select City</option>
            <option value="<?= $city['city_id'] ?>"><?= $city['city_name'] ?></option>
        <?php endforeach; ?>
    </select><br>
    <label>Contact:</label><input type="text" name="contact"><br>
    <label>Email:</label><input type="email" name="email"><br>
    <button type="submit" name="doctor">Add Doctor</button>
</form>