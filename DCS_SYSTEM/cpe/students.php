<?php
session_start();

if (!isset($_SESSION['department'])) {
    header("Location: ../index.php");
    exit();
}

include "../db.php";
include "../header.php";
include "../sidebar/sidebar.php";

$dept = $_SESSION['department'];

// Handle search
$search = '';
if (isset($_GET['search']) && $_GET['search'] != '') {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM students WHERE department='$dept' AND (student_id LIKE '%$search%' OR first_name LIKE '%$search%' OR last_name LIKE '%$search%')";
} else {
    $sql = "SELECT * FROM students WHERE department='$dept'";
}

$students = $conn->query($sql);

// Handle edit form submission

if (isset($_POST['edit_student'])) {
    $id = intval($_POST['id']);
    $first_name = trim($_POST['first_name']);
    $middle_name = trim($_POST['middle_name']);
    $last_name = trim($_POST['last_name']);

    $stmt = $conn->prepare("UPDATE students SET first_name=?, middle_name=?, last_name=? WHERE id=? AND department=?");
    $stmt->bind_param("sssis", $first_name, $middle_name, $last_name, $id, $dept); // FIXED
    if ($stmt->execute()) {
        header("Location: students.php?success=updated");
        exit();
    } else {
        $edit_error = "Failed to update student: " . $conn->error;
    }
}

?>

<div style="margin-left:250px; padding:40px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f4; min-height: 100vh;">
    <div style="background-color: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
        <header style="border-bottom: 2px solid #007BFF; padding-bottom: 15px; margin-bottom: 25px;">
            <h1 style="color: #333; margin: 0;">Students (<?php echo htmlspecialchars($dept); ?>)</h1>
        </header>

        <!-- Action Bar -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 20px;">
            <form method="GET" style="display:flex; gap:10px; flex-grow: 1;">
                <input type="text" name="search" placeholder="Search student ID or name..."
                       value="<?php echo htmlspecialchars($search); ?>"
                       style="padding: 10px; flex: 1; border: 1px solid #ccc; border-radius: 4px;">
                <button type="submit" style="padding: 10px 20px; background-color: #007BFF; color: white; border: none; border-radius: 4px; cursor: pointer;">
                    Search
                </button>
                <a href="add_student.php" style="background:#28a745; color:white; padding:10px 15px; border-radius:4px; text-decoration:none; white-space: nowrap;">
                    + Add Student
                </a>
            </form>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div style="padding:10px; background:#d1fae5; color:#065f46; border-radius:6px; margin-bottom:15px;">Student updated successfully!</div>
        <?php endif; ?>

        <h3 style="color: #555;">Student List</h3>
        <table style="width:100%; border-collapse: collapse; margin-top: 15px;">
            <thead>
                <tr style="background-color: #007BFF; color: white; text-align: left;">
                    <th style="padding: 12px 15px; display: none;">ID</th>
                    <th style="padding: 12px 15px;">Student ID</th>
                    <th style="padding: 12px 15px;">Name</th>
                    <th style="padding: 12px 15px;">Course</th>
                    <th style="padding: 12px 15px;">Year</th>
                    <th style="padding: 12px 15px;">Action</th>
                    <th style="padding: 12px 15px;">Prospectus</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($students->num_rows > 0): ?>
                    <?php while ($row = $students->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid #eee; background-color: #fff;">
                            <td style="padding: 10px 15px; display: none;"><?php echo htmlspecialchars($row['id']); ?></td>
                            <td style="padding: 10px 15px;"><?php echo htmlspecialchars($row['student_id']); ?></td>
                            <td style="padding: 10px 15px;"><?php echo htmlspecialchars($row['first_name'] . ' ' . ($row['middle_name'] ? $row['middle_name'] . ' ' : '') . $row['last_name']); ?></td>
                            <td style="padding: 10px 15px;"><?php echo htmlspecialchars($row['course']); ?></td>
                            <td style="padding: 10px 15px;"><?php echo htmlspecialchars($row['year_level']); ?></td>
                            <td style="padding: 10px 15px;">
                                <a href="update_statuses.php?student_id=<?php echo htmlspecialchars($row['student_id']); ?>"
                                   style="background:#4F46E5;color:white;padding:8px 12px;border-radius:4px;text-decoration:none; display: inline-block; font-size: 14px;">
                                    Status
                                </a>
                                <button type="button"
                                        style="background:#f59e0b;color:white;padding:8px 12px;border-radius:4px;border:none; font-size:14px; cursor:pointer;"
                                        onclick="openEditModal('<?php echo $row['id']; ?>','<?php echo htmlspecialchars($row['first_name']); ?>','<?php echo htmlspecialchars($row['middle_name']); ?>','<?php echo htmlspecialchars($row['last_name']); ?>')">
                                    Edit Name
                                </button>
                            </td>
                            <td style="padding: 10px 15px;">
                                <a href="prospectus.php?student_id=<?php echo htmlspecialchars($row['student_id']); ?>"
                                   style="background:#4F46E5;color:white;padding:8px 12px;border-radius:4px;text-decoration:none; display: inline-block; font-size: 14px;">
                                    View Prospectus
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="padding: 20px; text-align: center; color: #666; background-color: #fff;">
                            No student records found in this department.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Student Modal -->
<div id="editModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); justify-content:center; align-items:center;">
    <div style="background:#fff; padding:20px; border-radius:8px; width:400px; position:relative;">
        <h2>Edit Student Name</h2>
        <form method="POST">
            <input type="hidden" name="id" id="edit_id">
            <div style="margin-bottom:15px;">
                <label>First Name</label>
                <input type="text" name="first_name" id="edit_first_name" required style="width:100%; padding:8px; border-radius:4px; border:1px solid #ccc;">
            </div>
            <div style="margin-bottom:15px;">
                <label>Middle Name</label>
                <input type="text" name="middle_name" id="edit_middle_name" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ccc;">
            </div>
            <div style="margin-bottom:15px;">
                <label>Last Name</label>
                <input type="text" name="last_name" id="edit_last_name" required style="width:100%; padding:8px; border-radius:4px; border:1px solid #ccc;">
            </div>
            <button type="submit" name="edit_student" style="background:#4F46E5;color:white;padding:10px 15px;border:none;border-radius:6px; cursor:pointer;">Save Changes</button>
            <button type="button" onclick="closeEditModal()" style="background:#ef4444;color:white;padding:10px 15px;border:none;border-radius:6px; cursor:pointer; margin-left:10px;">Cancel</button>
        </form>
    </div>
</div>

<script>
function openEditModal(id, first, middle, last) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_first_name').value = first;
    document.getElementById('edit_middle_name').value = middle;
    document.getElementById('edit_last_name').value = last;
    document.getElementById('editModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}
</script>
