<?php
session_start();
include "../config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Counts
$students = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='student'")
                 ->fetch_assoc()['total'];

$instructors = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='instructor'")
                    ->fetch_assoc()['total'];

$courses = $conn->query("SELECT COUNT(*) AS total FROM courses")
                ->fetch_assoc()['total'];

$enrollments = $conn->query("SELECT COUNT(*) AS total FROM enrollments")
                    ->fetch_assoc()['total'];

$quizzes = $conn->query("SELECT COUNT(*) AS total FROM quizzes")
                ->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Reports</title>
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
        <h3>Reports Dashboard</h3>
        <div>Welcome, <?php echo $_SESSION['user_name']; ?> 👑</div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="stats">

            <div class="stat-box">
                <h2><?php echo $students; ?></h2>
                <p>Total Students</p>
            </div>

            <div class="stat-box">
                <h2><?php echo $instructors; ?></h2>
                <p>Total Instructors</p>
            </div>

            <div class="stat-box">
                <h2><?php echo $courses; ?></h2>
                <p>Total Courses</p>
            </div>

        </div>

        <br>

        <div class="stats">

            <div class="stat-box">
                <h2><?php echo $enrollments; ?></h2>
                <p>Total Enrollments</p>
            </div>

            <div class="stat-box">
                <h2><?php echo $quizzes; ?></h2>
                <p>Total Quizzes</p>
            </div>

        </div>

    </div>

</div>

</body>
</html>