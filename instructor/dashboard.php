<?php
session_start();
if ($_SESSION['role'] != 'instructor') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Instructor Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>LMS</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="create_course.php">Create Course</a>
    <a href="add_lesson.php">Add Lesson</a>
    <a href="add_quiz.php">Create Quiz</a>
    <a href="add_question.php">Add Question</a>
    <a href="../logout.php">Logout</a>
</div>

<!-- Main Content -->
<div class="main">

    <!-- Topbar -->
    <div class="topbar">
        <h3>Instructor Panel</h3>
        <div>Welcome, <?php echo $_SESSION['user_name']; ?> 👨‍🏫</div>
    </div>

    <!-- Page Content -->
    <div class="content">

        <div class="stats">
            <div class="stat-box">
                <h3>Create Course</h3>
                <p>Start a new course</p>
            </div>

            <div class="stat-box">
                <h3>Add Lessons</h3>
                <p>Upload learning materials</p>
            </div>

            <div class="stat-box">
                <h3>Manage Quizzes</h3>
                <p>Create & edit quizzes</p>
            </div>
        </div>

        <div class="card">
            <h3>Quick Actions</h3>
            <br>
            <a href="create_course.php"><button>Create Course</button></a>
            <a href="add_lesson.php"><button>Add Lesson</button></a>
            <a href="add_quiz.php"><button>Create Quiz</button></a>
        </div>

    </div>

</div>

</body>
</html>