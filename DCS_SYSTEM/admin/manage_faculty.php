<?php
session_start();

// FIX: Redirect to the login page (index.php), not back to this page, to avoid infinite loops.
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../admin_login.php");
    exit();
}

include "../db.php";

// Fetch all faculty members
$sql = "SELECT id, username, department, role FROM faculty ORDER BY department, username";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Faculty</title>
    <link rel="stylesheet" href="style.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Specific Styles for this page */
        
        /* Header Layout */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        /* Buttons */
        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-primary {
            background: #4F46E5; /* Indigo */
            color: white;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }
        .btn-primary:hover {
            background: #4338ca;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Table Action Buttons */
        .action-btn {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            text-decoration: none;
            margin-right: 5px;
        }
        
        .edit-btn {
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa; /* Light Blue */
        }
        .edit-btn:hover { background: rgba(59, 130, 246, 0.3); }

        .delete-btn {
            background: rgba(239, 68, 68, 0.15);
            color: #f87171; /* Light Red */
        }
        .delete-btn:hover { background: rgba(239, 68, 68, 0.3); }

        /* Role Badge */
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
            background: rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>

    <div class="container">
        
        <!-- Header Section -->
        <div class="page-header">
            <div>
                <h1>Manage Faculty</h1>
                <p>View, edit, or remove faculty members.</p>
            </div>
            <div>
                <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                <a href="add_faculty.php" class="btn btn-primary">+ Add New Faculty</a>
            </div>
        </div>

        <!-- Success Notification (displays if redirected from add_faculty.php) -->
        <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div style="background: rgba(34, 197, 94, 0.2); color: #4ade80; padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px solid rgba(34, 197, 94, 0.4);">
                ✅ Faculty member added successfully!
            </div>
        <?php endif; ?>

        <!-- Data Table -->
        <div class="glass-card" style="padding: 0; overflow: hidden;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Department</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td>
                                <span style="font-weight: 500; color: black;">
                                    <?php echo htmlspecialchars($row['username']); ?>
                                </span>
                            </td>
                            <td>
                                <!-- Simple badge logic for Department colors -->
                                <?php 
                                    $deptColor = '#94a3b8'; // Default Gray
                                    if($row['department'] == 'CS') $deptColor = '#818cf8'; // Indigo
                                    if($row['department'] == 'IT') $deptColor = '#34d399'; // Emerald
                                    if($row['department'] == 'CPE') $deptColor = '#f472b6'; // Pink
                                ?>
                                <span style="color: <?php echo $deptColor; ?>; font-weight:bold;">
                                    <?php echo htmlspecialchars($row['department']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge"><?php echo htmlspecialchars($row['role']); ?></span>
                            </td>
                            <td>
                                <a href="edit_faculty.php?id=<?php echo $row['id']; ?>" class="action-btn edit-btn">Edit</a>
                                <a href="delete_faculty.php?id=<?php echo $row['id']; ?>" 
                                   class="action-btn delete-btn" 
                                   onclick="return confirm('Are you sure you want to delete this user?');">
                                   Delete
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 20px;">No faculty members found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>
<?php $conn->close(); ?>