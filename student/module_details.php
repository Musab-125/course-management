<?php
include "../config.php";

$module_id = $_GET['id'];

$lessons = $conn->query("
SELECT * FROM lessons 
WHERE module_id = $module_id
");
?>

<h2>Module Lessons</h2>

<?php while($row=$lessons->fetch_assoc()){ ?>

<h3><?php echo $row['title']; ?></h3>

<?php if($row['video_url']){ ?>
<a href="<?php echo $row['video_url']; ?>">Watch Video</a>
<?php } ?>

<?php if($row['video_file']){ ?>

<video width="400" controls>
<source src="../uploads/videos/<?php echo $row['video_file']; ?>">
</video>

<?php } ?>

<?php if($row['file_path']){ ?>

<a href="../uploads/pdfs/<?php echo $row['file_path']; ?>">Download PDF</a>

<?php } ?>

<hr>

<?php } ?>