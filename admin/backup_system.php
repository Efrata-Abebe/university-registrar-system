<?php
session_start();
require_once('../config/database.php');

// Security Check: Only allow Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

// Logic for generating the backup
if (isset($_POST['backup'])) {
    // Database credentials from your config
    // Note: In XAMPP, the path to mysqldump is usually C:\xampp\mysql\bin\mysqldump.exe
    $dump_path = "C:\\xampp\\mysql\\bin\\mysqldump.exe"; 
    $backup_file = 'backup_' . $dbname . '_' . date("Y-m-d_H-i-s") . '.sql';
    
    // Command to execute
    // --user=root --password= (empty by default in XAMPP)
    $command = "\"$dump_path\" --user=$username --password=$password --host=$hostname $dbname";

    // Set headers to force download of the .sql file
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename=' . basename($backup_file));
    header('Content-Transfer-Encoding: binary');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');

    // Execute the command and output directly to the browser
    passthru($command);
    exit;
}

include('../include/header.php'); 
include('../include/navbar.php'); 
?>

<div style="display: flex; min-height: 100vh; width: 100%;">
    <main class="content" style="flex: 1; padding: 30px; background-color: #f4f7f6;">
        <div style="max-width: 800px; margin: 0 auto;">
            
            <div style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center;">
                <div style="font-size: 4rem; color: #3498db; margin-bottom: 20px;">
                    <i class="fa fa-database"></i>
                </div>
                <h2 style="color: #2c3e50;">Database Backup & Recovery</h2>
                <p style="color: #7f8c8d; margin-bottom: 30px;">
                    Download a complete copy of the <strong><?php echo $dbname; ?></strong> database. 
                    This includes all users, course records, and audit logs.
                </p>

                <form method="POST">
                    <button type="submit" name="backup" style="background: #27ae60; color: white; border: none; padding: 15px 40px; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: 0.3s;" onmouseover="this.style.background='#219150'" onmouseout="this.style.background='#27ae60'">
                        <i class="fa fa-download"></i> Generate Full Backup (.sql)
                    </button>
                </form>

                <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee; text-align: left;">
                    <h4 style="color: #e67e22;"><i class="fa fa-exclamation-triangle"></i> Important Note:</h4>
                    <ul style="color: #95a5a6; font-size: 0.9rem; line-height: 1.6;">
                        <li>Backups should be performed at least once a week.</li>
                        <li>Store the downloaded file in a secure, external location (Google Drive, Flash Drive).</li>
                        <li>To restore data, use the "Import" feature in <strong>phpMyAdmin</strong>.</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include('../include/footer.php'); ?>