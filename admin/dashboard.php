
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

// Fetch Stats for the Dashboard Cards
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role='student'"))['count'];
$total_registrars = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role='registrar'"))['count'];
$total_courses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM courses"))['count'];
$pending_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM registration_requests WHERE status='Pending'"))['count'];

// Recent Activity: Latest 5 Users
$recent_users = mysqli_query($conn, "SELECT full_name, role, university_id FROM users ORDER BY user_id DESC LIMIT 5");
?>

<main class="content">
    <div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #2c3e50;">Administrator Dashboard</h2>
        <p style="color: #7f8c8d;">System-wide statistics and management overview.</p>

        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-top: 30px;">
            
            <div style="background: #3498db; color: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(52, 152, 219, 0.3);">
                <div style="font-size: 0.8rem; text-transform: uppercase; opacity: 0.8;">Total Students</div>
                <div style="font-size: 2.5rem; font-weight: bold;"><?php echo $total_students; ?></div>
            </div>

            <div style="background: #2ecc71; color: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(46, 204, 113, 0.3);">
                <div style="font-size: 0.8rem; text-transform: uppercase; opacity: 0.8;">Staff Members</div>
                <div style="font-size: 2.5rem; font-weight: bold;"><?php echo $total_registrars; ?></div>
            </div>

            <div style="background: #f1c40f; color: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(241, 196, 15, 0.3);">
                <div style="font-size: 0.8rem; text-transform: uppercase; opacity: 0.8;">Active Courses</div>
                <div style="font-size: 2.5rem; font-weight: bold;"><?php echo $total_courses; ?></div>
            </div>

            <div style="background: #e74c3c; color: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(231, 76, 60, 0.3);">
                <div style="font-size: 0.8rem; text-transform: uppercase; opacity: 0.8;">Pending Actions</div>
                <div style="font-size: 2.5rem; font-weight: bold;"><?php echo $pending_requests; ?></div>
            </div>

        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-top: 40px;">
            
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <h3 style="margin-top: 0; color: #2c3e50; border-bottom: 2px solid #f4f7f6; padding-bottom: 15px;">System Overview</h3>
                <div style="padding: 20px 0;">
                    <p><strong>Database Status:</strong> <span style="color: #27ae60;">● Connected</span></p>
                    <p><strong>Server Location:</strong> localhost (XAMPP)</p>
                    <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
                </div>
                <button style="background: #34495e; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Generate System Audit</button>
            </div>

            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <h3 style="margin-top: 0; color: #2c3e50; border-bottom: 2px solid #f4f7f6; padding-bottom: 15px;">Newest Users</h3>
                <ul style="list-style: none; padding: 0;">
                    <?php while($user = mysqli_fetch_assoc($recent_users)): ?>
                    <li style="padding: 10px 0; border-bottom: 1px solid #eee;">
                        <div style="font-weight: bold; color: #34495e;"><?php echo htmlspecialchars($user['full_name']); ?></div>
                        <div style="font-size: 0.75rem; color: #95a5a6; text-transform: uppercase;">
                            <?php echo $user['role']; ?> — ID: <?php echo $user['university_id']; ?>
                        </div>
                    </li>
                    <?php endwhile; ?>
                </ul>
            </div>

        </div>
    </div>
</main>
                    
<?php include('../include/footer.php'); ?>
               