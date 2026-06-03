<?php
session_start();
require_once('../config/database.php');

// 1. Security Check: Only Registrar
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'registrar') {
    header("Location: ../login.php");
    exit();
}

include('../include/header.php');
include('../include/navbar.php');

// Fetch some quick stats for the boxes
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'student'"))['count'];
$pending_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM registration_requests WHERE status = 'pending'"))['count'];
$total_courses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM courses"))['count'];
?>

<main class="content" style="padding: 20px; background-color: #f4f7f6; min-height: 100vh;">
    
    <div style="margin-bottom: 30px;">
        <h2 style="color: #2c3e50;">Registrar Command Center</h2>
        <p style="color: #7f8c8d;">System Overview and Administrative Tools</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
        
        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top: 5px solid #f39c12;">
            <h4 style="margin: 0; color: #7f8c8d; font-size: 0.9rem; text-transform: uppercase;">Pending Requests</h4>
            <h2 style="margin: 10px 0; color: #2c3e50; font-size: 2.5rem;"><?php echo $pending_requests; ?></h2>
            <a href="manage_request.php" style="color: #f39c12; text-decoration: none; font-weight: bold; font-size: 0.85rem;">Review Queue →</a>
        </div>

        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top: 5px solid #3498db;">
            <h4 style="margin: 0; color: #7f8c8d; font-size: 0.9rem; text-transform: uppercase;">Total Students</h4>
            <h2 style="margin: 10px 0; color: #2c3e50; font-size: 2.5rem;"><?php echo $total_students; ?></h2>
            <p style="margin: 0; font-size: 0.85rem; color: #95a5a6;">Active in System</p>
        </div>

        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top: 5px solid #27ae60; position: relative; transition: transform 0.2s;">
    <a href="view_courses.php" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1; text-decoration: none;"></a>
    
    <h4 style="margin: 0; color: #7f8c8d; font-size: 0.9rem; text-transform: uppercase;">Active Courses</h4>
    <h2 style="margin: 10px 0; color: #2c3e50; font-size: 2.5rem;"><?php echo $total_courses; ?></h2>
    <p style="margin: 0; font-size: 0.85rem; color: #95a5a6;">Across all departments</p>
    
    <div style="margin-top: 15px; font-size: 0.8rem; color: #27ae60; font-weight: bold;">
        View Catalog →
    </div>
</div>

    </div>
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">  
        <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
            <h4 style="margin-top: 0; color: #2c3e50; border-bottom: 1px solid #eee; padding-bottom: 10px;">Recently Approved Enrollments</h4>
            <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                <thead>
                    <tr style="text-align: left; color: #95a5a6; font-size: 0.85rem;">
                        <th style="padding: 10px 0;">STUDENT</th>
                        <th>COURSE</th>
                        <th>DATE</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $latest_sql = "SELECT u.full_name, co.course_title, e.enrollment_date 
                                   FROM enrollments e
                                   JOIN users u ON e.student_id = u.user_id
                                   JOIN classes cl ON e.class_id = cl.class_id
                                   JOIN courses co ON cl.course_id = co.course_id
                                   ORDER BY e.enrollment_date DESC LIMIT 5";
                    $latest_res = mysqli_query($conn, $latest_sql);
                    
                    while($row = mysqli_fetch_assoc($latest_res)): ?>
                        <tr style="border-bottom: 1px solid #f4f7f6;">
                            <td style="padding: 12px 0; font-size: 0.9rem;"><b><?php echo $row['full_name']; ?></b></td>
                            <td style="font-size: 0.9rem;"><?php echo $row['course_title']; ?></td>
                            <td style="font-size: 0.8rem; color: #95a5a6;"><?php echo date('M d, H:i', strtotime($row['enrollment_date'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div style="background: #2c3e50; color: white; padding: 20px; border-radius: 8px;">
            <h4 style="margin-top: 0; color: #ecf0f1;">Registrar Tools</h4>
            <ul style="list-style: none; padding: 0;">
                <li style="margin-bottom: 15px;">
                    <a href="manage_request.php" style="color: white; text-decoration: none; display: flex; align-items: center; gap: 10px;">
                        <span>📝</span> Review Pending Requests
                    </a>
                </li>
                <li style="margin-bottom: 15px;">
                    <a href="add_course.php" style="color: white; text-decoration: none; display: flex; align-items: center; gap: 10px;">
                        <span>📚</span> Add New Course
                    </a>
                </li>
                <li style="margin-bottom: 15px;">
                    <a href="../reports/enrollment_report.php" style="color: white; text-decoration: none; display: flex; align-items: center; gap: 10px;">
                        <span>📊</span> Generate Reports
                    </a>
                </li>
            </ul>
        </div>
    </div>
</main>
<?php include('../include/footer.php'); ?>