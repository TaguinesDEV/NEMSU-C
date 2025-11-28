<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
include '../db.php';

if (isset($_POST['add'])) {
    $course_code = $_POST['course_code'];
    $subject_name = $_POST['subject_name'];
    $lec_hours = $_POST['lec_hours'];
    $lab_hours = $_POST['lab_hours'];
    $units = $_POST['units'];
    $semester = $_POST['semester'];
    $year_level = $_POST['year_level'];
    $prereq = $_POST['prerequisites'];
    $department = $_POST['department'];

    $stmt = $conn->prepare("INSERT INTO subjects (course_code, subject_name, lec_hours, lab_hours, units, semester, year_level, prerequisites, department) VALUES (?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssiiisiss", $course_code, $subject_name, $lec_hours, $lab_hours, $units, $semester, $year_level, $prereq, $department);
    if ($stmt->execute()) {
        header("Location: manage_subjects.php?status=success");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Subject</title>
<link rel="stylesheet" href="style.css">
<style>
/* ===== Glass Admin Form Styling ===== */
body {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    font-family: 'Poppins', sans-serif;
    padding: 40px;
    display: flex;
    justify-content: center;
    align-items: flex-start;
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
    background: rgba(255,255,255,0.08);
    padding: 25px 30px;
    border-radius: 20px;
    backdrop-filter: blur(12px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

.container h2 {
    color: #f8fafc;
    margin-bottom: 25px;
}
 .btn-secondary {
            margin-left:35%;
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
form {
    display: flex;
    flex-wrap: wrap;
    gap: 15px 5%;
}

form label {
    width: 100%;
    font-size: 0.95rem;
}

form input, form select {
    width: 90%;
    padding: 10px;
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,0.22);
    background: rgba(255,255,255,0.12);
    color: #e2e8f0;
    font-size: 0.95rem;
    box-sizing: border-box;
}

form input:focus, form select:focus {
    border-color: #6366f1;
    outline: none;
}

button[type="submit"] {
    margin-left: 75%;
    padding: 10px 25px;
    border: none;
    border-radius: 12px;
    background: #3eec69ff;
    color: #0c0c0cff;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

button[type="submit"]:hover {
    background: #3dec68ff;
}

</style>
</head>
<body>
<div class="container">
     <div class="page-header">
            <div>
                <h1>Add New Subject</h1>
               
            </div>
            <a href="manage_subjects.php" class="btn-secondary">Back to Subjects</a>
        </div>
   
    <form method="POST">
        <label>Course Code</label>
        <input type="text" name="course_code" required>

        <label>Subject Name</label>
        <input type="text" name="subject_name" required>

        <label>Lecture Hours</label>
        <input type="number" name="lec_hours" min="0" required>

        <label>Lab Hours</label>
        <input type="number" name="lab_hours" min="0" required>

        <label>Units</label>
        <input type="number" name="units" min="1" required>

        <label>Semester</label>
        <select name="semester" required>
            <option value="1st Sem">1st Sem</option>
            <option value="2nd Sem">2nd Sem</option>
        </select>

        <label>Year Level</label>
        <select name="year_level" required>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
        </select>

        <label>Prerequisites</label>
        <input type="text" name="prerequisites">

        <label>Department</label>
        <select name="department" required>
            <option value="CS">CS</option>
            <option value="IT">IT</option>
            <option value="CPE">CPE</option>
        </select>

        <button type="submit" name="add">Add Subject</button>
    </form>
</div>
</body>
</html>
