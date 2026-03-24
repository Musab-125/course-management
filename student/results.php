<?php
session_start();
include "../config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

$result = $conn->query("
SELECT quizzes.title, results.score, results.taken_at
FROM results
JOIN quizzes ON results.quiz_id = quizzes.id
WHERE results.student_id = $student_id
ORDER BY results.taken_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Quiz Results</title>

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

.result-grid{
display:grid;
grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
gap:20px;
}

/* Result Card */

.result-card{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 3px 10px rgba(0,0,0,0.08);
transition:0.3s;
}

.result-card:hover{
transform:translateY(-5px);
}

.result-card h3{
margin-bottom:10px;
color:#333;
}

/* Score Badge */

.score{
display:inline-block;
background:#007bff;
color:white;
padding:5px 10px;
border-radius:6px;
font-weight:bold;
}

/* Alert */

.alert{
background:#fff3cd;
padding:15px;
border-radius:6px;
color:#856404;
}

/* Back Button */

.back{
display:inline-block;
margin-top:20px;
text-decoration:none;
color:#007bff;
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
<h3>My Quiz Results</h3>
<div>Welcome, <?php echo $_SESSION['user_name']; ?> 🎓</div>
</div>

<div class="content">

<?php if ($result->num_rows > 0) { ?>

<div class="result-grid">

<?php while ($row = $result->fetch_assoc()) { ?>

<div class="result-card">

<h3><?php echo $row['title']; ?></h3>

<p>
<strong>Score:</strong>
<span class="score"><?php echo $row['score']; ?></span>
</p>

<p>
<strong>Date:</strong><br>
<?php echo date("F d, Y - h:i A", strtotime($row['taken_at'])); ?>
</p>

</div>

<?php } ?>

</div>

<?php } else { ?>

<div class="alert">
You have not attempted any quizzes yet.
</div>

<?php } ?>

<a href="dashboard.php" class="back">
← Back to Dashboard
</a>

</div>

</div>

</body>
</html>