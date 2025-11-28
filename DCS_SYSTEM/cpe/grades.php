<?php
session_start();

if (!isset($_SESSION['department'])) {
    header("Location: ../index.php"); // go up one folder
    exit();
}

// Include database, header, sidebar
include "../db.php";               // db.php is in DCS_SYSTEM/
include "../header.php";           // header.php is in DCS_SYSTEM/
include "../sidebar/sidebar.php";  // sidebar.php is in DCS_SYSTEM/sidebar/

// Only show students from the faculty's department
$dept = $_SESSION['department'];
$faculty_id = $_SESSION['faculty_id'];

// Handle search
$search = '';
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
}

$sql = "SELECT * FROM students WHERE department='$dept'";
if($search !== '') {
    $sql .= " AND (student_id LIKE '%$search%' OR first_name LIKE '%$search%' OR last_name LIKE '%$search%')";
}
$students = $conn->query($sql);
?>

<!-- START OF REDESIGNED HTML/CSS -->
<div class="main" style="margin-left: 250px; padding: 40px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f4; min-height: 100vh;">
    
    <div class="dashboard-container" style="background-color: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">

        <div class="dept-header" style="margin-bottom: 25px; border-bottom: 2px solid #007BFF; padding-bottom: 15px;">
            <h1 style="color: #333; margin: 0;">Grades Management</h1>
            <p style="color: #666; margin-top: 5px;">Faculty: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> | Department: <strong><?php echo htmlspecialchars($dept); ?></strong></p>
        </div>

        <!-- Search and Add Student Button (Added a link to your add student page) -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 20px;">
             <form method="GET" style="display:flex; gap:10px; flex-grow: 1;">
                <input type="text" name="search" placeholder="Search student by ID, first name, or last name..." 
                       value="<?php echo htmlspecialchars($search); ?>" 
                       style="padding: 10px; flex: 1; border: 1px solid #ccc; border-radius: 4px;">
                <button type="submit" style="padding: 10px 20px; background-color: #007BFF; color: white; border: none; border-radius: 4px; cursor: pointer;">
                    Search
                </button>
            </form>
        </div>

        <!-- Student List Table -->
        <table style="width:100%; border-collapse: collapse; margin-top: 15px;">
            <thead>
                <tr style="background-color: #007BFF; color: white; text-align: left;">
                    <th style="padding: 12px 15px;">Student ID</th>
                    <th style="padding: 12px 15px;">Full Name</th>
                    <th style="padding: 12px 15px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($students->num_rows > 0): ?>
                    <?php while ($student = $students->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid #ddd; background-color: #fff;">
                        <td style="padding: 10px 15px;"><?php echo htmlspecialchars($student['student_id']); ?></td>
                        <td style="padding: 10px 15px;"><?php echo htmlspecialchars($student['first_name'].' '.$student['last_name']); ?></td>
                        <td style="padding: 10px 15px;">
                            <a href="add_grade.php?student_id=<?php echo htmlspecialchars($student['student_id']); ?>" 
                               style="background:#4F46E5;color:white;padding:8px 12px;border-radius:4px;text-decoration:none; display: inline-block; font-size: 14px;">
                                Add/Edit Grades
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr style="background-color: #fff;">
                        <td colspan="3" style="padding: 20px; text-align: center; color: #666;">
                            No students found in your department <?php if($search): ?>(for search term: "<?php echo htmlspecialchars($search); ?>")<?php endif; ?>.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <!-- End Student List Table -->

    </div>
</div>
<!-- END OF REDESIGNED HTML/CSS -->
