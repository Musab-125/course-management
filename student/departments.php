<?php
include "../config.php";

$result = $conn->query("SELECT * FROM departments");
?>

<h2>Select Department</h2>

<?php while($row=$result->fetch_assoc()){ ?>

<a href="modules.php?dept=<?php echo $row['id']; ?>">
<?php echo $row['department_name']; ?>
</a>
<br><br>

<?php } ?>