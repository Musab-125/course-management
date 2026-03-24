<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Online Course Management System</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            margin:0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            color:white;
            overflow-x:hidden;
        }

        /* ================= NAVBAR ================= */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            z-index: 1000;
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 25px;
        }

        .nav-links a {
            text-decoration: none;
            color: white;
            font-size: 14px;
            position: relative;
            transition: 0.3s;
        }

        /* Underline hover animation */
        .nav-links a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 0%;
            height: 2px;
            background: #1cc88a;
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-btn {
            background: #1cc88a;
            padding: 6px 12px;
            border-radius: 6px;
            transition: 0.3s;
        }

        .nav-btn:hover {
            background: #17a673;
        }

        /* ================= HERO ================= */
        .hero {
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            text-align:center;
            padding:20px;
            padding-top:100px;
        }

        .hero-box {
            background:rgba(0,0,0,0.4);
            padding:40px;
            border-radius:15px;
            width:100%;
            max-width:600px;
            animation: fadeIn 1s ease-in-out;
        }

        h1 {
            font-size:32px;
            margin-bottom:10px;
            animation: slideDown 1s ease;
        }

        p {
            font-size:16px;
            margin-bottom:30px;
            opacity:0.9;
        }

        .btn {
            display:inline-block;
            padding:10px 20px;
            border:none;
            border-radius:6px;
            text-decoration:none;
            font-size:14px;
            margin:5px;
            cursor:pointer;
            transition: 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-3px);
        }

        .btn-primary { background:#007bff; color:white; }
        .btn-success { background:#28a745; color:white; }
        .btn-danger  { background:#dc3545; color:white; }
        .btn-light   { background:white; color:#333; }

        /* ================= ANIMATIONS ================= */
        @keyframes fadeIn {
            from { opacity:0; transform: scale(0.9); }
            to { opacity:1; transform: scale(1); }
        }

        @keyframes slideDown {
            from { opacity:0; transform: translateY(-20px); }
            to { opacity:1; transform: translateY(0); }
        }

    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">SLGTI</div>

    <div class="nav-links">
        <a href="index.php">Home</a>

        <?php if(isset($_SESSION['role'])) { ?>

            <a href="<?php 
                if($_SESSION['role'] == 'admin') {
                    echo 'admin/dashboard.php';
                } elseif($_SESSION['role'] == 'instructor') {
                    echo 'instructor/dashboard.php';
                } else {
                    echo 'student/dashboard.php';
                }
            ?>">
                Dashboard
            </a>

            <a href="logout.php" class="nav-btn">Logout</a>

        <?php } else { ?>

            <a href="login.php">Login</a>
            <a href="register.php" class="nav-btn">Register</a>

        <?php } ?>
    </div>
</nav>

<!-- HERO -->
<div class="hero">
    <div class="hero-box">

        <h1>Online Course Management System</h1>
        <p>Learn. Teach. Grow. A Modern Learning Management Platform.</p>

        <?php if(isset($_SESSION['role'])) { ?>

            <a href="<?php 
                if($_SESSION['role'] == 'admin') {
                    echo 'admin/dashboard.php';
                } elseif($_SESSION['role'] == 'instructor') {
                    echo 'instructor/dashboard.php';
                } else {
                    echo 'student/dashboard.php';
                }
            ?>" class="btn btn-primary">
                Go to Dashboard
            </a>

            <a href="logout.php" class="btn btn-danger">
                Logout
            </a>

        <?php } else { ?>

            <a href="login.php" class="btn btn-light">
                Login
            </a>

            <a href="register.php" class="btn btn-success">
                Register
            </a>

        <?php } ?>

    </div>
</div>

</body>
</html>