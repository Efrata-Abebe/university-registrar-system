<?php if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
    if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
} ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>University System</title>
    <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
<div class="main-wrapper" style="display: flex; min-height: 100vh; width: 100%;">