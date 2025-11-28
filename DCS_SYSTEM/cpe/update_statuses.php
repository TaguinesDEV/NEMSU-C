<?php
session_start();
include "../db.php";

// Restrict access to authorized department users
if (!isset($_SESSION['department'])) {
    header("Location: ../index.php");
    exit();
}

$dept = $_SESSION['department'];
$log_messages = [];

$log_messages[] = "--- Starting Status Update for Department: " . htmlspecialchars($dept) . " ---";

// 1. Get all students in the department
$students_query = $conn->query("SELECT student_id, first_name, last_name FROM students WHERE department='$dept'");

if ($students_query) {
    $students_count = $students_query->num_rows;
    $log_messages[] = "Found $students_count students to process.";

    if ($students_count > 0) {
        while ($student = $students_query->fetch_assoc()) {
            $student_id = $student['student_id'];
            $student_name = htmlspecialchars($student['first_name'] . ' ' . $student['last_name']);
            
            $log_messages[] = "Processing student: $student_id ($student_name)";

            // 2. Get existing grades for the student
            $stmt_grades = $conn->prepare("SELECT grade FROM grades WHERE student_id=?");
            $stmt_grades->bind_param("s", $student_id);
            $stmt_grades->execute();
            $grades_result = $stmt_grades->get_result();
            
            $is_irregular = false;
            $reason = "";
            $grade_count = 0;

            // 3. Check grades for Failures, Drops, or INC
            while ($row = $grades_result->fetch_assoc()) {
                $grade_val = $row['grade'];
                $grade_count++;

                // Check for text-based non-passing remarks
                if ($grade_val === 'DROP' || $grade_val === 'FAIL' || $grade_val === 'INC' || $grade_val === 'nW' || $grade_val === 'UD') {
                    $is_irregular = true;
                    $reason = "Found grade: $grade_val";
                    break; // Found a bad grade, stop checking
                }

                // Check for numeric failing grades (Assuming > 3.0 is a fail, e.g., 5.0)
                if (is_numeric($grade_val)) {
                    if (floatval($grade_val) > 3.0) {
                        $is_irregular = true;
                        $reason = "Found failing grade: $grade_val";
                        break; 
                    }
                }
            }
            $stmt_grades->close();

            // 4. Determine Status
            $new_status = 'Regular'; // Default to Regular (even for new students with 0 grades)
            
            if ($is_irregular) {
                $new_status = 'Irregular';
                $log_messages[] = "-> Status set to Irregular ($reason).";
            } else {
                if ($grade_count === 0) {
                    $log_messages[] = "-> Status set to Regular (New Student / No grades yet).";
                } else {
                    $log_messages[] = "-> Status set to Regular (All existing grades are passing).";
                }
            }

            // 5. Update the student record in the database
            $update_stmt = $conn->prepare("UPDATE students SET status=? WHERE student_id=?");
            $update_stmt->bind_param("ss", $new_status, $student_id);
            $update_stmt->execute();
            $update_stmt->close();
        }
    }
} else {
    $log_messages[] = "Database Error: " . $conn->error;
}

$log_messages[] = "--- Status Update Complete ---";

include "../header.php";
include "../sidebar/sidebar.php";
?>

<!-- DISPLAY RESULTS -->
<div style="margin-left:250px; padding:40px; font-family: monospace; background-color: #f4f4f4;">
    <div style="background-color: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
        <h1 style="color: #333;">Student Status Update Utility</h1>
        <p>Run by Faculty: <?php echo htmlspecialchars(isset($_SESSION['username']) ? $_SESSION['username'] : 'User'); ?></p>
        
        <div style="background-color: #e9ecef; padding: 20px; border-radius: 5px; max-height: 500px; overflow-y: auto;">
            <p><strong>Log Output:</strong></p>
            <?php foreach ($log_messages as $log): ?>
                <p style="margin: 0; padding: 2px 0; font-size: 0.8em; border-bottom: 1px solid #ddd;"><?php echo $log; ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</div>