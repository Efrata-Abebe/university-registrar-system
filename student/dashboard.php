<?php
session_start();
require_once('../config/database.php');

// 1. Security Check: Ensure user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

include('../include/header.php');
include('../include/navbar.php');

$student_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];
?>
<main class="content" style="padding: 20px; background-color: #f4f7f6; min-height: 100vh;">
    
    <div style="margin-bottom: 30px;">
        <h2 style="color: #2c3e50; margin-bottom: 5px;">Welcome back, <?php echo htmlspecialchars($full_name); ?>!</h2>
        <p style="color: #7f8c8d;">Here is what's happening with your academic account today.</p>
    </div>

    <div style="display: flex; gap: 20px; margin-bottom: 30px;">
        <div style="flex: 1; background: #3498db; color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="margin: 0; font-size: 2rem;">
                <?php 
                $count_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM enrollments WHERE student_id = '$student_id'");
                $count = mysqli_fetch_assoc($count_q);
                echo $count['total']; 
                ?>
            </h3>
            <p style="margin: 5px 0 0; opacity: 0.9;">Official Enrollments</p>
        </div>

        <div style="flex: 1; background: #f39c12; color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="margin: 0; font-size: 2rem;">
                <?php 
                $pending_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM registration_requests WHERE student_id = '$student_id' AND status = 'pending'");
                $pending = mysqli_fetch_assoc($pending_q);
                echo $pending['total']; 
                ?>
            </h3>
            <p style="margin: 5px 0 0; opacity: 0.9;">Pending Requests</p>
        </div>

        <div style="flex: 1; background: #27ae60; color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="margin: 0; font-size: 1.5rem;">OPEN</h3>
            <p style="margin: 5px 0 0; opacity: 0.9;">Registration Period</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
        
        <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h4 style="margin: 0; color: #2c3e50;">Recent Activity</h4>
                <a href="request_status.php" style="font-size: 0.9rem; color: #3498db; text-decoration: none;">View All History →</a>
            </div>
            
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 2px solid #f4f7f6; color: #95a5a6; font-size: 0.85rem;">
                        <th style="padding: 10px 0;">COURSE</th>
                        <th>STATUS</th>
                        <th>DATE</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch only the 3 most recent requests
                    $recent_sql = "SELECT co.course_title, r.status, r.created_at 
                                   FROM registration_requests r
                                   JOIN classes cl ON r.class_id = cl.class_id
                                   JOIN courses co ON cl.course_id = co.course_id
                                   WHERE r.student_id = '$student_id'
                                   ORDER BY r.created_at DESC 
                                   LIMIT 3";
                    $recent_result = mysqli_query($conn, $recent_sql);

                    if(mysqli_num_rows($recent_result) > 0):
                        while($row = mysqli_fetch_assoc($recent_result)): 
                            $status_color = ($row['status'] == 'approved') ? '#27ae60' : (($row['status'] == 'rejected') ? '#e74c3c' : '#f39c12');
                    ?>
                        <tr style="border-bottom: 1px solid #f4f7f6;">
                            <td style="padding: 15px 0; font-weight: 500;"><?php echo $row['course_title']; ?></td>
                            <td>
                                <span style="color: <?php echo $status_color; ?>; font-size: 0.85rem; font-weight: bold;">
                                    ● <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td style="color: #7f8c8d; font-size: 0.85rem;"><?php echo date('M d', strtotime($row['created_at'])); ?></td>
                        </tr>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                        <tr><td colspan="3" style="padding: 20px; text-align: center; color: #bdc3c7;">No recent activity found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <h4 style="margin-top: 0; color: #2c3e50;">Quick Actions</h4>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 10px;"><a href="registration.php" style="color: #3498db; text-decoration: none;">+ Register for New Class</a></li>
                    <li style="margin-bottom: 10px;"><a href="schedule.php" style="color: #3498db; text-decoration: none;">📅 View Weekly Schedule</a></li>
                    <li><a href="<?php echo BASE_URL; ?>profile.php" style="color: #3498db; text-decoration: none;">👤 Update Profile Info</a></li>
                </ul>
            </div>

            <div style="background: #ebf5fb; padding: 15px; border-radius: 8px; border-left: 4px solid #3498db;">
                <p style="margin: 0; font-size: 0.85rem; color: #2980b9;">
                    <strong>Tip:</strong> Always check your schedule page after a request is approved to see your assigned room and time.
                </p>
            </div>
        </div>

    </div>
</main>
                    
<?php include('../include/footer.php'); ?>