<?php
$conn = new mysqli("localhost", "root", "", "slgti_lms");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>