<?php
session_start();
include "../config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'instructor') {
    header("Location: ../login.php");
    exit();
}

$instructor_id = $_SESSION['user_id'];

// Get approved instructor courses
$courses = $conn->query("
    SELECT * FROM courses 
    WHERE instructor_id=$instructor_id 
    AND status='approved'
");

if (isset($_POST['create'])) {

    $course_id = $_POST['course'];
    $title = trim($_POST['title']);

    if (!empty($course_id) && !empty($title)) {

        if ($conn->query("INSERT INTO quizzes (course_id, title)
                          VALUES ('$course_id', '$title')")) {
            $success = "Quiz Created Successfully!";
        } else {
            $error = "Database Error!";
        }

    } else {
        $error = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Quiz</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Instructor Panel</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="create_course.php">📚 Create Course</a>
    <a href="add_lesson.php">📖 Add Lesson</a>
    <a href="add_quiz.php">📝 Create Quiz</a>
    <a href="add_question.php">❓ Add Question</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <h3>Create Quiz</h3>
        <div>Welcome, <?php echo $_SESSION['user_name']; ?> 👨‍🏫</div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="card" style="max-width:600px; margin:auto;">
            <h3 style="text-align:center; margin-bottom:20px;">Quiz Details</h3>

            <?php if(isset($success)) { ?>
                <div style="background:#d4edda; padding:10px; border-radius:6px; color:#155724; margin-bottom:15px;">
                    <?php echo $success; ?>
                </div>
            <?php } ?>

            <?php if(isset($error)) { ?>
                <div style="background:#f8d7da; padding:10px; border-radius:6px; color:#721c24; margin-bottom:15px;">
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <?php if ($courses->num_rows > 0) { ?>

            <form method="POST">

                <label>Select Course</label>
                <select name="course" required>
                    <option value="">Select Course</option>
                    <?php while ($row = $courses->fetch_assoc()) { ?>
                        <option value="<?php echo $row['id']; ?>">
                            <?php echo $row['title']; ?>
                        </option>
                    <?php } ?>
                </select>

                <label>Quiz Title</label>
                <input type="text" name="title" placeholder="Enter quiz title" required>

                <button type="submit" name="create" style="width:100%; margin-top:10px;">
                    Create Quiz
                </button>

            </form>

            <?php } else { ?>

                <div style="background:#fff3cd; padding:10px; border-radius:6px; color:#856404;">
                    No approved courses found. Please create and get approval first.
                </div>

            <?php } ?>

        </div>

    </div>

</div>

</body>
</html>