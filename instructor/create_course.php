<?php
session_start();
include "../config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'instructor') {
    header("Location: ../login.php");
    exit();
}

// Fetch categories
$categories = $conn->query("SELECT * FROM categories");

if (isset($_POST['create'])) {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category_id = $_POST['category'];
    $instructor_id = $_SESSION['user_id'];
    $status = "pending"; // waiting for admin approval

    if (!empty($title) && !empty($description)) {

        $sql = "INSERT INTO courses (title, description, category_id, instructor_id, status)
                VALUES ('$title', '$description', '$category_id', '$instructor_id', '$status')";

        if ($conn->query($sql)) {
            $success = "Course Created Successfully! Waiting for Admin Approval.";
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
    <title>Create Course</title>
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
        <h3>Create Course</h3>
        <div>Welcome, <?php echo $_SESSION['user_name']; ?> 👨‍🏫</div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="card" style="max-width:600px; margin:auto;">
            <h3 style="text-align:center; margin-bottom:20px;">New Course Details</h3>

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

            <form method="POST">

                <label>Course Title</label>
                <input type="text" name="title" placeholder="Enter course title" required>

                <label>Description</label>
                <textarea name="description" placeholder="Enter course description" rows="4" required></textarea>

                <label>Category</label>
                <select name="category" required>
                    <option value="">Select Category</option>
                    <?php while ($row = $categories->fetch_assoc()) { ?>
                        <option value="<?php echo $row['id']; ?>">
                            <?php echo $row['category_name']; ?>
                        </option>
                    <?php } ?>
                </select>

                <button type="submit" name="create" style="width:100%; margin-top:10px;">
                    Create Course
                </button>

            </form>
        </div>

    </div>

</div>

</body>
</html>