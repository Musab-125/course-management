<?php
session_start();
include "../config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: quizzes.php");
    exit();
}

$quiz_id = $_GET['id'];

$check = $conn->query("
SELECT quizzes.id 
FROM quizzes
JOIN courses ON quizzes.course_id = courses.id
JOIN enrollments ON enrollments.course_id = courses.id
WHERE quizzes.id = $quiz_id 
AND enrollments.student_id = $student_id
");

if ($check->num_rows == 0) {
    header("Location: quizzes.php");
    exit();
}

if (isset($_POST['submit'])) {

$score = 0;

$questions = $conn->query("SELECT * FROM questions WHERE quiz_id=$quiz_id");
$total = $questions->num_rows;

while ($row = $questions->fetch_assoc()) {

$qid = $row['id'];
$correct = $row['correct_answer'];

if (isset($_POST[$qid]) && $_POST[$qid] == $correct) {
$score++;
}
}

$conn->query("INSERT INTO results (student_id, quiz_id, score)
VALUES ($student_id, $quiz_id, $score)");
?>

<!DOCTYPE html>
<html>
<head>
<title>Quiz Result</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
margin:0;
}

.result-box{
background:white;
padding:40px;
border-radius:10px;
box-shadow:0 4px 12px rgba(0,0,0,0.1);
max-width:500px;
margin:100px auto;
text-align:center;
}

.result-box h2{
color:#28a745;
}

.btn{
display:inline-block;
margin-top:15px;
background:#007bff;
color:white;
padding:10px 18px;
border-radius:6px;
text-decoration:none;
}

</style>

</head>

<body>

<div class="result-box">

<h2>Quiz Submitted Successfully 🎉</h2>

<h3>Your Score: <?php echo $score; ?> / <?php echo $total; ?></h3>

<a href="quizzes.php" class="btn">Back to Quizzes</a>

</div>

</body>
</html>

<?php
exit();
}

$questions = $conn->query("SELECT * FROM questions WHERE quiz_id=$quiz_id");
?>

<!DOCTYPE html>
<html>
<head>
<title>Attempt Quiz</title>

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
box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

/* Content */

.content{
padding:30px;
max-width:900px;
}

/* Question card */

.question-card{
background:white;
padding:20px;
border-radius:8px;
box-shadow:0 2px 8px rgba(0,0,0,0.08);
margin-bottom:20px;
}

.question-card h4{
margin-bottom:10px;
color:#007bff;
}

.options label{
display:block;
padding:8px;
margin-bottom:5px;
cursor:pointer;
border-radius:5px;
}

.options label:hover{
background:#f1f1f1;
}

/* Submit button */

.submit-btn{
width:100%;
padding:12px;
background:#28a745;
color:white;
border:none;
border-radius:6px;
font-size:16px;
cursor:pointer;
}

.submit-btn:hover{
background:#218838;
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
<h3>Quiz Attempt</h3>
<div>Welcome, <?php echo $_SESSION['user_name']; ?> 🎓</div>
</div>

<div class="content">

<?php if ($questions->num_rows > 0) { ?>

<form method="POST">

<?php
$count = 1;
while ($row = $questions->fetch_assoc()) {
?>

<div class="question-card">

<h4>Question <?php echo $count++; ?></h4>

<p><strong><?php echo $row['question']; ?></strong></p>

<div class="options">

<label>
<input type="radio" name="<?php echo $row['id']; ?>" value="option1">
<?php echo $row['option1']; ?>
</label>

<label>
<input type="radio" name="<?php echo $row['id']; ?>" value="option2">
<?php echo $row['option2']; ?>
</label>

<label>
<input type="radio" name="<?php echo $row['id']; ?>" value="option3">
<?php echo $row['option3']; ?>
</label>

<label>
<input type="radio" name="<?php echo $row['id']; ?>" value="option4">
<?php echo $row['option4']; ?>
</label>

</div>

</div>

<?php } ?>

<button type="submit" name="submit" class="submit-btn">
Submit Quiz
</button>

</form>

<?php } else { ?>

<div style="background:#fff3cd;padding:15px;border-radius:6px;color:#856404;">
No questions available for this quiz.
</div>

<?php } ?>

</div>

</div>

</body>
</html>