<?php
include('../config/db.php');

if (isset($_POST['content'])) {
    $title = $_POST['title'];
    $type = $_POST['content_type'];
    $body = $_POST['body'];

    $content = $conn->prepare("INSERT INTO content (title, content_type, body) VALUES ('$title','$type','$body')");
    $content->execute();

    if ($content) {
        echo "Content added";
    }
}
?>

<h2>Add New Content</h2>
<form method="POST">
    <label>Title:</label><br>
    <input type="text" name="title" required><br><br>

    <label>Type:</label><br>
    <select name="content_type">
        <option value="disease">Disease</option>
        <option value="prevention">Prevention</option>
        <option value="cure">Cure</option>
        <option value="news">News</option>
    </select><br><br>

    <label>Content:</label><br>
    <textarea name="body" required></textarea><br><br>

    <button type="submit" name="content">Add Content</button>
</form>