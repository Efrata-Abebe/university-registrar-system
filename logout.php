<?php
session_start();
require_once('config/database.php');

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $ip = $_SERVER['REMOTE_ADDR'];
    $action = "User Logged Out";
    
    try {
        // Use backticks `` around column names to prevent syntax errors with MySQL reserved words
        $stmt = $conn->prepare("INSERT INTO audit_logs (`user_id`, `actiontable_affected`, `ip_address`) VALUES (?, ?, ?)");
        
        if ($stmt) {
            $stmt->bind_param("iss", $user_id, $action, $ip);
            $stmt->execute();
            $stmt->close();
        }
    } catch (mysqli_sql_exception $e) {
        // Log the error internally so you can see it later, but DON'T stop the logout
        error_log("Audit log failed: " . $e->getMessage());
    }
}

// Proceed with Logout regardless of database status
$_SESSION = array();
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

header("Location: " . BASE_URL . "login.php");
exit();
?>
