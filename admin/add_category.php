<?php
session_start();
include "../config.php";

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['add'])) {

    $category = trim($_POST['category']);

    if (!empty($category)) {

        $sql = "INSERT INTO categories (category_name) VALUES ('$category')";

        if ($conn->query($sql)) {
            $success = "Category Added Successfully!";
        } else {
            $error = "Something went wrong!";
        }

    } else {
        $error = "Category name cannot be empty!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Category</title>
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

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <h3>Add Category</h3>
        <div>Welcome, <?php echo $_SESSION['user_name']; ?> 👑</div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="card">
            <h3>Create New Category</h3>
            <br>

            <?php if(isset($success)) { ?>
                <p style="color:green;"><?php echo $success; ?></p>
            <?php } ?>

            <?php if(isset($error)) { ?>
                <p style="color:red;"><?php echo $error; ?></p>
            <?php } ?>

            <form method="POST">
                <label>Category Name</label>
                <input type="text" name="category" placeholder="Enter category name" required>
                <button type="submit" name="add">Add Category</button>
            </form>
        </div>

    </div>

</div>

</body>
</html>