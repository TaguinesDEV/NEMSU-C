<?php
session_start();
include "../db.php";
include "../header.php";
include "student_sidebar.php"; 

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch student info
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id=?");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div style='margin-left: 250px; padding: 20px;'>Student not found.</div>";
    exit();
}

$student = $result->fetch_assoc();
$dept = $student['department'];

// Fetch subjects & grades
$subjects = $conn->query("SELECT * FROM subjects WHERE department='$dept' ORDER BY year_level, semester");
$grades_result = $conn->query("SELECT subject_code, grade FROM grades WHERE student_id='$student_id'");
$grades = [];
while ($row = $grades_result->fetch_assoc()) {
    $grades[$row['subject_code']] = $row['grade'];
}

$current_year = '';
$current_semester = '';
$sem_lec_total = 0;
$sem_lab_total = 0;
$sem_units_total = 0;
$sem_grade_points_total = 0;
$sem_units_for_gpa = 0;
?>

<!-- CSS FOR PRINTING -->
<style>
    /* Screen-only styles */
    .print-header, .signature-section {
        display: none;
    }

    /* Print-only styles */
    @media print {
        /* Hide Sidebar, Buttons, and Website Navigation */
        .sidebar, .navbar, header, .no-print, #sidebar-wrapper {
            display: none !important;
        }

        /* Reset Main Container Margins */
        .main {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: white !important;
            box-shadow: none !important;
        }

        /* Show Print Header */
        .print-header {
            display: block;
            text-align: center; /* Centers everything including the image */
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        /* LOGO STYLING */
        .print-header img {
            width: 100px;       /* Adjust size here (e.g., 80px, 100px, 120px) */
            height: auto;       /* Keeps the logo proportion correct */
            margin-bottom: 10px; /* Space between logo and University Name */
        }
        
        /* Signature Section */
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            page-break-inside: avoid;
        }

        /* Table Styling */
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #000 !important; color: #000 !important; }
        @page { margin: 1cm; }
    }
</style>

<!-- ... (Rest of your PHP logic remains the same) ... -->

<div class="main" style="margin-left:250px; padding:40px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f4; min-height:100vh;">

    <!-- PRINT BUTTON -->
    <div style="text-align: right; margin-bottom: 20px;" class="no-print">
        <button onclick="window.print()" style="padding: 10px 20px; background-color: #007BFF; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">
            Print Prospectus
        </button>
    </div>

    <div style="background-color: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        
        <div class="print-header">
            <img src="logo.png" alt="University Logo"> 
            
            <h2 style="margin:0;">YOUR UNIVERSITY NAME</h2>
            <p style="margin:0;">Office of the Registrar</p>
            <h3 style="margin:10px 0 0 0;">Student Prospectus / Evaluation Form</h3>
        </div>
    <div style="background-color: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        <header style="border-bottom: 2px solid #007BFF; padding-bottom: 20px; margin-bottom: 20px;">
            <h2 style="color: #333; margin: 0;">My Prospectus</h2>
        </header>

        <section class="student-info" style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 30px; padding: 15px; background-color: #e9ecef; border-radius: 5px;">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></p>
            <p><strong>Student ID:</strong> <?php echo htmlspecialchars($student['student_id']); ?></p>
            <p><strong>Course:</strong> <?php echo htmlspecialchars($student['course']); ?></p>
            <p><strong>Status:</strong> <span style="color: <?php echo ($student['status'] == 'Regular' ? 'green' : ($student['status'] == 'Irregular' ? 'orange' : 'blue')); ?>; font-weight: bold;"><?php echo htmlspecialchars($student['status']); ?></span></p>
        </section>

        <h3>Academic Record</h3>
        <table style="width:100%; border-collapse: collapse; margin-top: 15px; background-color: #fff;">
            <thead>
                <tr style="background-color: #007BFF; color: white; text-align: left;">
                    <th style="padding: 12px 15px;">Course Code</th>
                    <th style="padding: 12px 15px;">Descriptive Title</th>
                    <th style="padding: 12px 15px;">Lec (hrs)</th>
                    <th style="padding: 12px 15px;">Lab (hrs)</th>
                    <th style="padding: 12px 15px;">Units</th>
                    <th style="padding: 12px 15px;">Pre-requisite(s)</th>
                    <th style="padding: 12px 15px;">Grade</th>
                    <th style="padding: 12px 15px;">Remarks</th>
                    <th style="padding: 12px 15px;">GPA</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($sub = $subjects->fetch_assoc()): ?>
                    <?php 
                    // Output semester totals before moving to next semester
                    if (($current_year != '' && $current_year != $sub['year_level']) || ($current_semester != '' && $current_semester != $sub['semester'])) {
                        $gpa = ($sem_units_for_gpa > 0) ? round($sem_grade_points_total / $sem_units_for_gpa, 2) : '—';
                        echo "<tr style='background-color: #e9ecef; font-weight: bold;'>";
                        echo "<td colspan='5' style='padding: 10px 15px; text-align: right;'>Semester Total / GPA:</td>";
                        echo "<td></td>";
                        echo "<td>—</td>";
                        echo "<td>—</td>";
                        echo "<td style='padding: 10px 15px;'>$gpa</td>";
                        echo "</tr>";
                        $sem_lec_total = $sem_lab_total = $sem_units_total = $sem_grade_points_total = $sem_units_for_gpa = 0;
                    }

                    if ($current_year != $sub['year_level'] || $current_semester != $sub['semester']) {
                        $current_year = $sub['year_level'];
                        $current_semester = $sub['semester'];
                        echo "<tr style='background-color: #f1f1f1;'><td colspan='9' style='padding: 15px; font-weight: bold; border-top: 2px solid #ddd; border-bottom: 1px solid #ddd;'>";
                        echo htmlspecialchars($current_year . ' - ' . $current_semester);
                        echo "</td></tr>";
                    }

                    $sem_lec_total += $sub['lec_hours'];
                    $sem_lab_total += $sub['lab_hours'];
                    $sem_units_total += $sub['units'];

                    $grade_display = isset($grades[$sub['course_code']]) ? $grades[$sub['course_code']] : null;

                    // Determine remark and grade points
                    if ($grade_display === null || $grade_display === '') {
                        $remark = '—';
                        $remark_style = "color:#6c757d;";
                    } elseif (strtoupper($grade_display) == 'INC' || strtoupper($grade_display) == 'DROP') {
                        $remark = strtoupper($grade_display);
                        $remark_style = "color:#ffc107; font-weight:bold;";
                    } else {
                        $grade_numeric = floatval(str_replace(',', '.', $grade_display));
                        if ($grade_numeric >= 1.0 && $grade_numeric <= 3.0) {
                            $remark = 'PASS';
                            $remark_style = "color:#28a745; font-weight:bold;";
                        } elseif ($grade_numeric >= 3.1 && $grade_numeric <= 5.0) {
                            $remark = 'FAIL';
                            $remark_style = "color:#dc3545; font-weight:bold;";
                        } else {
                            $remark = 'INVALID';
                            $remark_style = "color:#ffc107; font-weight:bold;";
                        }
                        $sem_grade_points_total += $grade_numeric * $sub['units'];
                        $sem_units_for_gpa += $sub['units'];
                    }
                    ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 10px 15px;"><?php echo htmlspecialchars($sub['course_code']); ?></td>
                        <td style="padding: 10px 15px;"><?php echo htmlspecialchars($sub['subject_name']); ?></td>
                        <td style="padding: 10px 15px;"><?php echo htmlspecialchars($sub['lec_hours']); ?></td>
                        <td style="padding: 10px 15px;"><?php echo htmlspecialchars($sub['lab_hours']); ?></td>
                        <td style="padding: 10px 15px;"><?php echo htmlspecialchars($sub['units']); ?></td>
                        <td style="padding: 10px 15px;"><?php echo htmlspecialchars($sub['prerequisites']); ?></td>
                        <td style="padding: 10px 15px;"><?php echo ($grade_display !== null ? htmlspecialchars($grade_display) : '—'); ?></td>
                        <td style="padding: 10px 15px;"><span style="<?php echo $remark_style; ?>"><?php echo $remark; ?></span></td>
                        <td></td>
                    </tr>
                <?php endwhile; ?>

                <?php 
                // Output last semester GPA
                if ($current_semester != '') {
                    $gpa = ($sem_units_for_gpa > 0) ? round($sem_grade_points_total / $sem_units_for_gpa, 2) : '—';
                    echo "<tr style='background-color: #e9ecef; font-weight: bold; border-top: 2px solid #007BFF;'>";
                    echo "<td colspan='5' style='padding: 10px 15px; text-align: right;'>Semester Total / GPA:</td>";
                    echo "<td></td>";
                    echo "<td>—</td>";
                    echo "<td>—</td>";
                    echo "<td style='padding: 10px 15px;'>$gpa</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
