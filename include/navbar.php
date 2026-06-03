<?php
// Safety check: if there is no session, we shouldn't show the nav
// If there is no session, we give it default values so the sidebar shows up for testing
$role = $_SESSION['role'] ?? 'instructor'; // Default to instructor if empty
$full_name = $_SESSION['full_name'] ?? 'System User';

?>
<nav class="side-nav">
    <div class="nav-header">
        <h2 class="brand-logo">Hawassa University registrar System</h2>
        <div class="user-info">
            <span class="user-name"><?php echo htmlspecialchars($full_name); ?></span> 
            <span class="user-role"><?php echo ucfirst($role); ?></span>
        </div>
    </div>
    <hr class="nav-divider">

    <ul class="nav-links">
      <li>
    <!-- Use $role instead of $_SESSION['role'] -->
    <a href="<?php echo BASE_URL . $role; ?>/dashboard.php">
        <i class="fa fa-home"></i> Home
    </a>
      </li>
         <li>
            <a href="<?php echo BASE_URL; ?>profile.php">
                <i class="fa fa-user"></i> Profile
            </a>
        </li>
        <?php if($role == 'admin'): ?>
            <li><a href="<?php echo BASE_URL; ?>admin/manage_course.php"><i class="fa fa-book"></i> Manage Coursese</a></li>
            <li><a href="<?php echo BASE_URL; ?>admin/manage_class.php"><i class="fa fa-book"></i> Manage Classes</a></li>
            <li><a href="<?php echo BASE_URL; ?>admin/manage_users.php"><i class="fa fa-users"></i> Manage Users</a></li>
            <li><a href="<?php echo BASE_URL; ?>admin/view_audit_log.php"><i class="fa fa-file-text"></i> System Logs</a></li>
            <li><a href="<?php echo BASE_URL; ?>admin/backup_system.php"><i class="fa fa-database"></i> System Backup</a></li>

        <?php elseif($role == 'student'): ?>
            <li><a href="<?php echo BASE_URL; ?>student/registration.php"><i class="fa fa-pencil-square-o"></i> Course Registration</a></li>
            <li><a href="<?php echo BASE_URL; ?>student/schedule.php"><i class="fa fa-calendar"></i> My Schedule</a></li>
            <li><a href="<?php echo BASE_URL; ?>student/request_status.php"><i class="fa fa-bar-chart"></i> Request Status</a></li>

        <?php elseif($role == 'registrar'): ?>
           <li><a href="<?php echo BASE_URL; ?>registrar/manage_class.php"><i class="fa fa-book"></i> Manage Classes</a></li>
            <li><a href="<?php echo BASE_URL; ?>registrar/manage_request.php"><i class="fa fa-bell"></i> Add/Drop Requests</a></li>
            <li><a href="<?php echo BASE_URL; ?>registrar/lookup_center.php"><i class="fa fa-search"></i> Lookup Center</a></li>
            <li><a href="<?php echo BASE_URL; ?>reports/enrollment_report.php"><i class="fa fa-line-chart"></i> Enrollment Reports</a></li>


        <?php elseif($role == 'instructor'): ?>
            <li><a href="<?php echo BASE_URL; ?>instructor/my_classes.php"><i class="fa fa-graduation-cap"></i> My Classes</a></li>
            <li><a href="<?php echo BASE_URL; ?>instructor/rosters.php"><i class="fa fa-list-alt"></i> View Roster</a></li>
        <?php endif; ?>

        <li class="nav-bottom">
            <hr class="nav-divider">
            <!-- Fixed path and icon -->
            <a href="<?php echo BASE_URL; ?>logout.php" class="logout-btn">
                <i class="fa fa-sign-out"></i> Logout
            </a>
        </li>
    </ul>
</nav>
