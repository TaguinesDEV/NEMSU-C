<?php
session_start();

include "../db.php";
include "../header.php";
include "../sidebar/sidebar.php";

if (!isset($_SESSION['department'])) {
    header("Location: ../index.php");
    exit();
}

$dept = $_SESSION['department'];
$message = '';
$messageClass = '';

if (isset($_POST['submit'])) {
    // 1. Collect Data
    $student_id = $_POST['student_id'];
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name = $_POST['last_name'];
    $suffix = $_POST['suffix'];
    $department = $dept; 
    $year_level = $_POST['year_level'];
    $course = $_POST['course'];
    $email = $_POST['email'];
    $status = $_POST['status']; 

    // --- CHECK 1: IS STUDENT ID ALREADY TAKEN? ---
    $check_id = $conn->prepare("SELECT student_id FROM students WHERE student_id = ?");
    $check_id->bind_param("s", $student_id);
    $check_id->execute();
    $check_id->store_result();

    if ($check_id->num_rows > 0) {
        // Error: ID exists
        $message = "Error: Student ID <b>$student_id</b> is already registered.";
        $messageClass = "error";
        $check_id->close();
    } else {
        $check_id->close();

        // --- CHECK 2: DOES THIS NAME ALREADY EXIST? ---
        // We check First Name + Last Name in the database
        $check_name = $conn->prepare("SELECT student_id FROM students WHERE first_name = ? AND last_name = ?");
        $check_name->bind_param("ss", $first_name, $last_name);
        $check_name->execute();
        $check_name->store_result();

        if ($check_name->num_rows > 0) {
            // Error: Name exists
            $message = "Error: Student <b>$first_name $last_name</b> is already in the database.";
            $messageClass = "error";
            $check_name->close();
        } else {
            $check_name->close();

            // --- NO DUPLICATES FOUND: PROCEED TO SAVE ---
            $stmt = $conn->prepare("
                INSERT INTO students 
                (student_id, first_name, middle_name, last_name, suffix, department, year_level, course, email, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param(
                "ssssssssss",
                $student_id,
                $first_name,
                $middle_name,
                $last_name,
                $suffix,
                $department,
                $year_level,
                $course,
                $email,
                $status
            );

            if ($stmt->execute()) {
                $message = "Student added successfully!";
                $messageClass = "success";
            } else {
                $message = "Database Error: " . $stmt->error;
                $messageClass = "error";
            }
            $stmt->close();
        }
    }
}
?>

<!-- START OF REDESIGNED HTML/CSS -->
<div style="margin-left:250px; padding:40px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f4;">

    <div style="background-color: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); max-width: 600px; margin: auto;">
        
        <h2 style="color: #333; border-bottom: 2px solid #007BFF; padding-bottom: 10px;">Enroll Student</h2>
        
        <!-- Message Display Area -->
        <?php if ($message): ?>
            <div style="padding: 15px; margin-bottom: 20px; border-radius: 5px; background-color: <?php echo ($messageClass == 'success' ? '#d4edda' : '#f8d7da'); ?>; color: <?php echo ($messageClass == 'success' ? '#155724' : '#721c24'); ?>; border: 1px solid <?php echo ($messageClass == 'success' ? '#c3e6cb' : '#f5c6cb'); ?>;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            
            <div style="margin-bottom: 15px;">
                <label for="student_id" style="display: block; margin-bottom: 5px; font-weight: bold;">Student ID:</label>
                <input type="text" id="student_id" name="student_id" placeholder="e.g., 2024-0001" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" value="<?php echo isset($_POST['student_id']) ? htmlspecialchars($_POST['student_id']) : ''; ?>">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="first_name" style="display: block; margin-bottom: 5px; font-weight: bold;">First Name:</label>
                <input type="text" id="first_name" name="first_name" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="middle_name" style="display: block; margin-bottom: 5px; font-weight: bold;">Middle Name (Optional):</label>
                <input type="text" id="middle_name" name="middle_name" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" value="<?php echo isset($_POST['middle_name']) ? htmlspecialchars($_POST['middle_name']) : ''; ?>">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="last_name" style="display: block; margin-bottom: 5px; font-weight: bold;">Last Name:</label>
                <input type="text" id="last_name" name="last_name" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>">
            </div>
            
             <div style="margin-bottom: 15px;">
                <label for="suffix" style="display: block; margin-bottom: 5px; font-weight: bold;">Suffix (Optional):</label>
                <input type="text" id="suffix" name="suffix" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" value="<?php echo isset($_POST['suffix']) ? htmlspecialchars($_POST['suffix']) : ''; ?>">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="course" style="display: block; margin-bottom: 5px; font-weight: bold;">Course:</label>
                <select id="course" name="course" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background-color: white;">
                    <option value="Computer Science">Information Technology</option>
                    <!-- You can add other courses here if needed -->
                 </select>
        </div>

            <div style="margin-bottom: 15px;">
                <label for="year_level" style="display: block; margin-bottom: 5px; font-weight: bold;">Year Level:</label>
                 <select id="year_level" name="year_level" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background-color: white;">
                    <option value="">Select Year Level</option>
                    <option value="1st Year">1st Year</option>
                    <option value="2nd Year">2nd Year</option>
                    <option value="3rd Year">3rd Year</option>
                    <option value="4th Year">4th Year</option>
                 </select>
            </div>
            
            <div style="margin-bottom: 15px;">
                <label for="status" style="display: block; margin-bottom: 5px; font-weight: bold;">Student Status:</label>
                 <select id="status" name="status" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background-color: white;">
                    <option value="New Student">New Student</option>
                    <option value="Regular">Regular</option>
                    <option value="Irregular">Irregular</option>
                    <option value="Transferee">Transferee</option>
                    <option value="Old Student">Old Student</option>
                 </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="email" style="display: block; margin-bottom: 5px; font-weight: bold;">Email:</label>
                <input type="email" id="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Department (Auto-Assigned):</label>
                <p style="padding: 10px; background-color: #e9ecef; border-radius: 4px; margin-top:0;"><?php echo htmlspecialchars($dept); ?></p>
            </div>

            <button type="submit" name="submit" style="background-color: #007BFF; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px;">
                Add Student
            </button>
        </form>
    </div>
</div>