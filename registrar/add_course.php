<?php
session_start();
require_once('../config/database.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'registrar') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Course Data
    $course_code = mysqli_real_escape_string($conn, $_POST['course_code']);
    $course_title = mysqli_real_escape_string($conn, $_POST['course_title']);
    $dept = mysqli_real_escape_string($conn, $_POST['department']);
    $credits = mysqli_real_escape_string($conn, $_POST['credit_hours']);
    
    // Class/Section Data
    $section = mysqli_real_escape_string($conn, $_POST['section_name']);
    $day = mysqli_real_escape_string($conn, $_POST['schedule_day']);
    $time = mysqli_real_escape_string($conn, $_POST['schedule_time']);
    $room = mysqli_real_escape_string($conn, $_POST['room_number']);

    mysqli_begin_transaction($conn);

    try {
        // 1. Insert into courses
        $sql1 = "INSERT INTO courses (course_code, course_title, department, credit_hours) 
                 VALUES ('$course_code', '$course_title', '$dept', '$credits')";
        mysqli_query($conn, $sql1);
        $new_id = mysqli_insert_id($conn);

        // 2. Insert into classes (with full schedule)
        $sql2 = "INSERT INTO classes (course_id, section, schedule_day, schedule_time, room_number) 
                 VALUES ('$new_id', '$section', '$day', '$time', '$room')";
        mysqli_query($conn, $sql2);

        mysqli_commit($conn);
        $msg = "success";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        die("Error: " . $e->getMessage());
    }
}

include('../include/header.php');
include('../include/navbar.php');
?>

<main class="content" style="padding: 20px; background: #f8f9fa;">
    <div style="max-width: 800px; margin: auto; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
        <h2 style="color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 25px;">Add Course & Schedule Section</h2>

        <form action="" method="POST">
            <h4 style="color: #3498db; margin-bottom: 15px;">Part 1: Course Information</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label>Course Code</label>
                    <input type="text" name="course_code" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
                </div>
                <div>
                    <label>Department</label>
                    <input type="text" name="department" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
                </div>
                <div style="grid-column: span 2;">
                    <label>Course Title</label>
                    <input type="text" name="course_title" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
                </div>
                <div>
                    <label>Credit Hours</label>
                    <input type="number" name="credit_hours" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
                </div>
            </div>

            <h4 style="color: #3498db; margin-top: 30px; margin-bottom: 15px;">Part 2: Class Scheduling</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; background: #fcfcfc; padding: 20px; border: 1px dashed #3498db; border-radius: 8px;">
                <div>
                    <label>Section Name</label>
                    <input type="text" name="section_name" placeholder="e.g. Section A" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
                </div>
                <div>
                    <label>Room Number</label>
                    <input type="text" name="room_number" placeholder="e.g. Lab 302" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
                </div>
                <div>
                    <label>Schedule Day</label>
                    <select name="schedule_day" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
                        <option value="Monday">Monday</option>
                        <option value="Tuesday">Tuesday</option>
                        <option value="Wednesday">Wednesday</option>
                        <option value="Thursday">Thursday</option>
                        <option value="Friday">Friday</option>
                    </select>
                </div>
                <div>
                    <label>Schedule Time</label>
                    <input type="time" name="schedule_time" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
                </div>
            </div>

            <button type="submit" style="margin-top: 30px; background:#2ecc71; color:white; border:none; padding:15px; border-radius:8px; cursor:pointer; width:100%; font-weight:bold; font-size: 1.1rem;">
                Finalize Course & Schedule
            </button>
        </form>
    </div>
</main>

<?php include('../include/footer.php'); ?>