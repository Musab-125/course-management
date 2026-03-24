<?php
session_start();
include "../config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Approve course
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $conn->query("UPDATE courses SET status='approved' WHERE id=$id");
    $success = "Course Approved Successfully!";
}

// Fetch all courses
$result = $conn->query("
    SELECT courses.*, users.name AS instructor_name 
    FROM courses 
    JOIN users ON courses.instructor_id = users.id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Courses</title>
    <link rel="stylesheet" href="../assets/style.css">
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

    <!-- TOPBAR -->
    <div class="topbar">
        <h3>Manage Courses</h3>
        <div>Welcome, <?php echo $_SESSION['user_name']; ?> 👑</div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="card">
            <h3>All Courses</h3>
            <br>

            <?php if(isset($success)) { ?>
                <div style="background:#d4edda; padding:10px; border-radius:6px; color:#155724; margin-bottom:15px;">
                    <?php echo $success; ?>
                </div>
            <?php } ?>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Instructor_ID</th>
                    <th>Instructor</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php if ($result->num_rows > 0) { ?>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['title']; ?></td>
                            <td><?php echo $row['instructor_id']; ?></td>
                            <td><?php echo $row['instructor_name']; ?></td>
                            <td>
                                <?php if ($row['status'] == 'approved') { ?>
                                    <span style="color:green; font-weight:bold;">Approved</span>
                                <?php } else { ?>
                                    <span style="color:orange; font-weight:bold;">Pending</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'pending') { ?>
                                    <a href="?approve=<?php echo $row['id']; ?>">
                                        <button>Approve</button>
                                    </a>
                                <?php } else { ?>
                                    —
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">No Courses Found</td>
                    </tr>
                <?php } ?>
            </table>

        </div>

    </div>

</div>

</body>
</html>