<?php
include('../config/db.php');

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "No content selected.";
    exit;
}

$id = $_GET['id'];

$query = $conn->prepare("SELECT * FROM content WHERE content_id = '$id'");
$query->execute();

if (isset($_POST['update'])) {
    $id = $_POST['content_id'];
    $title = $_POST['title'];
    $type = $_POST['content_type'];
    $body = $_POST['body'];

    $update = $conn->prepare("UPDATE content SET title = '$title', content_type = '$type', body = '$body' WHERE content_id = '$id'");
    $update->bind_param("sssi", $title, $type, $body, $id);

    if ($update->execute()) {
        echo "✅ Content updated.";
        echo "<br><a href='manage_content.php'>Back to Content</a>";
        exit;
    }
}
?>

<h2>Edit Content</h2>
<form method="POST">
    <label>Title:</label><br>
    <input type="text" name="title" value="<?php echo $content['title'] ?>" required><br><br>

    <label>Type:</label><br>
    <select name="content_type">
        <option value="disease" <?= $content['content_type'] == 'disease' ? 'selected' : '' ?>>Disease</option>
        <option value="prevention" <?= $content['content_type'] == 'prevention' ? 'selected' : '' ?>>Prevention</option>
        <option value="cure" <?= $content['content_type'] == 'cure' ? 'selected' : '' ?>>Cure</option>
        <option value="news" <?= $content['content_type'] == 'news' ? 'selected' : '' ?>>News</option>
    </select><br><br>

    <label>Content:</label><br>
    <textarea name="body" rows="10" cols="50"><?php echo $content['body'] ?></textarea><br><br>
    <button type="submit" name="update">Update</button>
</form>