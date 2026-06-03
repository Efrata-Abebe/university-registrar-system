<?php
session_start();
// 1. Database Connection
require_once('../config/database.php');

// 2. Fetch all courses
$query = "SELECT * FROM courses ORDER BY course_code ASC";
$result = mysqli_query($conn, $query);

include('../include/header.php');
include('../include/navbar.php');
?>

<main class="content" style="padding: 20px; background-color: #f8f9fa; min-height: 80vh;">
    <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #2c3e50;">Course Catalog</h2>
            <a href="add_course.php" style="background: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 0.9rem;">
                + Add New Course
            </a>
        </div>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
            <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 5px; margin-bottom: 20px; border-left: 5px solid #28a745;">
                ✅ Course updated successfully!
            </div>
        <?php endif; ?>

        <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
            <thead>
                <tr style="background-color: #ecf0f1; text-align: left;">
                    <th style="padding: 15px; border-bottom: 2px solid #ddd; color: #34495e;">Course Code</th>
                    <th style="padding: 15px; border-bottom: 2px solid #ddd; color: #34495e;">Course Name</th>
                    <th style="padding: 15px; border-bottom: 2px solid #ddd; color: #34495e;">Credits</th>
                    <th style="padding: 15px; border-bottom: 2px solid #ddd; color: #34495e; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($result) > 0): 
                    while($row = mysqli_fetch_assoc($result)): 
                ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px; font-weight: bold; color: #2c3e50;">
                            <?php echo htmlspecialchars($row['course_code']); ?>
                        </td>
                        <td style="padding: 15px; color: #7f8c8d;">
                            <?php echo htmlspecialchars($row['course_title']); ?>
                        </td>
                        <td style="padding: 15px; color: #7f8c8d;">
                            <?php echo htmlspecialchars($row['credit_hours']); ?>
                        </td>
                        <td style="padding: 15px; text-align: center;">
                            <a href="edit_course.php?id=<?php echo $row['course_id']; ?>" style="color: #3498db; text-decoration: none; margin-right: 10px; font-weight: bold;">Edit</a>
                            <a href="delete_course.php?id=<?php echo $row['course_id']; ?>" 
                               style="color: #e74c3c; text-decoration: none; font-weight: bold;" 
                               onclick="return confirm('Are you sure you want to delete this course?')">Delete</a>
                        </td>
                    </tr>
                <?php 
                    endwhile; 
                else: 
                ?>
                    <tr>
                        <td colspan="4" style="padding: 40px; text-align: center; color: #95a5a6;">
                            No courses found. <a href="add_course.php" style="color: #27ae60;">Click here to add the first one!</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include('../include/footer.php'); ?>