<?php

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'blogweb';

$conn = mysqli_connect("$host", "$username", "$password", "$database") or die("Database Connection Error");
$hostname = "http://localhost/blogweb";

// if (isset($_GET['logout'])) {
//     session_destroy();
//     header("Location: login.php");
//     exit();
// }
