<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['department']) || !isset($_SESSION['faculty_id'])) {
    header("Location: ../index.php");
    exit();
}

include "../db.php";
include "../header.php";
include "../sidebar/sidebar.php";

$dept = $_SESSION['department'];
$faculty_id = $_SESSION['faculty_id']; // You need the faculty ID to check assignments
$message = '';
$messageClass = '';
$error_messages = []; 

if (!isset($_GET['student_id'])) {
    header("Location: grades.php"); // Redirect to your student list
    exit();
}

$student_id = $_GET['student_id'];

// ---------------------------------------------------------
// STEP 1: GET THE "ALLOW LIST" (Subjects assigned to this faculty)
// ---------------------------------------------------------
$assigned_codes = [];
// We assume your table is 'faculty_subjects' linking 'faculty_id' to 'subject_id'
// We join with 'subjects' to get the 'course_code' because your grades logic uses course codes.
$stm_assigned = $conn->prepare("
    SELECT s.course_code 
    FROM faculty_subjects fs 
    JOIN subjects s ON fs.subject_id = s.id 
    WHERE fs.faculty_id = ?
");
$stm_assigned->bind_param("i", $faculty_id);
$stm_assigned->execute();
$res_assigned = $stm_assigned->get_result();
while ($row = $res_assigned->fetch_assoc()) {
    $assigned_codes[] = $row['course_code'];
}
$stm_assigned->close();
// ---------------------------------------------------------

// Fetch Student Details
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id=? AND department=?");
$stmt->bind_param("ss", $student_id, $dept);
$stmt->execute();
$student_result = $stmt->get_result();

if ($student_result->num_rows === 0) {
    echo "<div style='margin-left:260px; margin-top:50px; color:red;'>Student not found in your department.</div>";
    exit();
} 
$student = $student_result->fetch_assoc();
$stmt->close();

function getRemarksFromGrade($grade) {
    if ($grade >= 1.0 && $grade <= 3.0) return "PASS";
    if ($grade >= 3.1 && $grade <= 5.0) return "FAIL";
    return "INVALID";
}

// ---------------------------------------------------------
// STEP 2: HANDLE SAVING (With Security Check)
// ---------------------------------------------------------
if (isset($_POST['save_grades']) && isset($student)) {
    $grades_to_save = $_POST['grades'];
    $updates_count = 0;
    
    foreach ($grades_to_save as $subject_code => $grade_value) {
        
        // SECURITY CHECK: Is this subject in the Allow List?
        if (!in_array($subject_code, $assigned_codes)) {
            // If not assigned, skip silently or log error.
            // This prevents "Inspect Element" hacks.
            continue; 
        }

        if ($grade_value !== '') {
            
            // Validation
            $valid_grades = ['0','1.0','1.25','1.5','1.75','2.0','2.25','2.5','2.75','3.0','3.25','3.5','3.75','4.0','5.0','INC','DROP'];
            if (!in_array($grade_value, $valid_grades)) {
                $error_messages[] = "Subject <b>$subject_code</b>: Invalid grade format.";
                continue; 
            }

            // Prerequisite Logic (Kept from your code)
            $stmt_pre = $conn->prepare("SELECT prerequisites FROM subjects WHERE course_code=? LIMIT 1");
            $stmt_pre->bind_param("s", $subject_code);
            $stmt_pre->execute();
            $sub_data = $stmt_pre->get_result();
            
            if (!$sub_data) { $stmt_pre->close(); continue; }
            $sub_row = $sub_data->fetch_assoc();
            $stmt_pre->close();
            $prereq = isset($sub_row['prerequisites']) ? trim($sub_row['prerequisites']) : '';

            $prereq_failed = false; 
            if ($prereq !== "" && $prereq !== null) {
                // Check DB for prereq grade
                $stmt_chk = $conn->prepare("SELECT grade FROM grades WHERE student_id=? AND subject_code=? LIMIT 1");
                $stmt_chk->bind_param("ss", $student_id, $prereq);
                $stmt_chk->execute();
                $pre_res = $stmt_chk->get_result();
                $pre_grade_row = $pre_res->fetch_assoc();
                $stmt_chk->close();

                if (!$pre_grade_row) {
                    $error_messages[] = "Subject <b>$subject_code</b>: Prerequisite <b>$prereq</b> not taken.";
                    $prereq_failed = true;
                } else {
                    $pre_db_grade = $pre_grade_row['grade'];
                    if (is_numeric($pre_db_grade) && getRemarksFromGrade(floatval($pre_db_grade)) === "FAIL") {
                        $error_messages[] = "Subject <b>$subject_code</b>: Prerequisite <b>$prereq</b> FAILED.";
                        $prereq_failed = true;
                    }
                }
            }

            if ($prereq_failed) continue; 

            // Save Grade
            $stmt_grade = $conn->prepare("REPLACE INTO grades (student_id, subject_code, grade) VALUES (?, ?, ?)");
            $stmt_grade->bind_param("sss", $student_id, $subject_code, $grade_value);
            
            if ($stmt_grade->execute()) {
                $updates_count++;
            } else {
                $error_messages[] = "Database error saving $subject_code: " . $stmt_grade->error;
            }
            $stmt_grade->close();
        }
    } 

    if ($updates_count > 0) {
        $message = "Successfully saved $updates_count grade(s).";
        $messageClass = "success";
    }
    if (!empty($error_messages)) {
        if ($message !== '') $message .= "<br>";
        $message .= "<strong>Errors:</strong><br>" . implode("<br>", $error_messages);
        $messageClass = $updates_count > 0 ? "warning" : "error";
    }
}

// 3. Fetch All Subjects (To display the full curriculum)
$subjects_sql = "SELECT * FROM subjects WHERE department=? ORDER BY year_level, semester, course_code";
$stmt_subs = $conn->prepare($subjects_sql);
$subjects_result = false;
if ($stmt_subs) {
    $stmt_subs->bind_param("s", $dept);
    $stmt_subs->execute();
    $subjects_result = $stmt_subs->get_result();
    $stmt_subs->close();
}

// 4. Fetch Existing Grades
$existing_grades = [];
$existing_grades_result = $conn->prepare("SELECT subject_code, grade FROM grades WHERE student_id=?");
if ($existing_grades_result) {
    $existing_grades_result->bind_param("s", $student_id);
    $existing_grades_result->execute();
    $res = $existing_grades_result->get_result();
    while ($row = $res->fetch_assoc()) {
        $existing_grades[$row['subject_code']] = $row['grade'];
    }
    $existing_grades_result->close();
}
?>

<!-- START OF HTML -->
<div style="margin-left:250px; padding:40px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f4; min-height: 100vh;">
    <div style="background-color: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
        <header style="border-bottom: 2px solid #007BFF; padding-bottom: 15px; margin-bottom: 25px;">
            <h1 style="color: #333; margin: 0;">Add/Edit Grades</h1>
            <p style="color:#666; font-size:14px;">You can only edit grades for subjects assigned to you.</p>
        </header>

        <?php if ($message): 
             $bg = '#d4edda'; $color = '#155724'; $border = '#c3e6cb';
             if ($messageClass === 'error') { $bg = '#f8d7da'; $color = '#721c24'; $border = '#f5c6cb'; }
             elseif ($messageClass === 'warning') { $bg = '#fff3cd'; $color = '#856404'; $border = '#ffeeba'; }
        ?>
            <div style="padding: 15px; margin-bottom: 20px; border-radius: 5px; background-color: <?php echo $bg; ?>; color: <?php echo $color; ?>; border: 1px solid <?php echo $border; ?>;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <section class="student-info" style="margin-bottom: 20px; padding: 15px; background-color: #e9ecef; border-radius: 5px;">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></p>
            <p><strong>Student ID:</strong> <?php echo htmlspecialchars($student['student_id']); ?></p>
            <p><strong>Course:</strong> <?php echo htmlspecialchars($student['course']); ?></p>
        </section>

        <form method="POST">
            <input type="hidden" name="student_id" value="<?php echo htmlspecialchars($student_id); ?>">
            <table style="width:100%; border-collapse: collapse; margin-top: 15px;">
                <thead>
                    <tr style="background-color: #007BFF; color: white; text-align: left;">
                        <th style="padding: 12px 15px;">Course Code</th>
                        <th style="padding: 12px 15px;">Title</th>
                        <th style="padding: 12px 15px;">Pre-req</th>
                        <th style="padding: 12px 15px;">Units</th>
                        <th style="padding: 12px 15px;">Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $current_semester_display = '';
                    if ($subjects_result && $subjects_result->num_rows > 0):
                        while ($subject = $subjects_result->fetch_assoc()): 
                            $course_code = $subject['course_code']; 
                            $current_grade = $existing_grades[$course_code] ?? '';
                            
                            // ---------------------------------------------------------
                            // STEP 3: VISUAL CHECK (Is this subject assigned?)
                            // ---------------------------------------------------------
                            $is_assigned = in_array($course_code, $assigned_codes);

                            $semester_key = $subject['year_level'] . $subject['semester'];
                            if ($current_semester_display != $semester_key) {
                                $current_semester_display = $semester_key;
                                echo "<tr style='background-color: #f1f1f1;'><td colspan='5' style='padding: 10px 15px; font-weight: bold; border-top: 2px solid #ddd;'>";
                                echo htmlspecialchars($subject['year_level'] . ' - ' . $subject['semester']);
                                echo "</td></tr>";
                            }
                    ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 10px 15px;"><?php echo htmlspecialchars($course_code); ?></td>
                        <td style="padding: 10px 15px;"><?php echo htmlspecialchars($subject['subject_name'] ?? $subject['subject_title']); ?></td>
                        <td style="padding: 10px 15px;"><?php echo htmlspecialchars($subject['prerequisites']); ?></td>
                        <td style="padding: 10px 15px;"><?php echo htmlspecialchars($subject['units']); ?></td>
                        <td style="padding: 10px 15px;">
                            
                            <?php if ($is_assigned): ?>
                                <!-- ALLOW EDITING: Show Dropdown -->
                                <select name="grades[<?php echo htmlspecialchars($course_code); ?>]" 
                                    style="width: 100px; padding: 8px; border: 1px solid #007BFF; border-radius: 4px; background-color: #fff;">
                                    <option value="">--</option>
                                    <?php
                                    $options = ['0','1.0','1.25','1.5','1.75','2.0','2.25','2.5','2.75','3.0','3.25','3.5','3.75','4.0','5.0','INC','DROP'];
                                    foreach ($options as $opt) {
                                        $selected = ($current_grade == $opt) ? 'selected' : '';
                                        echo "<option value='$opt' $selected>$opt</option>";
                                    }
                                    ?>
                                </select>
                            <?php else: ?>
                                <!-- READ ONLY: Show Text -->
                                <span style="color: #666; font-style: italic;">
                                    <?php echo $current_grade ? htmlspecialchars($current_grade) : '--'; ?>
                                </span>
                            <?php endif; ?>

                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                        echo "<tr><td colspan='5' style='padding:15px;'>No subjects found.</td></tr>";
                    endif;
                    ?>
                </tbody>
            </table>
            
            <div style="margin-top: 30px; text-align: right;">
                <a href="grades.php" style="padding: 10px 20px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none; margin-right: 10px;">Cancel</a>
                <?php if (!empty($assigned_codes)): ?>
                    <button type="submit" name="save_grades" style="padding: 10px 20px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">Save Grades</button>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>