<?php
include "../config.php";

$dept_id = $_GET['dept'];

$result = $conn->query("
SELECT * FROM modules 
WHERE department_id = $dept_id
");
?>

<h2>Select Module</h2>

<?php while($row=$result->fetch_assoc()){ ?>

<a href="module_details.php?id=<?php echo $row['id']; ?>">
<?php echo $row['module_name']; ?>
</a>
<br><br>

<?php } ?>