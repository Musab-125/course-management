<?php
session_start();
include "../config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$result = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Categories</title>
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
        <h3>All Categories</h3>
        <div>Welcome, <?php echo $_SESSION['user_name']; ?> 👑</div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="card">
            <h3>Category List</h3>
            <br>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                </tr>

                <?php if ($result->num_rows > 0) { ?>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['category_name']; ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="2" style="text-align:center;">No Categories Found</td>
                    </tr>
                <?php } ?>
            </table>

        </div>

    </div>

</div>

</body>
</html>