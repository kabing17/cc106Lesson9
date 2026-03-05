<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$pageTitle = 'Welcome';
include 'views/templates/header.php';
?>

<h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
<p class="center">Email: <?php echo htmlspecialchars($_SESSION['email']); ?></p>
<div class="center" style="margin-top: 16px;">
    <a href="logout.php">Logout</a>
</div>

<?php include 'views/templates/footer.php'; ?>