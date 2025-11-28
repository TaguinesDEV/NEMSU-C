<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

include '../db.php';

$error = "";
$success = "";

// Form submission: Add new faculty with assigned subjects
if (isset($_POST['add'])) {
    $username   = trim($_POST['username'] ?? '');
    $password   = $_POST['password'] ?? '';
    $department = $_POST['department'] ?? '';
    $subjects   = $_POST['subjects'] ?? []; // array

    // Validate
    if ($username && $password && $department && count($subjects) >= 1 && count($subjects) <= 4) {
        // Ensure username is unique
        $stmt = $conn->prepare("SELECT id FROM faculty WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "Username already exists.";
        } else {
            // Proceed registration
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO faculty (username, password, department) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed_password, $department);
            if ($stmt->execute()) {
                $faculty_id = $stmt->insert_id;
                // Assign selected subjects (max 4)
                $subjects = array_slice($subjects, 0, 4);
                $sub_stmt = $conn->prepare("INSERT INTO faculty_subjects (faculty_id, subject_id) VALUES (?, ?)");
                foreach ($subjects as $subject_id) {
                    $subject_id = intval($subject_id); // basic safety
                    $sub_stmt->bind_param("ii", $faculty_id, $subject_id);
                    $sub_stmt->execute();
                }
                $success = "Faculty added successfully!";
            } else {
                $error = "Failed to add faculty: " . $conn->error;
            }
        }
        $stmt->close();
    } else {
        $error = "Fill in all required fields and select 1-4 subjects.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Faculty</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #cbd5e1; /* Light gray text */
        }

        input[type="text"],
        input[type="password"],
        select {
            width: 100%;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.05); /* Very subtle transparent white */
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            color: white;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
        }

        input:focus, select:focus {
            border-color: #4F46E5; /* Indigo accent on focus */
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.2);
        }

        option {
            background-color: #1e293b; /* Dark background for dropdown list */
            color: white;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #4F46E5; /* Indigo Main Color */
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background: #4338ca; /* Darker indigo */
            transform: translateY(-2px);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .back-link:hover {
            color: white;
            text-decoration: underline;
        }

        .error-msg {
            background: rgba(239, 68, 68, 0.2); /* Red transparent background */
            border: 1px solid rgba(239, 68, 68, 0.5);
            color: #fca5a5;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {color:#cbd5e1;font-weight:500;}
        .error-msg, .success-msg {background:rgba(239,68,68,0.2);color:#fca5a5;padding:12px;border-radius:8px;margin-bottom: 20px;}
        .success-msg {background:rgba(34,197,94,0.2);color:#6ee7b7;}
    </style>
</head>
<body>
<div class="container" style="max-width: 500px;">
    <div class="glass-card">
        <h2 style="text-align: center; margin-bottom: 25px;">Add New Faculty</h2>
        
        <?php if (!empty($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="success-msg"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" id="addFacultyForm" autocomplete="off">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required>
            </div>
            <div class="form-group">
                <label>Department</label>
                <select name="department" id="department-select" required>
                    <option value="" disabled selected>Select Department</option>
                    <option value="CS">Computer Science (CS)</option>
                    <option value="IT">Information Technology (IT)</option>
                    <option value="CPE">Computer Engineering (CPE)</option>
                </select>
            </div>
            <div class="form-group" id="subjects-container">
                <!-- Subjects checkboxes appear here -->
            </div>
            <button type="submit" name="add" class="btn-submit">Add Faculty</button>
        </form>
        <a href="manage_faculty.php" class="back-link">&larr; Back to Faculty List</a>
    </div>
</div>
<script>
// Load subjects when department changes
document.getElementById('department-select').addEventListener('change', function() {
    let dept = this.value;
    let container = document.getElementById('subjects-container');
    if (!dept) { container.innerHTML = ""; return; }
    fetch('fetch_subjects.php?department=' + encodeURIComponent(dept))
        .then(res => res.text())
        .then(html => { container.innerHTML = html; attachSubjectCheckboxLimit(); });
});

// Limit selection to 4
function attachSubjectCheckboxLimit() {
    let cbs = document.querySelectorAll('input[name="subjects[]"]');
    cbs.forEach(cb => cb.addEventListener('change', function() {
        let checked = document.querySelectorAll('input[name="subjects[]"]:checked');
        if (checked.length > 4) {
            this.checked = false;
            alert('Maximum of 4 subjects can be selected.');
        }
    }));
}
</script>
</body>
</html>