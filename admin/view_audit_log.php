<?php
session_start();
require_once('../config/database.php');

// Security Check: Only allow Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include('../include/header.php'); 
include('../include/navbar.php'); 

// Fetch logs using your specific column: actiontable_affected
$query = "SELECT l.*, u.full_name, u.role 
          FROM audit_logs l 
          LEFT JOIN users u ON l.user_id = u.user_id 
          ORDER BY l.timestamp DESC LIMIT 100";
$logs = mysqli_query($conn, $query);
?>

<div style="display: flex; min-height: 100vh; width: 100%;">
    <!-- Sidebar is included via navbar.php -->

    <main class="content" style="flex: 1; padding: 30px; background-color: #f4f7f6;">
        <div style="max-width: 1200px; margin: 0 auto;">
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <div>
                    <h2 style="color: #2c3e50; margin: 0;">System Audit Logs</h2>
                    <p style="color: #7f8c8d; margin: 5px 0 0 0;">Monitoring administrative and user activities.</p>
                </div>
                <button onclick="window.print()" style="background: #34495e; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                    <i class="fa fa-print"></i> Print Audit Report
                </button>
            </div>

            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: #f8f9fa; border-bottom: 2px solid #eee;">
                            <th style="padding: 15px; color: #34495e;">Date & Time</th>
                            <th style="padding: 15px; color: #34495e;">User Name</th>
                            <th style="padding: 15px; color: #34495e;">Role</th>
                            <th style="padding: 15px; color: #34495e;">Action/Table Affected</th>
                            <th style="padding: 15px; color: #34495e;">IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($logs)): ?>
                        <tr style="border-bottom: 1px solid #eee; transition: background 0.3s;" onmouseover="this.style.background='#fcfcfc'" onmouseout="this.style.background='transparent'">
                            <td style="padding: 15px; font-size: 0.9rem; color: #7f8c8d;">
                                <?php echo date('M d, Y | g:i A', strtotime($row['timestamp'])); ?>
                            </td>
                            <td style="padding: 15px; font-weight: 600; color: #2c3e50;">
                                <?php echo htmlspecialchars($row['full_name'] ?? 'System/Unknown'); ?>
                            </td>
                            <td style="padding: 15px;">
                                <span style="font-size: 0.7rem; padding: 4px 10px; border-radius: 20px; background: #ebf5fb; color: #2980b9; font-weight: bold; text-transform: uppercase;">
                                    <?php echo htmlspecialchars($row['role'] ?? 'N/A'); ?>
                                </span>
                            </td>
                            <td style="padding: 15px;">
                                <code style="background: #fdf2e9; color: #d35400; padding: 4px 8px; border-radius: 4px; font-family: 'Courier New', Courier, monospace;">
                                    <?php echo htmlspecialchars($row['actiontable_affected']); ?>
                                </code>
                            </td>
                            <td style="padding: 15px; color: #95a5a6; font-family: monospace;">
                                <?php echo $row['ip_address']; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>

                        <?php if(mysqli_num_rows($logs) == 0): ?>
                        <tr>
                            <td colspan="5" style="padding: 50px; text-align: center;">
                                <div style="color: #bdc3c7; font-size: 1.2rem;">No logs recorded yet.</div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<?php include('../include/footer.php'); ?>