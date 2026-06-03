<?php
session_start();
require_once('../config/database.php');

// 1. Security Check: Prevent non-students or logged-out users from submitting
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    die("Unauthorized access.");
}

// 2. Main Logic: Look for class_id (not course_id)
if (isset($_GET['class_id'])) {
    $class_id = mysqli_real_escape_string($conn, $_GET['class_id']);
    $student_id = $_SESSION['user_id'];
    
    // 3. Insert the class_id into the requests table
    $sql = "INSERT INTO registration_requests (student_id, class_id, request_type, status, created_at) 
            VALUES ('$student_id', '$class_id', 'add', 'pending', NOW())";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: registration.php?msg=success");
        exit();
    } else {
        // This helps you debug if the database column names are slightly different
        die("Database Error: " . mysqli_error($conn));
    }
} else {
    // If someone tries to access this page directly without a class selected
    header("Location: registration.php");
    exit();
}
?>