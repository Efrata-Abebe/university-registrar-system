<?php
session_start();
require_once('config/database.php');

// Security: If not logged in, boot to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = "";
$error = "";

// --- 1. HANDLE PHOTO UPLOAD ---
if (isset($_POST['upload_photo'])) {
    $target_dir = "assets/uploads/";
    
    // Create directory if it doesn't exist
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = $_FILES["profile_file"]["name"];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed = array("jpg", "jpeg", "png", "gif");

    if (in_array($file_ext, $allowed)) {
        $new_filename = "user_" . $user_id . "_" . time() . "." . $file_ext;
        $target_file = $target_dir . $new_filename;

        if (move_uploaded_file($_FILES["profile_file"]["tmp_name"], $target_file)) {
            // Update database with new filename
            $update_pic = "UPDATE users SET profile_pic = '$new_filename' WHERE user_id = '$user_id'";
            mysqli_query($conn, $update_pic);
            $success = "Profile picture updated successfully!";
        } else {
            $error = "Error uploading file to server.";
        }
    } else {
        $error = "Only JPG, JPEG, PNG, & GIF files are allowed.";
    }
}

// --- 2. HANDLE PASSWORD CHANGE ---
if (isset($_POST['change_pass'])) {
    $current_p = $_POST['current_password'];
    $new_p = $_POST['new_password'];
    $confirm_p = $_POST['confirm_password'];

    // Fetch stored hash
    $res = mysqli_query($conn, "SELECT password FROM users WHERE user_id = '$user_id'");
    $db_row = mysqli_fetch_assoc($res);

    // Verify current password first
    if (password_verify($current_p, $db_row['password'])) {
        if ($new_p === $confirm_p) {
            if (strlen($new_p) >= 6) {
                $new_hashed = password_hash($new_p, PASSWORD_DEFAULT);
                mysqli_query($conn, "UPDATE users SET password = '$new_hashed' WHERE user_id = '$user_id'");
                $success = "Password changed! Use your new password next time you log in.";
            } else {
                $error = "New password must be at least 6 characters.";
            }
        } else {
            $error = "New password and confirmation do not match.";
        }
    } else {
        $error = "The current password you entered is incorrect.";
    }
}

// --- 3. FETCH DATA FOR DISPLAY ---
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE user_id = '$user_id'");
$user = mysqli_fetch_assoc($user_query);

// Use a default avatar if none exists
$display_pic = !empty($user['profile_pic']) ? $user['profile_pic'] : 'default_avatar.png';

include('include/header.php');
include('include/navbar.php');
?>

<main class="content">
    <div style="max-width: 900px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #2c3e50; margin-bottom: 20px;">User Settings</h2>

        <?php if($success): ?>
            <div style="background:#d4edda; color:#155724; padding:15px; border-radius:5px; margin-bottom:20px; border:1px solid #c3e6cb;">
                <strong>Success!</strong> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if($error): ?>
            <div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:5px; margin-bottom:20px; border:1px solid #f5c6cb;">
                <strong>Error:</strong> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
            
            <!-- Left Panel: Profile Info & Photo -->
            <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); text-align: center;">
                <div style="position: relative; display: inline-block;">
                    <img src="<?php echo BASE_URL; ?>assets/uploads/<?php echo $display_pic; ?>" 
                         style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid #f8f9fa;"
                         onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($user['full_name']); ?>&size=150'">
                </div>
                
                <h3 style="margin: 15px 0 5px 0; color: #2c3e50;"><?php echo htmlspecialchars($user['full_name']); ?></h3>
                <span style="background: #ebf5fb; color: #2980b9; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold;">
                    <?php echo strtoupper($user['role']); ?>
                </span>
                
                <div style="margin-top: 20px; text-align: left; border-top: 1px solid #eee; padding-top: 15px;">
                    <p style="font-size: 0.9rem; color: #7f8c8d;"><strong>ID:</strong> <?php echo $user['university_id']; ?></p>
                    <p style="font-size: 0.9rem; color: #7f8c8d;"><strong>Email:</strong> <?php echo $user['email']; ?></p>
                </div>

                <form method="POST" enctype="multipart/form-data" style="margin-top: 25px; background: #f8f9fa; padding: 15px; border-radius: 6px;">
                    <label style="display: block; font-size: 0.8rem; margin-bottom: 10px; color: #34495e;">Change Profile Picture</label>
                    <input type="file" name="profile_file" required style="width: 100%; font-size: 0.8rem; margin-bottom: 10px;">
                    <button type="submit" name="upload_photo" style="background: #34495e; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; width: 100%;">Upload</button>
                </form>
            </div>

            <!-- Right Panel: Password Security -->
            <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <h4 style="margin-top: 0; color: #e67e22; border-bottom: 2px solid #fcf3cf; padding-bottom: 10px;">
                    <i class="fa fa-shield"></i> Security Settings
                </h4>
                
                <form method="POST" style="margin-top: 20px;">
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-size: 0.85rem; color: #34495e; margin-bottom: 5px;">Current Password</label>
                        <input type="password" name="current_password" required placeholder="Enter current password" 
                               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-size: 0.85rem; color: #34495e; margin-bottom: 5px;">New Password</label>
                        <input type="password" name="new_password" required placeholder="Min 6 characters" 
                               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                    </div>
                    
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; font-size: 0.85rem; color: #34495e; margin-bottom: 5px;">Confirm New Password</label>
                        <input type="password" name="confirm_password" required placeholder="Repeat new password" 
                               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                    </div>
                    
                    <button type="submit" name="change_pass" style="background: #27ae60; color: white; border: none; padding: 12px; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%;">
                        Update Security Credentials
                    </button>
                </form>
            </div>

        </div>
    </div>
</main>

<?php include('include/footer.php'); ?>