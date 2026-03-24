<?php
session_start();
include "../config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

$courses = $conn->query("
SELECT courses.*
FROM enrollments
JOIN courses ON enrollments.course_id = courses.id
WHERE enrollments.student_id = $student_id
");

if(isset($_POST['submit_feedback'])){

$course_id = $_POST['course'];
$rating = $_POST['rating'];
$comment = $_POST['comment'];

$course_data = $conn->query("SELECT instructor_id FROM courses WHERE id=$course_id")->fetch_assoc();
$instructor_id = $course_data['instructor_id'];

$sql = "INSERT INTO feedbacks (student_id,instructor_id,course_id,rating,comment)
VALUES ('$student_id','$instructor_id','$course_id','$rating','$comment')";

$conn->query($sql);

$success = "Feedback submitted successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Course Feedback</title>

<style>

body{
margin:0;
font-family:Arial;
background:#f4f6f9;
}

/* Sidebar */

.sidebar{
width:220px;
height:100vh;
background:#2c3e50;
position:fixed;
padding-top:20px;
}

.sidebar h2{
color:white;
text-align:center;
}

.sidebar a{
display:block;
color:white;
padding:12px 20px;
text-decoration:none;
}

.sidebar a:hover{
background:#34495e;
}

/* Main */

.main{
margin-left:220px;
}

/* Topbar */

.topbar{
background:white;
padding:15px 25px;
display:flex;
justify-content:space-between;
box-shadow:0 2px 6px rgba(0,0,0,0.1);
}

/* Content */

.content{
padding:40px;
}

/* Feedback Card */

.feedback-card{
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 4px 12px rgba(0,0,0,0.1);
max-width:600px;
margin:auto;
}

.feedback-card h3{
margin-bottom:20px;
text-align:center;
}

/* Inputs */

select, textarea{
width:100%;
padding:10px;
margin-top:6px;
border:1px solid #ccc;
border-radius:6px;
font-size:14px;
}

textarea{
height:100px;
resize:none;
}

/* Button */

.submit-btn{
width:100%;
background:#007bff;
color:white;
padding:12px;
border:none;
border-radius:6px;
font-size:16px;
cursor:pointer;
}

.submit-btn:hover{
background:#0056b3;
}

/* Success Message */

.success{
background:#d4edda;
padding:10px;
border-radius:6px;
color:#155724;
margin-bottom:15px;
text-align:center;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>Student Panel</h2>

<a href="dashboard.php">🏠 Dashboard</a>
<a href="browse_courses.php">📚 Browse Courses</a>
<a href="my_courses.php">🎓 My Courses</a>
<a href="quizzes.php">📝 Quizzes</a>
<a href="results.php">📊 Results</a>
<a href="course_details.php">⭐ Feedback</a>
<a href="../logout.php">🚪 Logout</a>

</div>

<div class="main">

<div class="topbar">
<h3>Course Feedback</h3>
<div>Welcome, <?php echo $_SESSION['user_name']; ?> 👋</div>
</div>

<div class="content">

<div class="feedback-card">

<h3>Submit Feedback</h3>

<?php if(isset($success)){ ?>
<div class="success">
<?php echo $success; ?>
</div>
<?php } ?>

<form method="POST">

<label>Select Course</label>

<select name="course" required>
<option value="">Select Course</option>

<?php while($row=$courses->fetch_assoc()){ ?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['title']; ?>
</option>

<?php } ?>

</select>

<br><br>

<label>Rating</label>

<select name="rating" required>
<option value="">Select Rating</option>
<option value="5">⭐⭐⭐⭐⭐ Excellent</option>
<option value="4">⭐⭐⭐⭐ Good</option>
<option value="3">⭐⭐⭐ Average</option>
<option value="2">⭐⭐ Poor</option>
<option value="1">⭐ Very Bad</option>
</select>

<br><br>

<label>Comment</label>

<textarea name="comment" placeholder="Write your feedback"></textarea>

<br><br>

<button type="submit" name="submit_feedback" class="submit-btn">
Submit Feedback
</button>

</form>

</div>

</div>

</div>

</body>
</html>