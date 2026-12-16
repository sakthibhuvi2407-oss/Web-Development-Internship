<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Blog Posts</title>
</head>
<body>

<h2>All Blog Posts</h2>

<?php while ($post = mysqli_fetch_assoc($result)) { ?>

    <h3><?php echo htmlspecialchars($post['title']); ?></h3>

    <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
<a href="update.php?id=<?php echo $post['id']; ?>">Edit</a>
<a href="delete.php?id=<?php echo $post['id']; ?>"
onclick="return confirm('Are you sure you want to delete this post?');">
Delete
</a>
    <hr>

<?php } ?>

<a href="index.php">Back to Dashboard</a>

</body>
</html>