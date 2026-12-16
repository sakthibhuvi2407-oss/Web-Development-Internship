
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    $stmt = mysqli_prepare($conn, "INSERT INTO posts (title, content) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $title, $content);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Post Created Successfully!";
    } else {
        $message = "Error creating post.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Blog Post</title>
</head>
<body>

<h2>Create New Blog Post</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">
    <input type="text" name="title" placeholder="Enter Title" required>
    <br><br>

    <textarea name="content" placeholder="Enter Content" required></textarea>
    <br><br>

    <button type="submit">Create Post</button>
</form>

<a href="index.php">Back to Dashboard</a>

</body>
</html>
