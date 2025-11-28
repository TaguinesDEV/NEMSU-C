<?php
session_start();

// Ensure db.php exists at this path
include "../db.php"; 

// Check if data was actually sent to avoid warnings
if (!isset($_POST['username'], $_POST['password'], $_POST['department'])) {
    header("Location: ../index.php?error=empty_fields");
    exit();
}

$department = $_POST['department'];
$username   = $_POST['username'];
$password   = $_POST['password'];

// 1. Prepare Statement
$sql = "SELECT * FROM faculty WHERE username = ? AND department = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $department);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    // 2. FIX: Use password_verify to compare the input vs the hash in DB
    if (password_verify($password, $row['password'])) { 
        
        $_SESSION['faculty_id'] = $row['id'];
        $_SESSION['username']   = $row['username'];
        $_SESSION['department'] = $row['department'];

        // 3. Redirect based on department
        // Ensure these FILES actually exist on your computer!
        if ($department === "CS") {
            header("Location: ../cs/dashboard.php");
            exit();
        } elseif ($department === "IT") {
            header("Location: ../it/dashboard.php");
            exit();
        } elseif ($department === "CPE") {
            header("Location: ../cpe/dashboard.php");
            exit();
        } else {
            // Fallback if department is valid in DB but has no dashboard
            echo "No dashboard found for this department.";
            exit();
        }
    }
}

// 4. Login Failed
header("Location: ../index.php?error=invalid_credentials"); 
exit();
?>