<?php
include('../config/db.php');

if (isset($_POST['user'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Check if username already exists
    $users = $conn->prepare("INSERT INTO users (username, password, role) VALUES ('$username','$password', '$role')");
    $users->execute();

    if ($users) {
        echo "User added";
    }
}
?>

<h2>Add New User</h2>
<form method="POST">
    <label>Username:</label><input type="text" name="username" required><br>
    <label>Password:</label><input type="password" name="password" required><br>
    <label>Role:</label>
    <select name="role">
        <option value="admin">Admin</option>
        <option value="doctor">Doctor</option>
        <option value="patient">Patient</option>
    </select><br>
    <button type="submit" name="user">Add User</button>
</form>