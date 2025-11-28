<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

include "../db.php";

// Pagination settings
$limit = 10; // students per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Filters
$department = $_GET['department'] ?? '';
$year_level = $_GET['year_level'] ?? '';
$status = $_GET['status'] ?? '';

// Build query with filters
$where = [];
$params = [];
$types = '';

if ($department) {
    $where[] = 'department=?';
    $params[] = $department;
    $types .= 's';
}
if ($year_level) {
    $where[] = 'year_level=?';
    $params[] = $year_level;
    $types .= 's';
}
if ($status) {
    $where[] = 'status=?';
    $params[] = $status;
    $types .= 's';
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Count Total for Pagination
$countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM students $whereSQL");
if ($where) $countStmt->bind_param($types, ...$params);
$countStmt->execute();
$total = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($total / $limit);

// Fetch students
$sql = "SELECT * FROM students $whereSQL ORDER BY department, last_name LIMIT $start, $limit";
$stmt = $conn->prepare($sql);
if ($where) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students List</title>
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

        /* Filter Card */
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

        /* Inputs & Selects */
        select, input[type="text"] {
            padding: 10px 15px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: white;
            font-size: 0.95rem;
            outline: none;
            min-width: 150px;
        }
        select:focus, input:focus { border-color: #4F46E5; }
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

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .btn-secondary:hover { background: rgba(255, 255, 255, 0.2); }

        .btn-filter {
            background: #4F46E5; /* Indigo */
            color: white;
        }
        .btn-filter:hover { background: #4338ca; }

        /* Status Badges */
        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        /* Table Action Button */
        .view-btn {
            background: rgba(59, 130, 246, 0.15); /* Blue Tint */
            color: #60a5fa;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.3s;
        }
        .view-btn:hover { background: rgba(59, 130, 246, 0.3); }

        /* Pagination */
        .pagination {
            margin-top: 25px;
            display: flex;
            justify-content: center;
            gap: 5px;
        }
        .page-link {
            padding: 8px 14px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: 0.3s;
        }
        .page-link:hover { background: rgba(255, 255, 255, 0.15); }
        .page-link.active {
            background: #4F46E5;
            border-color: #4F46E5;
            color: white;
        }

    </style>
</head>
<body>
    <div class="container" style="max-width: 1200px;">
        
        <!-- Header -->
        <div class="page-header">
            <div>
                <h1>Students List</h1>
                <p>Manage student records and statuses.</p>
            </div>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        <!-- Filters -->
        <form method="GET" class="filter-card">
            <span style="font-weight: 600; margin-right: 10px;">Filters:</span>
            
            <select name="department">
                <option value="">All Departments</option>
                <option value="CS" <?= $department=='CS'?'selected':'' ?>>Computer Science</option>
                <option value="IT" <?= $department=='IT'?'selected':'' ?>>Information Tech</option>
                <option value="CPE" <?= $department=='CPE'?'selected':'' ?>>Computer Eng</option>
            </select>

            <input type="text" name="year_level" placeholder="Year Level (e.g. 1)" value="<?= htmlspecialchars($year_level) ?>" style="width: 100px;">

            <select name="status">
                <option value="">All Status</option>
                <option value="New Student" <?= $status=='New Student'?'selected':'' ?>>New Student</option>
                <option value="Regular" <?= $status=='Regular'?'selected':'' ?>>Regular</option>
                <option value="Irregular" <?= $status=='Irregular'?'selected':'' ?>>Irregular</option>
                <option value="Transferee" <?= $status=='Transferee'?'selected':'' ?>>Transferee</option>
                <option value="Old Student" <?= $status=='Old Student'?'selected':'' ?>>Old Student</option>
            </select>

            <button type="submit" class="btn btn-filter">Apply Filters</button>

            <?php if($department || $year_level || $status): ?>
                <a href="students_list.php" style="color: #94a3b8; font-size: 0.9rem; text-decoration: underline; margin-left: auto;">Clear Filters</a>
            <?php endif; ?>
        </form>

        <!-- Table -->
        <div class="glass-card" style="padding: 0; overflow: hidden;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Dept</th>
                        <th>Year</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $row['id'] ?></td>
                        <td style="font-weight: 500; color: #0d0d0eff;"><?= htmlspecialchars($row['student_id']) ?></td>
                        <td style="color: #080808ff;">
                            <?= htmlspecialchars($row['last_name'] . ', ' . $row['first_name'] .
                            (!empty($row['middle_name']) ? ' '.$row['middle_name'] : '') .
                            (!empty($row['suffix']) ? ' '.$row['suffix'] : '')) ?>
                        </td>
                        <td>
                             <!-- Dept Color Logic -->
                             <?php 
                                $dColor = '#94a3b8'; 
                                if($row['department'] == 'CS') $dColor = '#818cf8';
                                if($row['department'] == 'IT') $dColor = '#34d399';
                                if($row['department'] == 'CPE') $dColor = '#f472b6';
                            ?>
                            <span style="color: <?= $dColor ?>; font-weight: bold;"><?= htmlspecialchars($row['department']) ?></span>
                        </td>
                        <td style="text-align:center;"><?= htmlspecialchars($row['year_level']) ?></td>
                        <td>
                            <!-- Status Badge Logic -->
                            <?php
                                $stat = $row['status'];
                                $bg = 'rgba(255, 255, 255, 0.1)'; // Default Gray
                                $col = '#e2e8f0';

                                if($stat === 'Regular') { $bg = 'rgba(34, 197, 94, 0.2)'; $col = '#4ade80'; } // Green
                                elseif($stat === 'Irregular') { $bg = 'rgba(251, 191, 36, 0.2)'; $col = '#fbbf24'; } // Orange
                                elseif($stat === 'New Student') { $bg = 'rgba(59, 130, 246, 0.2)'; $col = '#60a5fa'; } // Blue
                            ?>
                            <span class="status-badge" style="background: <?= $bg ?>; color: <?= $col ?>;">
                                <?= htmlspecialchars($stat) ?>
                            </span>
                        </td>
                        <td>
                            <a href="edit_student.php?student_id=<?php echo $row['student_id']; ?>" class="view-btn">View Prospectus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 30px; color: #94a3b8;">
                            No students found matching criteria.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($totalPages > 1): ?>
        <div class="pagination">
            
            <?php if($page > 1): ?>
                <a href="?page=<?= $page-1 ?>&department=<?= $department ?>&year_level=<?= $year_level ?>&status=<?= $status ?>" class="page-link">Prev</a>
            <?php endif; ?>

            <?php for($i=1; $i<=$totalPages; $i++): ?>
                <a href="?page=<?= $i ?>&department=<?= $department ?>&year_level=<?= $year_level ?>&status=<?= $status ?>" 
                   class="page-link <?= $i==$page?'active':'' ?>">
                   <?= $i ?>
                </a>
            <?php endfor; ?>

            <?php if($page < $totalPages): ?>
                <a href="?page=<?= $page+1 ?>&department=<?= $department ?>&year_level=<?= $year_level ?>&status=<?= $status ?>" class="page-link">Next</a>
            <?php endif; ?>
            
        </div>
        <?php endif; ?>

    </div>
</body>
</html>
<?php $conn->close(); ?>