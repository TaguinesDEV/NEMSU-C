<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

include '../db.php';

if (!isset($_GET['id'])) { header("Location: manage_subjects.php"); exit(); }
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM subjects WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$subject = $stmt->get_result()->fetch_assoc();

if (!$subject) { header("Location: manage_subjects.php"); exit(); }

if (isset($_POST['update'])) {
    $course_code = $_POST['course_code'];
    $subject_name = $_POST['subject_name'];
    $lec_hours = $_POST['lec_hours'];
    $lab_hours = $_POST['lab_hours'];
    $units = $_POST['units'];
    $semester = $_POST['semester'];
    $year_level = $_POST['year_level'];
    $prereq = $_POST['prerequisites'];
    $department = $_POST['department'];

    $stmt = $conn->prepare("UPDATE subjects 
        SET course_code=?, subject_name=?, lec_hours=?, lab_hours=?, units=?, semester=?, year_level=?, prerequisites=?, department=? 
        WHERE id=?");
    $stmt->bind_param("ssiiisissi", $course_code, $subject_name, $lec_hours, $lab_hours, $units, $semester, $year_level, $prereq, $department, $id);

    if ($stmt->execute()) {
        header("Location: manage_subjects.php?status=updated");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Subject</title>

<style>
body {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    min-height: 100vh;
    padding: 25px;
    margin: 0;
    font-family: "Poppins", sans-serif;
    color: #e2e8f0;
}
 .page-header {
            display: flex;
          
            align-items: center;
            margin-bottom: 25px;
        }
.container {
    width: 100%;
    max-width: 900px;
    margin: auto;
    background: rgba(255, 255, 255, 0.08);
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
    backdrop-filter: blur(10px);
}
 .btn-secondary {
            margin-left:57%;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: 0.3s;
            border: none;
            cursor: pointer;
            background: rgba(39, 66, 218, 0.9);
            color: #ffffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .btn-secondary:hover { background: rgba(255, 255, 255, 0.2); }

        .btn-filter {
            background: #4F46E5; /* Indigo */
            color: white;
        }
        .btn-filter:hover { background: #4338ca; }
h2 {
    margin-bottom: 18px;
    font-size: 1.8rem;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
}

.full-width {
    grid-column: span 2;
}

label {
    font-size: 0.9rem;
    margin-bottom: 4px;
    display: block;
}

input, select {
    width: 90%;                /* Make all inputs/selects same width */
    padding: 10px;             /* Uniform padding */
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,0.22);
    background: rgba(255,255,255,0.12);
    color: #e2e8f0;
    font-size: 0.95rem;
    display: block;
    margin-top: 4px;
    box-sizing: border-box;    /* Ensures width includes padding */
}

input:focus, select:focus {
    border-color: #6366f1;
    outline: none;
}


/* Button Container for right alignment */
.button-container {
    display: flex;
    margin-left:77%;
    margin-top: 15px;
}

button {
    padding: 10px 25px;
    background: #38f357ff;
    border: none;
    color: #0e0d0dff;
    border-radius: 10px;
    font-size: 1rem;
    cursor: pointer;
}

button:hover {
     background: rgba(24, 219, 67, 0.2); 
}

.back-link {
    display: inline-block;
    margin-top: 12px;
    color: #93c5fd;
    text-decoration: none;
}

.back-link:hover {
    text-decoration: underline;
}

@media (max-width: 700px) {
    .form-grid {
        grid-template-columns: 1fr;
    }

    .button-container {
        justify-content: center; /* Center button on small screens */
    }
}
</style>

</head>
<body>

<div class="container">
    <div class="page-header">
            <div>
                <h1>Edit Subject</h1>
               
            </div>
            <a href="manage_subjects.php" class="btn-secondary"> Back to Subjects</a>

        </div>
   

    <form method="POST">
        <div class="form-grid">

            <div>
                <label>Course Code</label>
                <input type="text" name="course_code" value="<?= $subject['course_code'] ?>" required>
            </div>

            <div>
                <label>Subject Name</label>
                <input type="text" name="subject_name" value="<?= $subject['subject_name'] ?>" required>
            </div>

            <div>
                <label>Lecture Hours</label>
                <input type="number" name="lec_hours" min="0" value="<?= $subject['lec_hours'] ?>" required>
            </div>

            <div>
                <label>Lab Hours</label>
                <input type="number" name="lab_hours" min="0" value="<?= $subject['lab_hours'] ?>" required>
            </div>

            <div>
                <label>Units</label>
                <input type="number" name="units" min="1" value="<?= $subject['units'] ?>" required>
            </div>

            <div>
                <label>Semester</label>
                <select name="semester" required>
                    <option <?= $subject['semester']=='1st Sem'?'selected':'' ?>>1st Sem</option>
                    <option <?= $subject['semester']=='2nd Sem'?'selected':'' ?>>2nd Sem</option>
                </select>
            </div>

            <div>
                <label>Year Level</label>
                <select name="year_level" required>
                    <option <?= $subject['year_level']==1?'selected':'' ?>>1</option>
                    <option <?= $subject['year_level']==2?'selected':'' ?>>2</option>
                    <option <?= $subject['year_level']==3?'selected':'' ?>>3</option>
                    <option <?= $subject['year_level']==4?'selected':'' ?>>4</option>
                </select>
            </div>

            <div>
                <label>Department</label>
                <select name="department" required>
                    <option <?= $subject['department']=='CS'?'selected':'' ?>>CS</option>
                    <option <?= $subject['department']=='IT'?'selected':'' ?>>IT</option>
                    <option <?= $subject['department']=='CPE'?'selected':'' ?>>CPE</option>
                </select>
            </div>

            <div class="full-width">
                <label>Prerequisites</label>
                <input type="text" name="prerequisites" value="<?= $subject['prerequisites'] ?>">
            </div>

        </div>

        <div class="button-container">
            <button type="submit" name="update">Update Subject</button>
        </div>
    </form>
</div>

</body>
</html>
