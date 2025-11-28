<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../manage_faculty.php");
    exit();
}
include "../db.php";

$faculty_id = $_GET['id'] ?? 0;

if ($faculty_id) {
    $sql = "DELETE FROM faculty WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $faculty_id);

    if ($stmt->execute()) {
        header("Location: manage_faculty.php?status=success_delete");
    } else {
        header("Location: manage_faculty.php?status=error&message=DeleteFailed");
    }
    $stmt->close();
} else {
    header("Location: manage_faculty.php?status=error&message=NoID");
}

$conn->close();
exit();
?>
