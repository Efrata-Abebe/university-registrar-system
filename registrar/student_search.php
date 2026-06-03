<?php
session_start();
require_once('../config/database.php');

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'registrar') {
    header("Location: ../login.php");
    exit();
}

include('../include/header.php'); 
include('../include/navbar.php'); 

$search_query = "";
$results = null;

// Handle Search Logic
if (isset($_GET['search'])) {
    $search_query = mysqli_real_escape_string($conn, $_GET['search']);
    
    $sql = "SELECT * FROM users 
            WHERE role = 'student' 
            AND (full_name LIKE '%$search_query%' OR university_id LIKE '%$search_query%')
            ORDER BY full_name ASC";
            
    $results = mysqli_query($conn, $sql);
}
?>

<main class="content" style="padding: 20px; background-color: #f8f9fa; min-height: 100vh;">
    <div style="max-width: 1000px; margin: 0 auto;">
        
        <div style="margin-bottom: 30px;">
            <h2 style="color: #2c3e50;">Student Search</h2>
            <p style="color: #7f8c8d;">Find students by Name or University ID.</p>
        </div>

        <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 30px;">
            <form action="student_search.php" method="GET" style="display: flex; gap: 10px;">
                <input type="text" name="search" 
                       placeholder="Enter Student Name or ID (e.g. 12345)" 
                       value="<?php echo htmlspecialchars($search_query); ?>"
                       style="flex: 1; padding: 12px; border: 1px solid #ddd; border-radius: 5px; outline: none;">
                <button type="submit" style="background: #3498db; color: white; border: none; padding: 0 25px; border-radius: 5px; cursor: pointer; font-weight: bold;">
                    Search
                </button>
            </form>
        </div>

        <?php if ($results): ?>
            <div style="background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: #34495e; color: white;">
                            <th style="padding: 15px;">Student ID</th>
                            <th style="padding: 15px;">Full Name</th>
                            <th style="padding: 15px;">Email</th>
                            <th style="padding: 15px; text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($results) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($results)): ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 15px; font-weight: bold; color: #2980b9;">
                                    <?php echo htmlspecialchars($row['university_id']); ?>
                                </td>
                                <td style="padding: 15px; color: #2c3e50;">
                                    <?php echo htmlspecialchars($row['full_name']); ?>
                                </td>
                                <td style="padding: 15px; color: #7f8c8d;">
                                    <?php echo htmlspecialchars($row['email']); ?>
                                </td>
                                <td style="padding: 15px; text-align: center;">
                                    <a href="view_student.php?id=<?php echo $row['user_id']; ?>" 
                                       style="color: #3498db; text-decoration: none; font-size: 0.9rem; font-weight: bold;">
                                        View Profile
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="padding: 30px; text-align: center; color: #e74c3c;">
                                    No students found matching "<strong><?php echo htmlspecialchars($search_query); ?></strong>"
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

    </div>
</main>

<?php include('../include/footer.php'); ?>