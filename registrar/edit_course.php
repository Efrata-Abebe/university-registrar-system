<?php
session_start();
require_once('../config/database.php');

// 1. GET THE CURRENT DATA TO FILL THE FORM
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM courses WHERE course_id = '$id'");
    $course = mysqli_fetch_assoc($result);

    if (!$course) {
        die("Course not found.");
    }
}

// 2. PROCESS THE UPDATE WHEN FORM IS SUBMITTED
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = mysqli_real_escape_string($conn, $_POST['course_id']);
    $code = mysqli_real_escape_string($conn, $_POST['course_code']);
    $title = mysqli_real_escape_string($conn, $_POST['course_title']);
    $credits = mysqli_real_escape_string($conn, $_POST['credit_hours']);

    $update_query = "UPDATE courses SET 
                     course_code = '$code', 
                     course_title = '$title', 
                     credit_hours = '$credits' 
                     WHERE course_id = '$id'";

    if (mysqli_query($conn, $update_query)) {
        header("Location: view_courses.php?msg=success");
        exit();
    } else {
        $error = "Update failed: " . mysqli_error($conn);
    }
}

include('../include/header.php');
include('../include/navbar.php');
?>

<main class="content" style="padding: 20px;">
    <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 600px; margin: auto;">
        <h2>Edit Course</h2>
        <hr>

        <?php if(isset($error)): ?>
            <div style="color: red; margin-bottom: 15px;"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="edit_course.php" method="POST">
            <input type="hidden" name="course_id" value="<?php echo $course['course_id']; ?>">

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: bold;">Course Code:</label>
                <input type="text" name="course_code" value="<?php echo htmlspecialchars($course['course_code']); ?>" required style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: bold;">Course Title:</label>
                <input type="text" name="course_title" value="<?php echo htmlspecialchars($course['course_title']); ?>" required style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: bold;">Credit Hours:</label>
                <input type="number" name="credit_hours" value="<?php echo htmlspecialchars($course['credit_hours']); ?>" required style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" style="background: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">Update Course</button>
                <a href="view_courses.php" style="margin-left: 10px; text-decoration: none; color: #666;">Cancel</a>
            </div>
        </form>
    </div>
</main>

<?php include('../include/footer.php'); ?>