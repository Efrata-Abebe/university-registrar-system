<?php
session_start();
require_once('../config/database.php');

// 1. Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

include('../include/header.php');
include('../include/navbar.php');

$student_id = $_SESSION['user_id'];

// 2. Optimized Query: Pulling data through the Class-Course bridge
$sql = "SELECT 
            r.status, 
            r.request_type, 
            r.registrar_comment, 
            r.created_at,
            co.course_title, 
            co.course_code,
            cl.section
        FROM registration_requests r
        JOIN classes cl ON r.class_id = cl.class_id
        JOIN courses co ON cl.course_id = co.course_id
        WHERE r.student_id = '$student_id'
        ORDER BY r.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<main class="content" style="padding: 20px; background: #f4f7f6; min-height: 100vh;">
    <div style="max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
        
        <h2 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-bottom: 20px;">My Request Status</h2>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #34495e; color: white;">
                        <th style="padding: 15px;">Course Details</th>
                        <th style="padding: 15px;">Type</th>
                        <th style="padding: 15px;">Status</th>
                        <th style="padding: 15px;">Registrar Comment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): 
                            // Determine status color logic
                            $status = strtolower($row['status']);
                            $badge_color = '#f39c12'; // Default Pending (Orange)
                            if ($status == 'approved') $badge_color = '#27ae60'; // Green
                            if ($status == 'rejected') $badge_color = '#e74c3c'; // Red
                        ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 15px;">
                                <div style="font-weight: bold; color: #2c3e50;">
                                    <?php echo htmlspecialchars($row['course_title']); ?>
                                </div>
                                <div style="font-size: 0.85rem; color: #7f8c8d;">
                                    <?php echo htmlspecialchars($row['course_code']); ?> — 
                                    <span style="color: #3498db; font-weight: 600;">
                                        Section <?php echo htmlspecialchars($row['section']); ?>
                                    </span>
                                </div>
                                <div style="font-size: 0.75rem; color: #bdc3c7; margin-top: 4px;">
                                    Requested: <?php echo date("M d, Y", strtotime($row['created_at'])); ?>
                                </div>
                            </td>

                            <td style="padding: 15px; text-transform: uppercase; font-size: 0.8rem; font-weight: bold; color: #7f8c8d;">
                                <?php echo htmlspecialchars($row['request_type']); ?>
                            </td>

                            <td style="padding: 15px;">
                                <span style="background: <?php echo $badge_color; ?>; color: white; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; text-transform: capitalize;">
                                    <?php echo htmlspecialchars($row['status']); ?>
                                </span>
                            </td>

                            <td style="padding: 15px; font-style: italic; color: #555; font-size: 0.9rem;">
                                <?php 
                                    if (!empty($row['registrar_comment'])) {
                                        echo htmlspecialchars($row['registrar_comment']);
                                    } else {
                                        echo '<span style="color: #bdc3c7;">No notes yet</span>';
                                    }
                                ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="padding: 40px; text-align: center; color: #95a5a6;">
                                <div style="font-size: 2rem; margin-bottom: 10px;">📋</div>
                                <p>You haven't made any registration requests yet.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include('../include/footer.php'); ?>