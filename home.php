<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<h1>Welcome, <?php echo $_SESSION['user']; ?>!</h1>
<p>You have successfully logged in using PDO and Password Hashing.</p>
<a href="logout.php">Logout</a>
