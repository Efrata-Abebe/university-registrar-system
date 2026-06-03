<?php
session_start();
require_once('../config/database.php');


// Security Check: Only allow Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "login.php");
    exit();
}
include('../include/header.php'); 
include('../include/navbar.php'); 

// --- 1. Handle New User Registration (Add Student/Registrar) ---
if (isset($_POST['add_user'])) {
    $fullName = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $uniID = mysqli_real_escape_string($conn, $_POST['university_id']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $tempPass = password_hash('password123', PASSWORD_DEFAULT); // Default password

    $sql = "INSERT INTO users (full_name, email, password, role, university_id) 
            VALUES ('$fullName', '$email', '$tempPass', '$role', '$uniID')";
    
    if (mysqli_query($conn, $sql)) {
        $success_msg = "User added successfully!";
    } else {
        $error_msg = "Error: " . mysqli_error($conn);
    }
}

// --- 2. Handle Deletion ---
if (isset($_GET['delete_id'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM users WHERE user_id = '$delete_id'");
    header("Location: manage_users.php");
}

// --- 3. Fetch All Users ---
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY role DESC, full_name ASC");
?>

<main class="content">
    <div style="max-width: 1100px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #2c3e50;">User Management</h2>
        
        <?php if(isset($success_msg)): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 5px;"><?php echo $success_msg; ?></div>
        <?php endif; ?>

        <!-- Registration Form -->
        <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 30px;">
            <h4 style="margin-top: 0; color: #3498db;"><i class="fa fa-user-plus"></i> Add New User</h4>
            <p style="font-size: 0.8rem; color: #7f8c8d;">Note: Default password will be <strong>password123</strong></p>
            <form method="POST" style="display: grid; grid-template-columns: repeat(4, 1fr) auto; gap: 10px; align-items: end;">
                <div>
                    <label style="font-size: 0.8rem; display: block; margin-bottom: 5px;">Full Name</label>
                    <input type="text" name="full_name" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                <div>
                    <label style="font-size: 0.8rem; display: block; margin-bottom: 5px;">Email</label>
                    <input type="email" name="email" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                <div>
                    <label style="font-size: 0.8rem; display: block; margin-bottom: 5px;">University ID</label>
                    <input type="text" name="university_id" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                <div>
                    <label style="font-size: 0.8rem; display: block; margin-bottom: 5px;">Role</label>
                    <select name="role" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value="student">Student</option>
                        <option value="registrar">Registrar</option>
                        <option value="admin">Admin</option>
                        <option value="instructor">Instructor</option>
                    </select>
                </div>
                <button type="submit" name="add_user" style="background: #3498db; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold;">Add User</button>
            </form>
        </div>

        <!-- Users Table -->
        <div style="background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #34495e; color: white; text-align: left;">
                        <th style="padding: 15px;">University ID</th>
                        <th style="padding: 15px;">Full Name</th>
                        <th style="padding: 15px;">Email</th>
                        <th style="padding: 15px;">Role</th>
                        <th style="padding: 15px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($users)): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px; font-weight: bold;"><?php echo htmlspecialchars($row['university_id']); ?></td>
                        <td style="padding: 15px;"><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td style="padding: 15px;"><?php echo htmlspecialchars($row['email']); ?></td>
                        <td style="padding: 15px;">
                            <span style="padding: 3px 8px; border-radius: 12px; font-size: 0.75rem; color: white; background: <?php 
                                echo ($row['role'] == 'admin') ? '#e74c3c' : (($row['role'] == 'registrar') ? '#2ecc71' : '#3498db'); 
                            ?>;">
                                <?php echo strtoupper($row['role']); ?>
                            </span>
                        </td>
                        <td style="padding: 15px;">
                            <a href="manage_users.php?delete_id=<?php echo $row['user_id']; ?>" 
                               onclick="return confirm('Are you sure? This action cannot be undone.')"
                               style="color: #e74c3c; text-decoration: none; font-size: 0.9rem;"><i class="fa fa-trash"></i> Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include('../include/footer.php'); ?>