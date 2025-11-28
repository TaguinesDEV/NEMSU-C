<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../admin_login.php");
    exit();
}

include "../db.php";

// Sanitize inputs to prevent SQL errors/Injection
$dept     = isset($_GET['department']) ? $conn->real_escape_string($_GET['department']) : '';
$year     = isset($_GET['year_level']) ? $conn->real_escape_string($_GET['year_level']) : '';
$semester = isset($_GET['semester'])   ? $conn->real_escape_string($_GET['semester'])   : '';

// Build Query
$query = "SELECT * FROM subjects WHERE 1";
if ($dept !== '')     $query .= " AND department='$dept'";
if ($year !== '')     $query .= " AND year_level='$year'";
if ($semester !== '') $query .= " AND semester='$semester'";

$query .= " ORDER BY department, year_level, semester, course_code";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Subjects</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* --- Page Specific Styles --- */

        /* Header Layout */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        /* Filter Section */
        .filter-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 25px;
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        /* Form Inputs */
        select {
            padding: 10px 15px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: white;
            font-size: 0.95rem;
            outline: none;
            cursor: pointer;
            min-width: 150px;
        }
        select:focus { border-color: #4F46E5; }
        option { background-color: #1e293b; color: white; }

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

        .btn-primary {
            background: #4F46E5;
            color: white;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }
        .btn-primary:hover { background: #4338ca; transform: translateY(-2px); }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .btn-secondary:hover { background: rgba(255, 255, 255, 0.2); }

        /* Filter Button */
        .btn-filter {
            background: #0ea5e9; /* Sky Blue */
            color: white;
        }
        .btn-filter:hover { background: #0284c7; }

        /* Table Actions */
        .action-btn {
            padding: 2px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            text-decoration: none;
            margin-right: 5px;
        }
        .edit-btn { background: rgba(59, 246, 115, 0.15); color: #60a5fa; }
        .edit-btn:hover { background: rgba(59, 130, 246, 0.3); }
        
        .delete-btn { background: rgba(239, 68, 68, 0.15); color: #f87171; }
        .delete-btn:hover { background: rgba(239, 68, 68, 0.3); }

    </style>
</head>
<body>

<div class="container" style="max-width: 1100px;"> <!-- Wider container for the table -->
    
    <!-- Header -->
    <div class="page-header">
        <div>
            <h1>Manage Subjects</h1>
            <p>Prospectus & Curriculum Management</p>
        </div>
        <div>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            <a href="add_subject.php" class="btn btn-primary">+ Add New Subject</a>
        </div>
    </div>

    <!-- Filter Bar -->
    <form method="GET" class="filter-card">
        <span style="font-weight: 600; margin-right: 5px;">Filter By:</span>
        
        <select name="department">
            <option value="">All Departments</option>
            <option value="CS" <?= $dept=='CS'?'selected':'' ?>>Computer Science (CS)</option>
            <option value="IT" <?= $dept=='IT'?'selected':'' ?>>Information Tech (IT)</option>
            <option value="CPE" <?= $dept=='CPE'?'selected':'' ?>>Computer Eng (CPE)</option>
        </select>

        <select name="year_level">
            <option value="">All Year Levels</option>
            <option value="1" <?= $year=='1'?'selected':'' ?>>1st Year</option>
            <option value="2" <?= $year=='2'?'selected':'' ?>>2nd Year</option>
            <option value="3" <?= $year=='3'?'selected':'' ?>>3rd Year</option>
            <option value="4" <?= $year=='4'?'selected':'' ?>>4th Year</option>
        </select>

        <select name="semester">
            <option value="">All Semesters</option>
            <option value="1st Sem" <?= $semester=='1st Sem'?'selected':'' ?>>1st Semester</option>
            <option value="2nd Sem" <?= $semester=='2nd Sem'?'selected':'' ?>>2nd Semester</option>
        </select>

        <button type="submit" class="btn btn-filter">Apply Filters</button>
        
        <?php if($dept || $year || $semester): ?>
            <a href="manage_subjects.php" style="color: #94a3b8; font-size: 0.9rem; text-decoration: underline; margin-left: auto;">Clear Filters</a>
        <?php endif; ?>
    </form>

    <!-- Table -->
    <div class="glass-card" style="padding: 0; overflow: hidden;">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Subject Name</th>
                    <th>Units</th>
                    <th>Year</th>
                    <th>Sem</th>
                    <th>Dept</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td style="font-weight: 600; color: black;"><?= htmlspecialchars($row['course_code']) ?></td>
                        <td style="color: black;"><?= htmlspecialchars($row['subject_name']) ?></td>
                        <td style="text-align: center;"><?= $row['units'] ?></td>
                        <td style="text-align: center;"><?= $row['year_level'] ?></td>
                        <td><?= htmlspecialchars($row['semester']) ?></td>
                        <td>
                            <?php 
                                $dColor = '#94a3b8'; 
                                if($row['department'] == 'CS') $dColor = '#818cf8';
                                if($row['department'] == 'IT') $dColor = '#34d399';
                                if($row['department'] == 'CPE') $dColor = '#f472b6';
                            ?>
                            <span style="color: <?= $dColor ?>; font-weight: bold;">
                                <?= htmlspecialchars($row['department']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="edit_subject.php?id=<?= $row['id'] ?>" class="action-btn edit-btn">Edit</a>
                            <a href="delete_subject.php?id=<?= $row['id'] ?>" 
                               class="action-btn delete-btn" 
                               onclick="return confirm('Are you sure you want to delete <?= htmlspecialchars($row['course_code']) ?>?');">
                               Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 30px; color: #94a3b8;">
                            No subjects found matching your filters.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
<?php $conn->close(); ?>