<?php
// File: fetch_subjects.php
include '../db.php';
$department = $_GET['department'] ?? '';
if (!$department) exit;
$stmt = $conn->prepare("SELECT id, subject_name FROM subjects WHERE department = ? ORDER BY subject_name");
$stmt->bind_param("s", $department);
$stmt->execute();
$result = $stmt->get_result();
$subjects = [];
while ($row = $result->fetch_assoc()) $subjects[] = $row;
if (count($subjects) > 0) {
    echo "<label>Select up to 4 subjects for this faculty:</label><br>";
    foreach ($subjects as $subj) {
        echo '<label><input type="checkbox" name="subjects[]" value="' . intval($subj['id']) . '"> ' .
            htmlspecialchars($subj['subject_name']) . '</label><br>';
    }
} else {
    echo "<div style='color:#fca5a5'>No subjects found for this department!</div>";
}
?>