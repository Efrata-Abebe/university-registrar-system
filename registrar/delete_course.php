<?php
session_start();
require_once('../config/database.php');

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. First, delete all CLASSES that depend on this course
    $delete_classes = "DELETE FROM classes WHERE course_id = '$id'";
    mysqli_query($conn, $delete_classes);

    // 2. Now it is safe to delete the COURSE itself
    $delete_course = "DELETE FROM courses WHERE course_id = '$id'";

    if (mysqli_query($conn, $delete_course)) {
        header("Location: view_courses.php?msg=deleted");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    header("Location: view_courses.php");
    exit();
}
?>