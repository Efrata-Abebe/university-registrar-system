<?php
session_start();
require_once('../config/database.php');

// 1. Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'registrar') {
    header("Location: ../login.php");
    exit();
}

include('../include/header.php'); 
include('../include/navbar.php'); 
?>

<main class="content" style="padding: 20px; background-color: #f4f7f6; min-height: 100vh;">
    <div style="max-width: 1100px; margin: 0 auto;">
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div>
                <h2 style="color: #2c3e50; margin: 0;">Student Registration Queue</h2>
                <p style="color: #7f8c8d; margin-top: 5px;">Reviewing requests by specific class sections.</p>
            </div>
            <span style="background: #34495e; color: white; padding: 8px 15px; border-radius: 20px; font-size: 0.85rem;">
                Status: <b>Pending Only</b>
            </span>
        </div>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border-left: 5px solid #28a745;">
                <strong>Success!</strong> Decision and feedback have been sent to the student.
            </div>
        <?php endif; ?>

        <div style="background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #2c3e50; color: white;">
                        <th style="padding: 15px;">Student</th>
                        <th style="padding: 15px;">Requested Class Details</th>
                        <th style="padding: 15px;">Schedule & Room</th>
                        <th style="padding: 15px; text-align: center;">Decision & Feedback</th>
                    </tr>
                </thead>
                <tbody>
                    <?php                   
                    // Optimized Query: Joining 4 tables to get the full picture
                    $sql = "SELECT 
                                r.request_id, 
                                u.full_name, 
                                u.university_id, 
                                co.course_title, 
                                co.course_code,
                                cl.section, 
                                cl.schedule_day, 
                                cl.schedule_time, 
                                cl.room_number,
                                r.request_type 
                            FROM registration_requests r
                            JOIN users u ON r.student_id = u.user_id
                            JOIN classes cl ON r.class_id = cl.class_id
                            JOIN courses co ON cl.course_id = co.course_id
                            WHERE r.status = 'Pending'
                            ORDER BY r.created_at ASC";

                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0):
                        while($row = mysqli_fetch_assoc($result)): 
                    ?>
                    <tr style="border-bottom: 1px solid #eee; transition: background 0.2s;" onmouseover="this.style.background='#fcfcfc'" onmouseout="this.style.background='white'">
                        
                        <td style="padding: 15px;">
                            <div style="font-weight: bold; color: #2c3e50;"><?php echo htmlspecialchars($row['full_name']); ?></div>
                            <div style="font-size: 0.8rem; color: #95a5a6;">ID: <?php echo htmlspecialchars($row['university_id']); ?></div>
                        </td>

                        <td style="padding: 15px;">
                            <div style="font-weight: 600; color: #2980b9;"><?php echo htmlspecialchars($row['course_code']); ?></div>
                            <div style="font-size: 0.9rem; color: #2c3e50;"><?php echo htmlspecialchars($row['course_title']); ?></div>
                            <span style="background: #ebf5fb; color: #2980b9; padding: 2px 6px; border-radius: 4px; font-size: 0.7rem; font-weight: bold;">
                                <?php echo strtoupper($row['section']); ?>
                            </span>
                        </td>

                        <td style="padding: 15px;">
                            <div style="font-size: 0.85rem; color: #2c3e50;">📅 <?php echo $row['schedule_day']; ?></div>
                            <div style="font-size: 0.85rem; color: #7f8c8d;">🕒 <?php echo date("g:i A", strtotime($row['schedule_time'])); ?></div>
                            <div style="font-size: 0.85rem; color: #e67e22;">📍 <?php echo $row['room_number']; ?></div>
                        </td>

                        <td style="padding: 15px;">
                            <form action="process_requests.php" method="POST" style="display: flex; flex-direction: column; gap: 8px; align-items: center;">
                                <input type="hidden" name="request_id" value="<?php echo $row['request_id']; ?>">
                                
                                <input type="text" name="registrar_comment" placeholder="Add a note for the student..." 
                                       style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 0.85rem; width: 220px;">
                                
                                <div style="display: flex; gap: 5px; width: 100%; justify-content: center;">
                                    <button type="submit" name="action" value="approve" 
                                            style="background: #27ae60; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; flex: 1;">
                                        Approve
                                    </button>
                                    <button type="submit" name="action" value="reject" 
                                            onclick="return confirm('Reject this request?');"
                                            style="background: #e74c3c; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; flex: 1;">
                                        Reject
                                    </button>
                                </div>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="padding: 50px; text-align: center; color: #bdc3c7;">
                            <div style="font-size: 2rem;">✅</div>
                            <p>No pending registration requests to display.</p>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include('../include/footer.php'); ?>