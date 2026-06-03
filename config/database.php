<?php
// 1. Define the Global URL for your project
// If your folder name is different, change 'university_registrar_system' to match it
define('BASE_URL', 'http://localhost/University_registrar_system/');

// 2. Database Connection Settings
$host = "localhost";
$user = "root";
$pass = ""; 
$dbname = "university_registrar"; 

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>