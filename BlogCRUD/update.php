<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM posts WHERE id=$id");
$post = mysqli_fetch_assoc($result);

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    $stmt = mysqli_prepare($conn, "UPDATE posts SET title=?, content=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssi", $title, $content, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: read.php");
        exit;
    } else {
        $message = "Update Failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Post</title>
</head>
<body>

<h2>Edit Blog Post</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">
    <input type="text" name="title"
    value="<?php echo htmlspecialchars($post['title']); ?>" required>

    <br><br>

    <textarea name="content" required><?php
    echo htmlspecialchars($post['content']);
    ?></textarea>

    <br><br>

    <button type="submit">Update Post</button>
</form>

</body>
</html>