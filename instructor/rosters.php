<?php
session_start();
require_once('../config/database.php');

// Security check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header("Location: ../login.php");
    exit();
}

$instructor_id = $_SESSION['user_id'];
// Capture class_id from the URL
$class_id = isset($_GET['class_id']) ? mysqli_real_escape_string($conn, $_GET['class_id']) : 0;
$search_query = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// 1. Verify this class exists and belongs to this instructor
$class_check = mysqli_query($conn, "SELECT c.*, crs.course_title, crs.course_code 
                                    FROM classes c 
                                    JOIN courses crs ON c.course_id = crs.course_id 
                                    WHERE c.class_id = '$class_id' AND c.instructor_id = '$instructor_id'");
$class_data = mysqli_fetch_assoc($class_check);

if (!$class_data) {
    die("<div style='padding:50px; text-align:center;'><h3>Error: Access Denied</h3><p>Class not found or you are not the assigned instructor.</p><a href='myclass.php'>Back to My Classes</a></div>");
}

include('../include/header.php');
include('../include/navbar.php');
?>

<div style="padding: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 25px;">
        <div>
            <h2 style="margin: 0;"><?php echo $class_data['course_title']; ?> Roster</h2>
            <p style="color: #666;"><?php echo $class_data['course_code']; ?> | Section <?php echo $class_data['section']; ?></p>
        </div>
        <button onclick="window.print()" style="background: #2c3e50; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
            <i class="fa fa-print"></i> Print Roster
        </button>
    </div>

    <div style="margin-bottom: 20px; background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        <form method="GET" style="display: flex; gap: 10px;">
            <input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
            <input type="text" name="search" placeholder="Search student name..." value="<?php echo htmlspecialchars($search_query); ?>" 
                   style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            <button type="submit" style="background: #3498db; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;">Search</button>
            <?php if($search_query): ?>
                <a href="rosters.php?class_id=<?php echo $class_id; ?>" style="padding: 10px; color: red; text-decoration: none;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <div style="background: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 15px;">Full Name</th>
                    <th style="padding: 15px;">Email</th>
                    <th style="padding: 15px;">Registration Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch approved students (FR-I-02)
                $roster_sql = "SELECT u.full_name, u.email, rr.status 
                               FROM registration_requests rr
                               JOIN users u ON rr.student_id = u.user_id
                               WHERE rr.class_id = '$class_id' AND rr.status = 'Approved'";
                
                if ($search_query) {
                    $roster_sql .= " AND u.full_name LIKE '%$search_query%'";
                }

                $roster_res = mysqli_query($conn, $roster_sql);

                if(mysqli_num_rows($roster_res) > 0):
                    while($student = mysqli_fetch_assoc($roster_res)):
                ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 15px;"><?php echo $student['full_name']; ?></td>
                    <td style="padding: 15px;"><?php echo $student['email']; ?></td>
                    <td style="padding: 15px;"><span style="color: green; font-weight: bold;">Enrolled</span></td>
                </tr>
                <?php 
                    endwhile; 
                else:
                ?>
                    <tr><td colspan="3" style="padding: 30px; text-align: center; color: #999;">No students found for this class.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <p style="margin-top: 20px;"><a href="my_classes.php" style="color: #3498db; text-decoration: none;">&larr; Back to My Classes</a></p>
</div>

<style>
@media print {
    .navbar, button, form, a { display: none !important; }
    body { background: white; }
    div { box-shadow: none !important; padding: 0 !important; }
}
</style>

<?php include('../include/footer.php'); ?>