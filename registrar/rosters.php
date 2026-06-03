<?php
session_start();
require_once('../config/database.php');

// 1. Security Check: Registrar only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'registrar') {
    header("Location: ../login.php");
    exit();
}

include('../include/header.php'); 
include('../include/navbar.php'); 

// 2. Query to get all enrolled students grouped by Class
$sql = "SELECT 
            co.course_title, 
            co.course_code, 
            cl.section, 
            cl.schedule_day, 
            cl.schedule_time,
            u.full_name, 
            u.university_id,
            u.email
        FROM enrollments e
        JOIN classes cl ON e.class_id = cl.class_id
        JOIN courses co ON cl.course_id = co.course_id
        JOIN users u ON e.student_id = u.user_id
        ORDER BY co.course_code ASC, cl.section ASC, u.full_name ASC";

$result = mysqli_query($conn, $sql);

// We'll use this variable to track when to print a new Class Header
$current_class = ""; 
?>

<main class="content" style="padding: 20px; background-color: #f4f7f6; min-height: 100vh;">
    <div style="max-width: 1000px; margin: 0 auto;">
        
        <div style="margin-bottom: 30px;">
            <h2 style="color: #2c3e50; margin: 0;">Class Rosters</h2>
            <p style="color: #7f8c8d;">View official student lists for every active section.</p>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): 
                // Create a unique string for the current class section
                $class_identifier = $row['course_code'] . " - " . $row['section'];
                
                // If this is a new class, close the previous table and start a new one
                if ($current_class !== $class_identifier): 
                    if ($current_class !== "") echo "</tbody></table></div><br>";
                    $current_class = $class_identifier;
            ?>
                <div style="background: white; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 20px;">
                    <div style="background: #34495e; color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="font-size: 1.1rem; font-weight: bold;"><?php echo htmlspecialchars($row['course_title']); ?></span>
                            <span style="margin-left: 10px; opacity: 0.8;">(<?php echo htmlspecialchars($row['course_code']); ?>)</span>
                        </div>
                        <div style="background: #3498db; padding: 4px 12px; border-radius: 4px; font-size: 0.85rem; font-weight: bold;">
                            SECTION: <?php echo htmlspecialchars($row['section']); ?>
                        </div>
                    </div>
                    
                    <div style="padding: 10px 15px; background: #ecf0f1; border-bottom: 1px solid #ddd; font-size: 0.85rem; color: #7f8c8d;">
                        📅 <?php echo $row['schedule_day']; ?>s at <?php echo date("g:i A", strtotime($row['schedule_time'])); ?>
                    </div>

                    <table style="width: 100%; border-collapse: collapse; text-align: left;">
                        <thead>
                            <tr style="border-bottom: 2px solid #eee; background: #fdfdfd;">
                                <th style="padding: 12px 15px; color: #7f8c8d; font-size: 0.8rem; text-transform: uppercase;">Student ID</th>
                                <th style="padding: 12px 15px; color: #7f8c8d; font-size: 0.8rem; text-transform: uppercase;">Full Name</th>
                                <th style="padding: 12px 15px; color: #7f8c8d; font-size: 0.8rem; text-transform: uppercase;">Email Contact</th>
                            </tr>
                        </thead>
                        <tbody>
                <?php endif; ?>

                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 12px 15px; font-family: monospace; color: #2980b9; font-weight: bold;">
                        <?php echo htmlspecialchars($row['university_id']); ?>
                    </td>
                    <td style="padding: 12px 15px; color: #2c3e50; font-weight: 500;">
                        <?php echo htmlspecialchars($row['full_name']); ?>
                    </td>
                    <td style="padding: 12px 15px; color: #7f8c8d; font-size: 0.9rem;">
                        <?php echo htmlspecialchars($row['email']); ?>
                    </td>
                </tr>

            <?php endwhile; ?>
            </tbody></table></div>
            
        <?php else: ?>
            <div style="text-align: center; padding: 50px; background: white; border-radius: 8px; color: #bdc3c7;">
                <p style="font-size: 1.2rem;">No students are currently enrolled in any classes.</p>
            </div>
        <?php endif; ?>

    </div>
</main>

<?php include('../include/footer.php'); ?>
