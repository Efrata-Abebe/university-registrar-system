<?php
session_start();
require_once('../config/database.php');

// 1. Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'registrar') {
    die("Unauthorized access.");
}

// 2. Check if the form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['request_id'])) {
    $request_id = mysqli_real_escape_string($conn, $_POST['request_id']);
    $action = $_POST['action']; 
    $comment = mysqli_real_escape_string($conn, $_POST['registrar_comment']); 
    $registrar_id = $_SESSION['user_id'];
    $status = ($action == 'approve') ? 'Approved' : 'Rejected';

    // 3. Start a Transaction (Ensures all updates happen together)
    mysqli_begin_transaction($conn);

    try {
        // Step A: Update the request status and comment
        $update_sql = "UPDATE registration_requests 
                       SET status = '$status', 
                           registrar_comment = '$comment'
                       WHERE request_id = '$request_id'";
        
        if (!mysqli_query($conn, $update_sql)) {
            throw new Exception("Failed to update request status.");
        }

        // Step B: If APPROVED, also add the student to the enrollments table
        if ($action == 'approve') {
            // Get the student and class info from the request
            $info_query = "SELECT student_id, class_id FROM registration_requests WHERE request_id = '$request_id'";
            $info_result = mysqli_query($conn, $info_query);
            $info = mysqli_fetch_assoc($info_result);
            
            $sid = $info['student_id'];
            $cid = $info['class_id'];

            // Check if class exists before enrolling
            $check_class = mysqli_query($conn, "SELECT class_id FROM classes WHERE class_id = '$cid'");
            
            if (mysqli_num_rows($check_class) > 0) {
                // Insert into enrollments (This makes the student officially part of the class)
                $enroll_sql = "INSERT INTO enrollments (student_id, class_id) VALUES ('$sid', '$cid')";
                if (!mysqli_query($conn, $enroll_sql)) {
                    throw new Exception("Failed to enroll student in the classes table.");
                }
            } else {
                throw new Exception("The class associated with this request no longer exists.");
            }
        }

        // 4. Commit changes
        mysqli_commit($conn);
        header("Location: manage_request.php?msg=success");
        exit();

    } catch (Exception $e) {
        // If anything fails, undo everything so we don't have "half-finished" data
        mysqli_rollback($conn);
        die("Error: " . $e->getMessage());
    }
} else {
    header("Location: manage_request.php");
    exit();
}