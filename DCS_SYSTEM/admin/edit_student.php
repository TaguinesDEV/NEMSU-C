<?php
session_start();
include "../db.php";

$student_id = $_GET['student_id'] ?? null;

if (!$student_id) {
    echo "<div class='container'><div class='glass-card'>No student ID provided.</div></div>";
    exit();
}

// Fetch student info
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id=?");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='container'><div class='glass-card'>Student not found.</div></div>";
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

<!DOCTYPE html>
<html>
<head>
<title>Student Prospectus</title>

<style>
/* ===== Global Background ===== */
body {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    min-height: 100vh;
    margin: 0;
    padding: 40px 20px;
    font-family: "Poppins", sans-serif;
    color: #e2e8f0;
    display: flex;
    justify-content: center;
}

/* ===== Main Container ===== */
.container {
    width: 100%;
    max-width: 1100px;
    background: rgba(255, 255, 255, 0.08);
    padding: 35px;
    border-radius: 22px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.35);
    backdrop-filter: blur(14px);
    animation: fadeIn 0.7s ease-in-out;
}

/* Fade animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(25px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Header */
 .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

.back-link {
    color: #9db4ff;
    text-decoration: none;
    font-size: 0.95rem;
}

.back-link:hover {
    text-decoration: underline;
}

/* Glass Card */
.glass-card {
    background: rgba(255, 255, 255, 0.12);
    padding: 25px;
    border-radius: 18px;
    border: 1px solid rgba(255, 255, 255, 0.18);
    margin-top: 20px;
}

/* Student Info Grid */
.student-info {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin-bottom: 30px;
    padding: 18px;
    background: rgba(255, 255, 255, 0.10);
    border-radius: 12px;
}

/* Tables */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 14px;
    overflow: hidden;
    backdrop-filter: blur(6px);
}

thead tr {
    background: rgba(79, 70, 229, 0.8);
    color: white;
}

thead th {
    padding: 14px;
    font-weight: 600;
}

tbody tr {
    transition: 0.2s;
}

tbody tr:hover {
    background: rgba(255, 255, 255, 0.06);
}

td {
    padding: 13px;
    font-size: 14px;
    color: #e2e8f0;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.sem-row {
    background: rgba(255, 255, 255, 0.12);
    font-weight: 600;
    color: #cbd5e1;
}

.sem-total {
    background: rgba(255, 255, 255, 0.18);
    font-weight: bold;
}

.pass {
    color: #22c55e;
    font-weight: bold;
}

.fail {
    color: #ef4444;
    font-weight: bold;
}

.inc {
    color: #facc15;
    font-weight: bold;
}
/* Buttons */
        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: 0.3s;
            display: inline-block;
            border: none;
            cursor: pointer;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .btn-secondary:hover { background: rgba(255, 255, 255, 0.2); }

        .btn-filter {
            background: #4F46E5; /* Indigo */
            color: white;
        }
        .btn-filter:hover { background: #4338ca; }

</style>
</head>

<body>
<div class="container" style="max-width: 1200px;">
        
     
    <div class="page-header">
            <div>
             <h1>
                <?php echo htmlspecialchars($student['first_name']); ?> Prospectus
             </h1>
            </div>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>




    <!-- Student Info -->
    <div class="glass-card student-info">
        <p><strong>Name:</strong> 
            <?php echo htmlspecialchars($student['first_name'] . " " . $student['last_name']); ?>
        </p>
        <p><strong>Student ID:</strong> <?php echo htmlspecialchars($student['student_id']); ?></p>
        <p><strong>Course:</strong> <?php echo htmlspecialchars($student['course']); ?></p>
        <p><strong>Status:</strong>
            <span style="color: 
                <?php echo ($student['status'] == 'Regular' ? '#22c55e' : ($student['status'] == 'Irregular' ? '#facc15' : '#60a5fa')); ?>;">
                <?php echo htmlspecialchars($student['status']); ?>
            </span>
        </p>
    </div>

    <!-- Academic Table -->
    <div class="glass-card">
        <h2>Academic Record</h2>

        <table>
            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Descriptive Title</th>
                    <th>Lec</th>
                    <th>Lab</th>
                    <th>Units</th>
                    <th>Pre-req</th>
                    <th>Grade</th>
                    <th>Remarks</th>
                </tr>
            </thead>

            <tbody>
            <?php
            while ($sub = $subjects->fetch_assoc()):
                
                // Handle new semester header
                if ($current_year != $sub['year_level'] || $current_semester != $sub['semester']) {
                    $current_year = $sub['year_level'];
                    $current_semester = $sub['semester'];

                    echo "<tr class='sem-row'><td colspan='8'>";
                    echo htmlspecialchars($current_year . ' - ' . $current_semester);
                    echo "</td></tr>";
                }

                // Grade + remarks
                $grade = $grades[$sub['course_code']] ?? null;

                if ($grade === null) {
                    $remark = "—";
                    $class = "";
                } elseif (strtoupper($grade) == "INC" || strtoupper($grade) == "DROP") {
                    $remark = strtoupper($grade);
                    $class = "inc";
                } else {
                    $g = floatval($grade);
                    if ($g <= 3.0) {
                        $remark = "PASS";
                        $class = "pass";
                    } else {
                        $remark = "FAIL";
                        $class = "fail";
                    }
                }
            ?>

            <tr>
                <td><?php echo htmlspecialchars($sub['course_code']); ?></td>
                <td><?php echo htmlspecialchars($sub['subject_name']); ?></td>
                <td><?php echo $sub['lec_hours']; ?></td>
                <td><?php echo $sub['lab_hours']; ?></td>
                <td><?php echo $sub['units']; ?></td>
                <td><?php echo htmlspecialchars($sub['prerequisites']); ?></td>
                <td><?php echo $grade ?? "—"; ?></td>
                <td><span class="<?php echo $class; ?>"><?php echo $remark; ?></span></td>
            </tr>

            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
