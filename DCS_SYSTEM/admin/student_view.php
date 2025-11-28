<?php
session_start();
if (!isset($_SESSION['admin'])) {
header("Location: ../index.php");
exit();
}


include '../.php';


$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Profile</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Student Profile</h2>
<p><b>Name:</b> <?= $student['first_name'].' '.$student['middle_name'].' '.$student['last_name'].' '.$student['suffix'] ?></p>
<p><b>Department:</b> <?= $student['department'] ?></p>
<p><b>Year Level:</b> <?= $student['year_level'] ?></p>


<a href="edit_student.php?id=<?= $student['id'] ?>">Edit</a>
<a href="students_list.php">Back</a>
</div>
</body>
</html>