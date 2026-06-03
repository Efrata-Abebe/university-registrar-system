<?php
// Start the session to keep the user logged in across pages
session_start();

// Include the database connection
require_once 'database.php';

// Check if the login button was actually clicked
if (isset($_POST['login_btn'])) {
    
    // 1. Get the data from the login form
    // Note: Make sure your login.php form input name="university_id" matches $uid
    $uid = $_POST['university_id'];
    $pass = $_POST['password'];

    // 2. Prepare the SQL statement using MySQLi (using $conn instead of $pdo)
    $stmt = $conn->prepare("SELECT * FROM users WHERE university_id = ? AND status = 'active' LIMIT 1");
    $stmt->bind_param("s", $uid);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // 3. Verify the user exists and the password matches
    if ($user && $pass === $user['password']) {
        
        // 4. Store user data in the Session
        // IMPORTANT: Ensure these column names (user_id, role, etc.) match your 'users' table
        $_SESSION['user_id']   = $user['user_id'];
        $_SESSION['role']      = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['dept']      = $user['department'];

        // 5. Redirect based on the User Role
        switch ($user['role']) {
            case 'admin':
                header("Location: ../admin/dashboard.php");
                break;
            case 'student':
                header("Location: ../student/dashboard.php");
                break;
            case 'registrar':
                header("Location: ../registrar/dashboard.php");
                break;
            case 'instructor':
                header("Location: ../instructor/dashboard.php");
                break;
            default:
                header("Location: ../login.php?error=invalid_role");
        }
        exit(); 

    } else {
        // If login fails
        header("Location: ../login.php?error=invalid_credentials");
        exit();
    }
} else {
    header("Location: ../login.php");
    exit();
}