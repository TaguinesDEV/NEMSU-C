<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
header("Location: ../index.php");
exit();
}
include '../db.php';


if (!isset($_GET['id'])) { header("Location: manage_subjects.php"); exit(); }
$id = $_GET['id'];


$stmt = $conn->prepare("DELETE FROM subjects WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
header("Location: manage_subjects.php?status=deleted");
exit();
?>