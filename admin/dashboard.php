<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Admin Panel</h2>
   <a href="dashboard.php">🏠 Dashboard</a>
    <a href="add_category.php">➕ Add Category</a>
    <a href="view_categories.php">📂 View Categories</a>
    <a href="manage_courses.php">📚 Manage Courses</a>
    <a href="reports.php">📊 Reports</a>
    <a href="view_feedback.php">⭐ Feedback</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <h3>Admin Dashboard</h3>
        <div>Welcome, <?php echo $_SESSION['user_name']; ?> 👑</div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- BEAUTIFUL STAT BOXES -->
        <div class="stats">

            <div class="stat-box">
                <h2>📂</h2>
                <h3>Categories</h3>
                <p>Manage course categories</p>
            </div>

            <div class="stat-box">
                <h2>📚</h2>
                <h3>Courses</h3>
                <p>Approve & manage courses</p>
            </div>

            <div class="stat-box">
                <h2>👥</h2>
                <h3>Users</h3>
                <p>Monitor system users</p>
            </div>

        </div>

        <div class="card">
            <h3>Quick Actions</h3>
            <br>
            <a href="add_category.php"><button>Add New Category</button></a>
            <a href="manage_courses.php"><button>Manage Courses</button></a>
            <a href="reports.php"><button>View Reports</button></a>
        </div>

    </div>

</div>

</body>
</html>