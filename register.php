<?php
include "config.php";

$departments = $conn->query("SELECT * FROM departments");

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $raw_password = $_POST['password'];
    $role = $_POST['role'];
    $department_id = isset($_POST['department_id']) ? $_POST['department_id'] : NULL;
    $status = "active";

    // Password length check
    if (strlen($raw_password) > 8) {
        $error = "Password must not exceed 8 characters!";
    } else {

        $password = password_hash($raw_password, PASSWORD_DEFAULT);

        $check = $conn->query("SELECT * FROM users WHERE email='$email'");

        if ($check && $check->num_rows > 0) {
            $error = "Email already exists!";
        } else {

            if($role == "student"){

                $sql = "INSERT INTO users (name,email,password,role,status,department_id)
                        VALUES ('$name','$email','$password','$role','$status','$department_id')";

            } else {

                $sql = "INSERT INTO users (name,email,password,role,status)
                        VALUES ('$name','$email','$password','$role','$status')";

            }

            if ($conn->query($sql)) {
                header("Location: login.php");
                exit();
            } else {
                $error = "Something went wrong!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="assets/style.css">
</head>

<body class="auth-body">

<div class="auth-card">

<h2>Create Account</h2>

<?php if(isset($error)) { ?>
<p style="color:red;text-align:center;"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

<input type="text" name="name" placeholder="Enter Full Name" required>

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="password" placeholder="Enter Password" required>

<select name="role" id="role" required>
<option value="">Select Role</option>
<option value="student">Student</option>
<option value="instructor">Instructor</option>
</select>

<!-- Department Dropdown -->

<select name="department_id" id="department">
<option value="">Select Department</option>

<?php while($row=$departments->fetch_assoc()){ ?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['department_name']; ?>
</option>

<?php } ?>

</select>

<button type="submit" name="register">Register</button>

</form>

<p>Already have an account?
<a href="login.php">Login Here</a>
</p>

</div>

</body>
</html>