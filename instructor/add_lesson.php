<?php
session_start();
include "../config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'instructor') {
    header("Location: ../login.php");
    exit();
}

$instructor_id = $_SESSION['user_id'];

/* Get instructor approved courses */
$courses = $conn->query("SELECT * FROM courses 
                         WHERE instructor_id=$instructor_id 
                         AND status='approved'");

if (isset($_POST['add'])) {

    $course_id = $_POST['course'];
    $title = trim($_POST['title']);
    $video_url = trim($_POST['video']);

    $video_file = "";
    $pdf_file = "";

    /* Upload Video File */
    if (!empty($_FILES['video_file']['name'])) {

        $video_name = time() . "_" . $_FILES['video_file']['name'];
        $video_tmp = $_FILES['video_file']['tmp_name'];

        move_uploaded_file($video_tmp, "../uploads/videos/" . $video_name);

        $video_file = $video_name;
    }

    /* Upload PDF File */
    if (!empty($_FILES['pdf_file']['name'])) {

        $pdf_name = time() . "_" . $_FILES['pdf_file']['name'];
        $pdf_tmp = $_FILES['pdf_file']['tmp_name'];

        move_uploaded_file($pdf_tmp, "../uploads/pdfs/" . $pdf_name);

        $pdf_file = $pdf_name;
    }

    $sql = "INSERT INTO lessons (course_id, title, video_url, video_file, file_path)
            VALUES ('$course_id', '$title', '$video_url', '$video_file', '$pdf_file')";

    if ($conn->query($sql)) {
        $success = "Lesson Added Successfully!";
    } else {
        $error = "Database Error!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Lesson</title>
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

<div class="topbar">
    <h3>Add Lesson</h3>
    <div>Welcome, <?php echo $_SESSION['user_name']; ?> 👨‍🏫</div>
</div>

<div class="content">

<div class="card" style="max-width:650px; margin:auto;">

<h3 style="text-align:center;margin-bottom:20px;">Lesson Details</h3>

<?php if(isset($success)) { ?>
<div style="background:#d4edda;padding:10px;border-radius:6px;color:#155724;margin-bottom:15px;">
<?php echo $success; ?>
</div>
<?php } ?>

<?php if(isset($error)) { ?>
<div style="background:#f8d7da;padding:10px;border-radius:6px;color:#721c24;margin-bottom:15px;">
<?php echo $error; ?>
</div>
<?php } ?>

<?php if ($courses->num_rows > 0) { ?>

<form method="POST" enctype="multipart/form-data">

<label>Select Course</label>
<select name="course" required>
<option value="">Select Course</option>

<?php while ($row = $courses->fetch_assoc()) { ?>
<option value="<?php echo $row['id']; ?>">
<?php echo $row['title']; ?>
</option>
<?php } ?>

</select>

<label>Lesson Title</label>
<input type="text" name="title" placeholder="Enter lesson title" required>

<label>YouTube Video Link (Optional)</label>
<input type="text" name="video" placeholder="Paste YouTube link">

<label>Upload Video File (MP4)</label>
<input type="file" name="video_file" accept="video/mp4,video/webm">

<label>Upload PDF File</label>
<input type="file" name="pdf_file" accept=".pdf">

<button type="submit" name="add" style="width:100%;margin-top:10px;">
Add Lesson
</button>

</form>

<?php } else { ?>

<div style="background:#fff3cd;padding:10px;border-radius:6px;color:#856404;">
No approved courses found. Please create and get approval first.
</div>

<?php } ?>

</div>
</div>
</div>

</body>
</html>