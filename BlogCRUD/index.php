
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog Dashboard</title>
</head>
<body>

<h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>

<p>You have successfully logged in.</p>
<br><br>

<a href="create.php">Create New Post</a>
<br><br>

<a href="read.php">View All Posts</a>
<br><br>
<a href="logout.php">Logout</a>

</body>
</html>
