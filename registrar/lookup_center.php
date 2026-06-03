<?php
session_start();
require_once('../config/database.php');

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'registrar') {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

include('../include/header.php'); 
include('../include/navbar.php'); 

$student_results = null;
$roster_results = null;
$selected_class_info = null;

// --- Handle Student Search ---
if (isset($_GET['student_query']) && !empty($_GET['student_query'])) {
    $q = mysqli_real_escape_string($conn, $_GET['student_query']);
    $sql = "SELECT * FROM users WHERE role='student' AND (full_name LIKE '%$q%' OR university_id LIKE '%$q%')";
    $student_results = mysqli_query($conn, $sql);
}

// --- Handle Class Roster Lookup ---
if (isset($_GET['class_id']) && !empty($_GET['class_id'])) {
    $class_id = mysqli_real_escape_string($conn, $_GET['class_id']);
    
    // Get class details - Added check to ensure data is found
    $info_sql = "SELECT co.course_code, co.course_title, cl.section 
                 FROM classes cl 
                 JOIN courses co ON cl.course_id = co.course_id 
                 WHERE cl.class_id = '$class_id'";
    $info_query = mysqli_query($conn, $info_sql);
    
    if (mysqli_num_rows($info_query) > 0) {
        $selected_class_info = mysqli_fetch_assoc($info_query);

        // Get students in that class
        $roster_sql = "SELECT u.university_id, u.full_name, u.email 
                       FROM enrollments e 
                       JOIN users u ON e.student_id = u.user_id 
                       WHERE e.class_id = '$class_id' 
                       ORDER BY u.full_name ASC";
        $roster_results = mysqli_query($conn, $roster_sql);
    }
}

// Fetch all classes for the dropdown
$classes_list = mysqli_query($conn, "SELECT cl.class_id, co.course_code, cl.section FROM classes cl JOIN courses co ON cl.course_id = co.course_id ORDER BY co.course_code ASC");
?>

<main class="content">
    <div style="max-width: 1100px; margin: 0 auto; padding: 20px;">
        
        <h2 style="color: #2c3e50; margin-bottom: 5px;">Registrar Lookup Center</h2>
        <p style="color: #7f8c8d; margin-bottom: 25px;">Search for students or generate official class rosters.</p>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
            
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-top: 4px solid #3498db;">
                <h4 style="margin-top: 0; color: #3498db;"><i class="fa fa-user"></i> Find Student</h4>
                <form action="lookup_center.php" method="GET" style="display: flex; gap: 10px;">
                    <input type="text" name="student_query" placeholder="Enter Name or University ID..." 
                           style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" 
                           value="<?php echo isset($_GET['student_query']) ? htmlspecialchars($_GET['student_query']) : ''; ?>">
                    <button type="submit" style="background: #3498db; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-weight: bold;">Search</button>
                </form>
            </div>

            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-top: 4px solid #27ae60;">
                <h4 style="margin-top: 0; color: #27ae60;"><i class="fa fa-users"></i> Class Roster</h4>
                <form action="lookup_center.php" method="GET" style="display: flex; gap: 10px;">
                    <select name="class_id" style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value="">Select a Course Section...</option>
                        <?php while($c = mysqli_fetch_assoc($classes_list)): ?>
                            <option value="<?php echo $c['class_id']; ?>" <?php echo (isset($_GET['class_id']) && $_GET['class_id'] == $c['class_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c['course_code']) . " - Section " . htmlspecialchars($c['section']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <button type="submit" style="background: #27ae60; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-weight: bold;">View</button>
                </form>
            </div>

        </div>

        <div style="background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); min-height: 300px; padding: 30px;">
            
            <?php if ($student_results): ?>
                <h3 style="border-bottom: 2px solid #3498db; padding-bottom: 10px; color: #2c3e50;">Student Results</h3>
                <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                    <thead>
                        <tr style="background: #f8f9fa; text-align: left;">
                            <th style="padding: 15px; border-bottom: 2px solid #eee;">University ID</th>
                            <th style="padding: 15px; border-bottom: 2px solid #eee;">Full Name</th>
                            <th style="padding: 15px; border-bottom: 2px solid #eee;">Email Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($student_results) > 0): ?>
                            <?php while($s = mysqli_fetch_assoc($student_results)): ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 15px; font-weight: bold; color: #2980b9;"><?php echo htmlspecialchars($s['university_id']); ?></td>
                                <td style="padding: 15px;"><?php echo htmlspecialchars($s['full_name']); ?></td>
                                <td style="padding: 15px; color: #7f8c8d;"><?php echo htmlspecialchars($s['email']); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3" style="padding: 30px; text-align: center; color: #e74c3c;">No students found for that query.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

            <?php elseif ($roster_results && $selected_class_info): ?>
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #27ae60; padding-bottom: 10px; margin-bottom: 20px;">
                    <div>
                        <h3 style="margin: 0; color: #2c3e50;">Roster: <?php echo htmlspecialchars($selected_class_info['course_code']); ?></h3>
                        <p style="margin: 5px 0 0 0; color: #7f8c8d;"><?php echo htmlspecialchars($selected_class_info['course_title']); ?> — Section <?php echo htmlspecialchars($selected_class_info['section']); ?></p>
                    </div>
                    <button onclick="window.print()" style="background: #34495e; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold;">
                        <i class="fa fa-print"></i> Print Roster
                    </button>
                </div>

                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa; text-align: left;">
                            <th style="padding: 15px; border-bottom: 2px solid #eee;">Student ID</th>
                            <th style="padding: 15px; border-bottom: 2px solid #eee;">Student Full Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($roster_results) > 0): ?>
                            <?php while($r = mysqli_fetch_assoc($roster_results)): ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 15px; font-weight: bold;"><?php echo htmlspecialchars($r['university_id']); ?></td>
                                <td style="padding: 15px;"><?php echo htmlspecialchars($r['full_name']); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="2" style="padding: 30px; text-align: center; color: #95a5a6;">No students are currently enrolled in this section.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

            <?php else: ?>
                <div style="text-align: center; color: #bdc3c7; padding-top: 80px;">
                    <i class="fa fa-search" style="font-size: 4rem; margin-bottom: 15px; opacity: 0.3;"></i>
                    <h3>Ready to Search</h3>
                    <p>Use the panels above to find student records or class lists.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include('../include/footer.php'); ?>