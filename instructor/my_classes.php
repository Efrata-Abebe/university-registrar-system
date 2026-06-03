<?php
session_start();
require_once('../config/database.php');

// Security: Requirement FR-I-01
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header("Location: ../login.php");
    exit();
}

include('../include/header.php');
include('../include/navbar.php');

$instructor_id = $_SESSION['user_id'];
?>

<div style="padding: 30px;">
    <h2 style="color: #2c3e50;"><i class="fa fa-chalkboard-teacher"></i> My Teaching Schedule</h2>
    
    <div style="background: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #34495e; color: white; text-align: left;">
                    <th style="padding: 15px;">Course Code</th>
                    <th style="padding: 15px;">Course Title</th>
                    <th style="padding: 15px;">Section</th>
                    <th style="padding: 15px;">Schedule</th>
                    <th style="padding: 15px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch classes assigned to this specific instructor
                $query = "SELECT c.*, crs.course_title, crs.course_code 
                          FROM classes c
                          JOIN courses crs ON c.course_id = crs.course_id
                          WHERE c.instructor_id = '$instructor_id'";
                $result = mysqli_query($conn, $query);

                if(mysqli_num_rows($result) > 0):
                    while($row = mysqli_fetch_assoc($result)):
                ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 15px;"><strong><?php echo $row['course_code']; ?></strong></td>
                    <td style="padding: 15px;"><?php echo $row['course_title']; ?></td>
                    <td style="padding: 15px;"><?php echo $row['section']; ?></td>
                    <td style="padding: 15px;"><?php echo $row['days'] . " | " . $row['time']; ?></td>
                    <td style="padding: 15px;">
                        <a href="rosters.php?class_id=<?php echo $row['class_id']; ?>" 
                           style="background: #3498db; color: white; padding: 8px 12px; text-decoration: none; border-radius: 5px; font-size: 14px;">
                           <i class="fa fa-users"></i> View Roster
                        </a>
                    </td>
                </tr>
                <?php 
                    endwhile; 
                else:
                ?>
                    <tr><td colspan="5" style="padding: 20px; text-align: center;">No classes assigned to you yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../include/footer.php'); ?>