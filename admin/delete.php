<?php
include('../config/db.php');

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['type']) || !isset($_GET['id'])) {
    die("Invalid request.");
}

$type = $_GET['type'];
$id = (int)$_GET['id']; // Sanitize ID

switch ($type) {
    case 'city':
        $stmt = $conn->prepare("DELETE FROM cities WHERE city_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: manage_cities.php");
        break;

    case 'doctor':
        // Optional: Delete related user record
        $get_user = $conn->prepare("SELECT user_id FROM doctors WHERE doctor_id = ?");
        $get_user->bind_param("i", $id);
        $get_user->execute();
        $res = $get_user->get_result();
        if ($row = $res->fetch_assoc()) {
            $user_id = $row['user_id'];
            $conn->query("DELETE FROM users WHERE user_id = $user_id");
        }
        $stmt = $conn->prepare("DELETE FROM doctors WHERE doctor_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: manage_doctors.php");
        break;

    case 'patient':
        $get_user = $conn->prepare("SELECT user_id FROM patients WHERE patient_id = ?");
        $get_user->bind_param("i", $id);
        $get_user->execute();
        $res = $get_user->get_result();
        if ($row = $res->fetch_assoc()) {
            $user_id = $row['user_id'];
            $conn->query("DELETE FROM users WHERE user_id = $user_id");
        }
        $stmt = $conn->prepare("DELETE FROM patients WHERE patient_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: manage_patients.php");
        break;
        
    case 'user':
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: manage_users.php");
        break;
    case 'content':
        $stmt = $conn->prepare("DELETE FROM content WHERE content_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: manage_content.php");
        break;

    default:
        echo "Invalid delete type.";
}
?>