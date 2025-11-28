<?php
session_start();
if ($_SESSION['department'] !== "IT") { header("Location: index.php"); exit(); }

include "../header.php";
include "../sidebar/sidebar.php";
include "../db.php"; 

// 1. Stats Queries
$sql = "SELECT COUNT(*) AS total FROM students WHERE department = 'IT'";
$cs_students = $conn->query($sql)->fetch_assoc()['total'];

$sql = "SELECT COUNT(*) AS total FROM subjects WHERE department = 'IT'";
$active_courses = $conn->query($sql)->fetch_assoc()['total'];

$faculty_alerts = 0; 

// 2. Get the Latest Announcement
$announcement_msg = "No new announcements.";
$announcement_date = "";
$sql_anno = "SELECT * FROM announcements ORDER BY id DESC LIMIT 1";
$result_anno = $conn->query($sql_anno);

if ($result_anno->num_rows > 0) {
    $row_anno = $result_anno->fetch_assoc();
    $announcement_msg = htmlspecialchars($row_anno['message']);
    $announcement_date = date("F j, Y, g:i a", strtotime($row_anno['created_at']));
}
?>

<style>
body{
    background-color:#29292cff;
}
/* Existing Styles */
.dashboard-container { margin-left: 250px; padding: 30px; font-family: "Inter", sans-serif; }
.dept-header { background: linear-gradient(135deg, #fffdfdff, #fcfcfcff); color: black; padding: 25px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); margin-bottom: 30px; }
.stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
.stats-card { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(53, 51, 51, 0.08); transition: 0.3s; }
.stats-card:hover { transform: translateY(-4px); }
.stats-title { font-size: 14px; color: #666; }
.stats-value { font-size: 32px; font-weight: 700; margin-top: 10px; }
.quick-actions { margin-top: 40px; }
.action-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 20px; }
.action-btn { background: #eaeafaff; color: black; padding: 18px; border-radius: 12px; text-align: center; text-decoration: none; font-weight: 500; box-shadow: 0 5px 15px rgba(79,70,229,0.2); cursor: pointer;}

/* NEW: Modal Styles for the Announcement */
.modal {
    display: none; /* Hidden by default */
    position: fixed; 
    z-index: 1000; 
    left: 0;
    top: 0;
    width: 100%; 
    height: 100%; 
    overflow: auto; 
    background-color: rgba(0,0,0,0.5); 
    backdrop-filter: blur(4px);
}

.modal-content {
    background-color: #fefefe;
    margin: 15% auto; 
    padding: 25px;
    border-radius: 15px;
    border: 1px solid #888;
    width: 50%; 
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    text-align: center;
}

.close-btn {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}
.close-btn:hover { color: black; }
.anno-date { color: #888; font-size: 0.9em; margin-bottom: 15px; display:block; }
.anno-text { font-size: 1.2em; color: #333; line-height: 1.6; }
</style>

<div class="dashboard-container">

    <div class="dept-header">
        <h1>Information Technology Dashboard</h1>
        <p>Welcome back, <?php echo $_SESSION['username']; ?>!</p>
    </div>

    <div class="stats-grid">
        <div class="stats-card">
            <div class="stats-title">Total Students</div>
            <div class="stats-value"><?php echo $cs_students ?> </div>
        </div>
        <div class="stats-card">
            <div class="stats-title">Active Courses</div>
            <div class="stats-value"><?php echo $active_courses ?> </div>
        </div>
        <div class="stats-card">
            <div class="stats-title">Faculty Alerts</div>
            <div class="stats-value"><?php echo $faculty_alerts ?></div>
        </div>
    </div>

    <div class="quick-actions">
        <h2 style="color: white;" >Quick Actions</h2>
        <div class="action-grid">
            <a href="students.php" class="action-btn">Manage Students</a>
            <!-- Changed href to javascript void to trigger modal -->
            <a href="javascript:void(0)" class="action-btn" onclick="openModal()">Announcement</a>
            <a href="#" class="action-btn">View Schedule</a>
        </div>
    </div>

</div>

<!-- The Modal Logic -->
<div id="annoModal" class="modal">
  <div class="modal-content">
    <span class="close-btn" onclick="closeModal()">&times;</span>
    <h2 style="color: #4F46E5;">Admin Announcement</h2>
    <span class="anno-date"><?php echo $announcement_date; ?></span>
    <hr style="margin: 10px 0; border: 0; border-top: 1px solid #eee;">
    <p class="anno-text"><?php echo $announcement_msg; ?></p>
  </div>
</div>

<script>
// Javascript to handle opening and closing the modal
var modal = document.getElementById("annoModal");

function openModal() {
  modal.style.display = "block";
}

function closeModal() {
  modal.style.display = "none";
}

// Close if user clicks outside the box
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>