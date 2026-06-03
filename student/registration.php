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

// 2. The Optimized Query
// This pulls Course Info + Class Schedule + User's Request Status
$sql = "SELECT 
            c.course_title, 
            c.course_code, 
            c.department, 
            c.credit_hours,
            cl.class_id, 
            cl.section, 
            cl.schedule_day, 
            cl.schedule_time, 
            cl.room_number,
            r.status AS request_status
        FROM courses c
        JOIN classes cl ON c.course_id = cl.course_id
        LEFT JOIN registration_requests r ON cl.class_id = r.class_id 
             AND r.student_id = '$student_id'
        ORDER BY c.department ASC, c.course_code ASC";

$result = mysqli_query($conn, $sql);
?>

<main class="content" style="padding: 20px; background: #f4f7f6; min-height: 100vh;">
    <div style="max-width: 1200px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        
        <div style="border-bottom: 3px solid #3498db; margin-bottom: 25px; padding-bottom: 10px;">
            <h2 style="color: #2c3e50; margin: 0;">Available Course Sections</h2>
            <p style="color: #7f8c8d; margin: 5px 0 0 0;">Select a specific section to request registration.</p>
        </div>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border-left: 5px solid #28a745;">
                <strong>Success!</strong> Your registration request has been submitted to the registrar.
            </div>
        <?php endif; ?>

        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #2c3e50; color: white; text-align: left;">
                    <th style="padding: 15px;">Course & Dept</th>
                    <th style="padding: 15px;">Section</th>
                    <th style="padding: 15px;">Schedule</th>
                    <th style="padding: 15px;">Room</th>
                    <th style="padding: 15px; text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr style="border-bottom: 1px solid #eee; transition: 0.3s;" onmouseover="this.style.background='#f9f9f9'" onmouseout="this.style.background='white'">
                        
                        <td style="padding: 15px;">
                            <strong style="color: #2980b9;"><?php echo htmlspecialchars($row['course_code']); ?></strong><br>
                            <span style="font-weight: 600;"><?php echo htmlspecialchars($row['course_title']); ?></span><br>
                            <small style="color: #7f8c8d;"><?php echo htmlspecialchars($row['department']); ?> (<?php echo $row['credit_hours']; ?> Cr.)</small>
                        </td>

                        <td style="padding: 15px; font-weight: bold; color: #34495e;">
                            <?php echo htmlspecialchars($row['section']); ?>
                        </td>

                        <td style="padding: 15px;">
                            <div style="color: #2c3e50; font-size: 0.9rem;">
                                📅 <?php echo htmlspecialchars($row['schedule_day']); ?>
                            </div>
                            <div style="color: #7f8c8d; font-size: 0.85rem;">
                                🕒 <?php echo date("g:i A", strtotime($row['schedule_time'])); ?>
                            </div>
                        </td>

                        <td style="padding: 15px; color: #e67e22; font-weight: 500;">
                            📍 <?php echo htmlspecialchars($row['room_number']); ?>
                        </td>

                        <td style="padding: 15px; text-align: center;">
                            <?php if ($row['request_status']): ?>
                                <?php 
                                    $status = $row['request_status'];
                                    $color = ($status == 'Approved') ? '#27ae60' : (($status == 'Rejected') ? '#e74c3c' : '#f39c12');
                                ?>
                                <span style="color: <?php echo $color; ?>; font-weight: bold; text-transform: uppercase; font-size: 0.85rem;">
                                    ● <?php echo $status; ?>
                                </span>
                            <?php else: ?>
                                <a href="process_registration.php?class_id=<?php echo $row['class_id']; ?>" 
                                   style="background: #3498db; color: white; padding: 8px 16px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 0.85rem; display: inline-block; transition: 0.2s;"
                                   onmouseover="this.style.background='#2980b9'"
                                   onmouseout="this.style.background='#3498db'">
                                   Request Add
                                </a>
                            <?php endif; ?>
                        </td>

                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="padding: 40px; text-align: center; color: #95a5a6;">
                            No course sections are currently available for registration.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include('../include/footer.php'); ?>