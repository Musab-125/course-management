<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
}
?>

<h2>Admin Dashboard</h2>
<link rel="stylesheet" href="../assets/style.css">
Welcome <?php echo $_SESSION['user_name']; ?>