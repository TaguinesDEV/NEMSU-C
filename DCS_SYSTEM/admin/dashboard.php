<?php
session_start();
include '../db.php'; // Ensure we have DB connection

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Handle the Form Submission
$statusMsg = '';
if (isset($_POST['send_announcement'])) {
    $message = trim($_POST['message']);
    if (!empty($message)) {
        $stmt = $conn->prepare("INSERT INTO announcements (message) VALUES (?)");
        $stmt->bind_param("s", $message);
        if ($stmt->execute()) {
            $statusMsg = "Announcement sent to all faculty!";
        } else {
            $statusMsg = "Error sending message.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Admin Panel Dashboard</h1>
        <p>Welcome, Admin. Select an action below.</p>

        <nav class="admin-nav">
            <ul>
                <li><a href="manage_faculty.php">Manage Faculty Members</a></li>
                <li><a href="manage_subjects.php">Manage Subjects/Prospectus</a></li>
                <li><a href="students_list.php">View/Edit Students List</a></li>
                <li><a href="logout.php">Log Out</a></li>
            </ul>
        </nav>
        
        <div class="glass-card">
            <h2>Quick Actions: Broadcast Message</h2>
            
            <?php if ($statusMsg): ?>
                <p style="color: green; font-weight: bold;"><?php echo $statusMsg; ?></p>
            <?php endif; ?>

            <form method="POST">
                <label for="msg">Message to Faculty:</label><br>
                <textarea name="message" id="msg" rows="4" style="width: 100%; margin-top: 10px;" placeholder="Type your announcement here..." required></textarea>
                <br><br>
                <button type="submit" name="send_announcement" style="padding: 10px 20px; background-color: #4F46E5; color: white; border: none; border-radius: 5px; cursor: pointer;">Send Announcement</button>
            </form>
        </div>
    </div>
</body>
</html>