<?php
session_start();
require_once('../config/database.php');

// Security Check: Only allow Instructor
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

include('../include/header.php'); 
include('../include/navbar.php'); 

// Fetch basic stats for this specific instructor
$inst_id = $_SESSION['user_id'];

// Count classes assigned to this instructor
$class_count_query = "SELECT COUNT(*) as total FROM classes WHERE instructor_id = '$inst_id'";
$class_result = mysqli_query($conn, $class_count_query);
$class_data = mysqli_fetch_assoc($class_result);

// Count total students across all their classes
$student_count_query = "SELECT COUNT(DISTINCT student_id) as total FROM enrollments 
                        JOIN classes ON enrollments.class_id = classes.class_id 
                        WHERE classes.instructor_id = '$inst_id'";
$student_result = mysqli_query($conn, $student_count_query);
$student_data = mysqli_fetch_assoc($student_result);
?>

<div style="display: flex; min-height: 100vh; width: 100%;">
    <main class="content" style="flex: 1; padding: 30px; background-color: #f4f7f6;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <h2 style="color: #2c3e50; margin-bottom: 20px;">Instructor Dashboard</h2>
            <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong>!</p>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px;">
                <!-- Classes Card -->
                <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 5px solid #3498db;">
                    <h3 style="margin: 0; color: #7f8c8d; font-size: 0.9rem; text-transform: uppercase;">My Active Classes</h3>
                    <p style="font-size: 2rem; font-weight: bold; margin: 10px 0; color: #2c3e50;"><?php echo $class_data['total']; ?></p>
                    <a href="my_classes.php" style="color: #3498db; text-decoration: none; font-size: 0.85rem;">View Details →</a>
                </div>

                <!-- Students Card -->
                <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 5px solid #2ecc71;">
                    <h3 style="margin: 0; color: #7f8c8d; font-size: 0.9rem; text-transform: uppercase;">Total Students</h3>
                    <p style="font-size: 2rem; font-weight: bold; margin: 10px 0; color: #2c3e50;"><?php echo $student_data['total']; ?></p>
                    <a href="rosters.php" style="color: #2ecc71; text-decoration: none; font-size: 0.85rem;">View Rosters →</a>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include('../include/footer.php'); ?>