<?php
session_start();
require_once('../config/database.php');

// Security Check: Requirement FR-A-01 (Admin only)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

$success_msg = "";
$error_msg = "";

// Handle Form Submission for Adding a New Class (FR-A-01 & FR-A-02)
if (isset($_POST['add_class'])) {
    $course_id = mysqli_real_escape_string($conn, $_POST['course_id']);
    $instructor_id = mysqli_real_escape_string($conn, $_POST['instructor_id']);
    $section = mysqli_real_escape_string($conn, $_POST['section']);
    $room = mysqli_real_escape_string($conn, $_POST['room']);
    $capacity = (int)$_POST['capacity'];
    $days = mysqli_real_escape_string($conn, $_POST['days']);
    $time = mysqli_real_escape_string($conn, $_POST['time']);

    $query = "INSERT INTO classes (course_id, instructor_id, section, room_number, capacity, days, time) 
              VALUES ('$course_id', '$instructor_id', '$section', '$room', '$capacity', '$days', '$time')";
    
    if (mysqli_query($conn, $query)) {
        $success_msg = "New class section opened successfully!";
    } else {
        $error_msg = "Error opening class: " . mysqli_error($conn);
    }
}

include('../include/header.php');
include('../include/navbar.php');
?>

<div style="display: flex; min-height: 100vh;">
    <main style="flex: 1; padding: 30px; background: #f4f7f6;">
        <div style="max-width: 1000px; margin: 0 auto;">
            <h2 style="color: #2c3e50;"><i class="fa fa-university"></i> Manage Class Sections</h2>
            
            <?php if($success_msg) echo "<p style='color:green;'>$success_msg</p>"; ?>
            <?php if($error_msg) echo "<p style='color:red;'>$error_msg</p>"; ?>

            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 30px;">
                <h4 style="margin-top: 0;">Open New Class Section</h4>
                <form method="POST" action="manage_class.php" style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                    
                    <div>
                        <label>Select Course</label>
                        <select name="course_id" required style="width:100%; padding: 8px;">
                            <?php 
                            $courses = mysqli_query($conn, "SELECT course_id, course_title FROM courses");
                            while($c = mysqli_fetch_assoc($courses)) echo "<option value='{$c['course_id']}'>{$c['course_title']}</option>";
                            ?>
                        </select>
                    </div>

                    <div>
                        <label>Assign Instructor</label>
                        <select name="instructor_id" required style="width:100%; padding: 8px;">
                            <?php 
                            $instructors = mysqli_query($conn, "SELECT user_id, full_name FROM users WHERE role='instructor'");
                            while($i = mysqli_fetch_assoc($instructors)) echo "<option value='{$i['user_id']}'>{$i['full_name']}</option>";
                            ?>
                        </select>
                    </div>

                    <div>
                        <label>Section Name</label>
                        <input type="text" name="section" placeholder="e.g. Sec 1" required style="width:100%; padding: 8px;">
                    </div>

                    <div>
                        <label>Room Number</label>
                        <input type="text" name="room" placeholder="e.g. B-102" required style="width:100%; padding: 8px;">
                    </div>

                    <div>
                        <label>Max Capacity</label>
                        <input type="number" name="capacity" value="50" required style="width:100%; padding: 8px;">
                    </div>

                    <div>
                        <label>Days/Time</label>
                        <input type="text" name="days" placeholder="Mon/Wed" required style="width:100%; padding: 8px;">
                        <input type="text" name="time" placeholder="2:00PM - 4:00PM" required style="width:100%; padding: 8px; margin-top:5px;">
                    </div>

                    <div style="grid-column: span 3; text-align: right;">
                        <button type="submit" name="add_class" style="background: #3498db; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
                            <i class="fa fa-plus"></i> Open Class Section
                        </button>
                    </div>
                </form>
            </div>

            <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <h4 style="margin-top: 0;">Active Class Schedule</h4>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; background: #f8f9fa; border-bottom: 2px solid #eee;">
                            <th style="padding: 12px;">Course</th>
                            <th style="padding: 12px;">Instructor</th>
                            <th style="padding: 12px;">Room/Section</th>
                            <th style="padding: 12px;">Capacity</th>
                            <th style="padding: 12px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $classes_query = "SELECT c.*, crs.course_title, u.full_name 
                                         FROM classes c
                                         JOIN courses crs ON c.course_id = crs.course_id
                                         JOIN users u ON c.instructor_id = u.user_id";
                        $classes_res = mysqli_query($conn, $classes_query);
                        while($row = mysqli_fetch_assoc($classes_res)):
                        ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px;"><?php echo $row['course_title']; ?></td>
                            <td style="padding: 12px;"><?php echo $row['full_name']; ?></td>
                            <td style="padding: 12px;"><?php echo $row['room_number'] . " (" . $row['section'] . ")"; ?></td>
                            <td style="padding: 12px;"><?php echo $row['capacity']; ?></td>
                            <td style="padding: 12px;">
                                <a href="edit_class.php?id=<?php echo $row['class_id']; ?>" style="color: #f39c12;"><i class="fa fa-edit"></i></a> | 
                                <a href="delete_class.php?id=<?php echo $row['class_id']; ?>" style="color: #e74c3c;" onclick="return confirm('Delete this class?')"><i class="fa fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<?php include('../include/footer.php'); ?>