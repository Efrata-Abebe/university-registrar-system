<?php
session_start();

// 1. Path Setup: Now only one level up to reach the root
require_once('../config/database.php');

// 2. Security Check: Ensure only the registrar can see this, even if it's in a root folder
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'registrar') {
    header("Location: ../login.php");
    exit();
}

include('../include/header.php'); 
include('../include/navbar.php'); 

// 3. Data Query
$sql = "SELECT 
            co.course_code, 
            co.course_title, 
            co.department,
            cl.section, 
            cl.room_number,
            COUNT(e.enrollment_id) AS total_students
        FROM courses co
        JOIN classes cl ON co.course_id = cl.course_id
        LEFT JOIN enrollments e ON cl.class_id = e.class_id
        GROUP BY cl.class_id
        ORDER BY co.department ASC, co.course_code ASC";

$result = mysqli_query($conn, $sql);

$total_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM enrollments");
$overall_total = mysqli_fetch_assoc($total_q)['total'];
?>

<main class="content" style="padding: 20px; background-color: #f8f9fa; min-height: 100vh;">
    <div style="max-width: 1100px; margin: 0 auto;">
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h2 style="color: #2c3e50;">Enrollment Summary</h2>
            <div style="background: white; padding: 10px 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center;">
                <div style="font-size: 0.7rem; color: #7f8c8d; text-transform: uppercase;">Total Students</div>
                <div style="font-size: 1.8rem; color: #3498db; font-weight: bold;"><?php echo $overall_total; ?></div>
            </div>
        </div>

        <div style="background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #2c3e50; color: white;">
                        <th style="padding: 15px;">Course Info</th>
                        <th style="padding: 15px;">Dept.</th>
                        <th style="padding: 15px;">Section</th>
                        <th style="padding: 15px; text-align: center;">Enrollment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px;">
                            <div style="font-weight: bold;"><?php echo htmlspecialchars($row['course_code']); ?></div>
                            <div style="font-size: 0.85rem; color: #7f8c8d;"><?php echo htmlspecialchars($row['course_title']); ?></div>
                        </td>
                        <td style="padding: 15px; color: #34495e;"><?php echo $row['department'] ?: 'N/A'; ?></td>
                        <td style="padding: 15px;">
                            <span style="background: #e1f5fe; color: #039be5; padding: 3px 8px; border-radius: 4px; font-weight: bold; font-size: 0.85rem;">
                                <?php echo htmlspecialchars($row['section']); ?>
                            </span>
                        </td>
                        <td style="padding: 15px; text-align: center; font-weight: 800; color: #27ae60; font-size: 1.1rem;">
                            <?php echo $row['total_students']; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include('../include/footer.php'); ?>