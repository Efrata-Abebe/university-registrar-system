<?php 
session_start();
require_once('../config/database.php');

// Security check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

include('../include/header.php'); 
include('../include/navbar.php'); 

$student_id = $_SESSION['user_id'];
?>

<main class="content">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>My Official Class Schedule</h2>
        <button onclick="window.print()" style="background: #34495e; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer;">
            Print Schedule
        </button>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <table class="data-table" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #27ae60; color: white; text-align: left;">
                    <th style="padding: 12px;">Course Name</th>
                    <th>Department</th>
                    <th>Enrollment Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Join enrollments with courses to get the details
               $sql = "SELECT co.course_title, cl.section, cl.schedule_day, cl.schedule_time, e.enrollment_date 
        FROM enrollments e
        JOIN classes cl ON e.class_id = cl.class_id 
        JOIN courses co ON cl.course_id = co.course_id
        WHERE e.student_id = '$student_id'
        ORDER BY e.enrollment_date DESC";
                
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0):
                    while($row = mysqli_fetch_assoc($result)): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 12px; font-weight: bold;"><?php echo $row['course_title']; ?></td>
                        <td><?php echo $row['section']; ?></td>
                        <td><?php echo $row['schedule_day'] . " at " . date("g:i A", strtotime($row['schedule_time'])); ?></td>
                        <td><span style="color: #27ae60; font-weight: bold;">● Enrolled</span></td>
                    </tr>
                    <?php endwhile; 
                else: ?>
                    <tr>
                        <td colspan="4" style="padding: 30px; text-align: center; color: #7f8c8d;">
                            You are not currently enrolled in any classes. 
                            <br><a href="registration.php" style="color: #3498db;">Register for courses here</a>.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include('../include/footer.php'); ?>