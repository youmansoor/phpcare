<?php
include('../config/db.php');

if (isset($_POST['city'])) {
    $city = trim($_POST['city_name']);

    $cities = $conn->prepare("INSERT INTO cities (city_name) VALUES ('$city')");
    $cities->execute();
    
    if($cities){
        echo "City Inserted";
    }
}
?>

<form method="POST" action="">
    <label>City Name:</label>
    <input type="text" name="city_name" required>
    <button type="submit" name="city">Submit</button>
</form>