<?php
session_start();

// Change this line:
include "../db.php"; 

$username = $_POST['username'];

$password = $_POST['password'];

// CRITICAL: Query the database specifically for the 'admin' role
$sql = "SELECT id, username, password FROM faculty WHERE username = ? AND role = 'admin'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    // WARNING: Replace this with password_verify($password, $row['password_hash'])
    if ($password === $row['password']) { 
        
        $_SESSION['user_id']    = $row['id'];
        $_SESSION['username']   = $row['username'];
        $_SESSION['role']       = 'admin'; // Set the specific admin role session

        // Redirect only to the ADMIN dashboard
        header("Location: dashboard.php"); 
        exit();
    }
}

// If login fails (user not found, wrong role, or wrong password):
header("Location: admin_login.php?error=failed"); 
exit();
?>
