<?php
session_start();
include "../config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'instructor') {
    header("Location: ../login.php");
    exit();
}

$instructor_id = $_SESSION['user_id'];

// Get quizzes created by this instructor
$quizzes = $conn->query("
    SELECT quizzes.* 
    FROM quizzes
    JOIN courses ON quizzes.course_id = courses.id
    WHERE courses.instructor_id = $instructor_id
");

if (isset($_POST['add'])) {

    $quiz_id = $_POST['quiz'];
    $question = trim($_POST['question']);
    $option1 = trim($_POST['option1']);
    $option2 = trim($_POST['option2']);
    $option3 = trim($_POST['option3']);
    $option4 = trim($_POST['option4']);
    $correct = $_POST['correct'];

    if (!empty($quiz_id) && !empty($question) && !empty($option1)
        && !empty($option2) && !empty($option3) && !empty($option4)) {

        $sql = "INSERT INTO questions 
                (quiz_id, question, option1, option2, option3, option4, correct_answer)
                VALUES 
                ('$quiz_id', '$question', '$option1', '$option2', '$option3', '$option4', '$correct')";

        if ($conn->query($sql)) {
            $success = "Question Added Successfully!";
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
    <title>Add Question</title>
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
        <h3>Add Question</h3>
        <div>Welcome, <?php echo $_SESSION['user_name']; ?> 👨‍🏫</div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="card" style="max-width:700px; margin:auto;">
            <h3 style="text-align:center; margin-bottom:20px;">Question Details</h3>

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

            <?php if ($quizzes->num_rows > 0) { ?>

            <form method="POST">

                <label>Select Quiz</label>
                <select name="quiz" required>
                    <option value="">Select Quiz</option>
                    <?php while ($row = $quizzes->fetch_assoc()) { ?>
                        <option value="<?php echo $row['id']; ?>">
                            <?php echo $row['title']; ?>
                        </option>
                    <?php } ?>
                </select>

                <label>Question</label>
                <textarea name="question" rows="3" placeholder="Enter question here..." required></textarea>

                <label>Option 1</label>
                <input type="text" name="option1" required>

                <label>Option 2</label>
                <input type="text" name="option2" required>

                <label>Option 3</label>
                <input type="text" name="option3" required>

                <label>Option 4</label>
                <input type="text" name="option4" required>

                <label>Correct Answer</label>
                <select name="correct" required>
                    <option value="option1">Option 1</option>
                    <option value="option2">Option 2</option>
                    <option value="option3">Option 3</option>
                    <option value="option4">Option 4</option>
                </select>

                <button type="submit" name="add" style="width:100%; margin-top:10px;">
                    Add Question
                </button>

            </form>

            <?php } else { ?>

                <div style="background:#fff3cd; padding:10px; border-radius:6px; color:#856404;">
                    No quizzes found. Please create a quiz first.
                </div>

            <?php } ?>

        </div>

    </div>

</div>

</body>
</html>