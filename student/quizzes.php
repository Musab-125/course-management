<?php
session_start();
include "../config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

$result = $conn->query("
SELECT quizzes.*, courses.title AS course_title
FROM quizzes
JOIN courses ON quizzes.course_id = courses.id
JOIN enrollments ON enrollments.course_id = courses.id
WHERE enrollments.student_id = $student_id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Available Quizzes</title>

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
margin-bottom:20px;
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
padding:30px;
}

/* Grid */

.quiz-grid{
display:grid;
grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
gap:20px;
}

/* Quiz Card */

.quiz-card{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 3px 10px rgba(0,0,0,0.08);
transition:0.3s;
}

.quiz-card:hover{
transform:translateY(-6px);
}

.quiz-card h3{
margin-bottom:10px;
color:#333;
}

.quiz-card p{
color:#666;
}

/* Button */

.quiz-btn{
display:inline-block;
margin-top:10px;
background:#dc3545;
color:white;
padding:8px 14px;
border-radius:6px;
text-decoration:none;
}

.quiz-btn:hover{
background:#c82333;
}

/* Alert */

.alert{
background:#fff3cd;
padding:15px;
border-radius:6px;
color:#856404;
}

/* Back link */

.back{
display:inline-block;
margin-top:20px;
color:#007bff;
text-decoration:none;
}

.back:hover{
text-decoration:underline;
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
<h3>Available Quizzes</h3>
<div>Welcome, <?php echo $_SESSION['user_name']; ?> 🎓</div>
</div>

<div class="content">

<?php if ($result->num_rows > 0) { ?>

<div class="quiz-grid">

<?php while ($row = $result->fetch_assoc()) { ?>

<div class="quiz-card">

<h3><?php echo $row['title']; ?></h3>

<p><strong>Course:</strong> <?php echo $row['course_title']; ?></p>

<a href="attempt_quiz.php?id=<?php echo $row['id']; ?>" class="quiz-btn">
Start Quiz
</a>

</div>

<?php } ?>

</div>

<?php } else { ?>

<div class="alert">
No quizzes available yet for your enrolled courses.
</div>

<?php } ?>

<a href="dashboard.php" class="back">
← Back to Dashboard
</a>

</div>

</div>

</body>
</html>