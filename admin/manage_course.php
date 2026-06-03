<?php
session_start();
require_once('../config/database.php');

// Security Check: Only Admin can define the curriculum
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

$success = "";
if (isset($_POST['add_course'])) {
    $code = mysqli_real_escape_string($conn, $_POST['course_code']);
    $title = mysqli_real_escape_string($conn, $_POST['course_title']);
    $credits = (int)$_POST['credit_hours'];

    $sql = "INSERT INTO courses (course_code, course_title, credit_hours) 
            VALUES ('$code', '$title', '$credits')";
    
    if (mysqli_query($conn, $sql)) {
        $success = "Course '$title' has been added to the system.";
    }
}
?>

<div style="padding: 20px; max-width: 600px;">
    <h3><i class="fa fa-book"></i> Add New Course (Curriculum)</h3>
    <?php if($success) echo "<p style='color:green;'>$success</p>"; ?>
    
    <form method="POST" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 10px;">
            <label>Course Code:</label><br>
            <input type="text" name="course_code" placeholder="e.g., CS-101" required style="width:100%;">
        </div>
        <div style="margin-bottom: 10px;">
            <label>Course Title:</label><br>
            <input type="text" name="course_title" placeholder="e.g., Introduction to Programming" required style="width:100%;">
        </div>
        <div style="margin-bottom: 10px;">
            <label>Credit Hours:</label><br>
            <input type="number" name="credit_hours" min="1" max="6" value="3" style="width:100%;">
        </div>
        <button type="submit" name="add_course" style="background:#2c3e50; color:white; border:none; padding:10px; cursor:pointer;">
            Save Course
        </button>
    </form>
</div>