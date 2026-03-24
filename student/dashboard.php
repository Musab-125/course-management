<?php
session_start();
include("config.php"); // ✅ correct (login.php is in root)

if(isset($_POST['login'])){

$email = trim($_POST['email']);
$password = $_POST['password'];

/* Check empty */
if(empty($email) || empty($password)){
    $error = "Please fill all fields!";
} else {

    /* Prepared statement (SECURE) */
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        /* Check blocked user */
        if($user['status'] == 'blocked'){
            $error = "Your account is blocked!";
        }

        elseif(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            /* Redirect by role */
            if($user['role'] == 'admin'){
                header("Location: admin/dashboard.php");
                exit();
            }
            elseif($user['role'] == 'instructor'){
                header("Location: instructor/dashboard.php");
                exit();
            }
            else{
                header("Location: student/dashboard.php");
                exit();
            }

        } else {
            $error = "Wrong password!";
        }

    } else {
        $error = "User not found!";
    }
}
}
?>