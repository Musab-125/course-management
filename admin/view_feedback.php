<?php
session_start();
include "../config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$result = $conn->query("
SELECT feedbacks.*, users.name AS student_name, courses.title AS course_name
FROM feedbacks
JOIN users ON feedbacks.student_id = users.id
JOIN courses ON feedbacks.course_id = courses.id
ORDER BY feedbacks.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Feedback</title>
<link rel="stylesheet" href="../assets/style.css">

<style>

/* table design */
table{
width:100%;
border-collapse:collapse;
background:white;
border-radius:8px;
overflow:hidden;
box-shadow:0 2px 8px rgba(0,0,0,0.1);
}

th{
background:#343a40;
color:white;
padding:12px;
text-align:left;
}

td{
padding:10px;
border-bottom:1px solid #ddd;
}

tr:hover{
background:#f5f5f5;
}

.rating{
color:orange;
font-weight:bold;
}

.card{
background:white;
padding:20px;
border-radius:8px;
box-shadow:0 2px 8px rgba(0,0,0,0.1);
}

</style>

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

<div class="topbar">
<h3>Student Feedback</h3>
<div>Welcome, <?php echo $_SESSION['user_name']; ?> 👨‍💼</div>
</div>

<div class="content">

<div class="card">

<h2>Feedback List</h2>

<table>

<tr>
<th>Student</th>
<th>Instructor ID</th>
<th>Course</th>
<th>Rating</th>
<th>Comment</th>
<th>Date</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['student_name']; ?></td>

<td><?php echo $row['instructor_id']; ?></td>

<td><?php echo $row['course_name']; ?></td>

<td class="rating">
<?php echo $row['rating']; ?> ⭐
</td>

<td><?php echo $row['comment']; ?></td>

<td><?php echo $row['created_at']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</body>
</html>