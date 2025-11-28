<?php
session_start();
include "../db.php";
include "../header.php"; // Assuming a shared header
// Student portal sidebar
include "student_sidebar.php"; 

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$student_result = $stmt->get_result();

if ($student_result->num_rows === 0) {
    echo "<div style='margin-left: 250px; padding: 20px;'>Student data not found.</div>";
    exit();
}

$student = $student_result->fetch_assoc();
$stmt->close();
?>

<div style="margin-left:250px; padding:40px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f4; min-height: 100vh;">

    <div style="background-color: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">

        <header style="border-bottom: 2px solid #007BFF; padding-bottom: 15px; margin-bottom: 25px;">
            <h1 style="color: #333; margin: 0;">Student Dashboard</h1>
        </header>

        <div style="display: flex; gap: 40px;">
            <!-- Personal Information -->
            <div style="flex: 1; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
                <h3 style="margin-top: 0; color: #555;">Your Details</h3>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></p>
                <p><strong>Student ID:</strong> <?php echo htmlspecialchars($student['student_id']); ?></p>
                <p><strong>Course:</strong> <?php echo htmlspecialchars($student['course']); ?></p>
                <p><strong>Department:</strong> <?php echo htmlspecialchars($student['department']); ?></p>
                <p><strong>Year Level:</strong> <?php echo htmlspecialchars($student['year_level']); ?></p>
            </div>

            <!-- Status and Prospectus Link -->
            <div style="flex: 1; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
                <h3 style="margin-top: 0; color: #555;">Your Status</h3>
                <p style="font-size: 2em; font-weight: bold; color: <?php echo ($student['status'] == 'Regular' ? '#28a745' : ($student['status'] == 'Irregular' ? '#ffc107' : '#007BFF')); ?>;">
                    <?php echo htmlspecialchars($student['status']); ?>
                </p>
                <a href="student_prospectus.php" style="display: inline-block; margin-top: 20px; padding: 12px 20px; background-color: #007BFF; color: white; border-radius: 4px; text-decoration: none;">
                    View My Prospectus
                </a>
            </div>
        </div>
    </div>
</div>

