<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

include '../db.php';

$faculty_id = $_GET['id'] ?? 0;
$departments = ['CS', 'IT', 'CPE'];
$error = "";
$success = "";
$faculty = null;

// Fetch faculty info
if ($faculty_id) {
    $stmt = $conn->prepare("SELECT * FROM faculty WHERE id = ?");
    $stmt->bind_param("i", $faculty_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $faculty = $result->fetch_assoc();
    if (!$faculty) {
        header("Location: manage_faculty.php?status=not_found");
        exit();
    }
}

// Handle form submission
if (isset($_POST['update'])) {
    $username   = trim($_POST['username'] ?? '');
    $password   = $_POST['password'] ?? '';
    $department = $_POST['department'] ?? '';
    $role       = $_POST['role'] ?? '';

    if ($username && $department && $role) {
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE faculty SET username=?, department=?, role=?, password=? WHERE id=?");
            $stmt->bind_param("ssssi", $username, $department, $role, $hashed_password, $faculty_id);
        } else {
            $stmt = $conn->prepare("UPDATE faculty SET username=?, department=?, role=? WHERE id=?");
            $stmt->bind_param("sssi", $username, $department, $role, $faculty_id);
        }

        if ($stmt->execute()) {
            $success = "Faculty updated successfully!";
            // Refresh faculty info
            $faculty['username'] = $username;
            $faculty['department'] = $department;
            $faculty['role'] = $role;
        } else {
            $error = "Failed to update faculty: " . $conn->error;
        }
    } else {
        $error = "Fill in all required fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Faculty</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            font-family: 'Poppins', sans-serif;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            color: #e2e8f0;
        }
        .container {
            width: 100%;
            max-width: 500px;
            background: rgba(255,255,255,0.08);
            padding: 25px 30px;
            border-radius: 20px;
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #cbd5e1;
        }
        input[type="text"],
        input[type="password"],
        select {
            width: 100%;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            color: white;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
        }
        input:focus, select:focus {
            border-color: #4F46E5;
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.2);
        }
        option {
            background-color: #1e293b;
            color: white;
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #4F46E5;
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
            background: #4338ca;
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
        .error-msg, .success-msg {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }
        .error-msg { background: rgba(239,68,68,0.2); color:#fca5a5; }
        .success-msg { background: rgba(34,197,94,0.2); color:#6ee7b7; }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Faculty</h2>

    <?php if ($error): ?>
        <div class="error-msg"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success-msg"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($faculty['username']); ?>" required>
        </div>

        <div class="form-group">
            <label>Password (Leave blank to keep current)</label>
            <input type="password" name="password">
        </div>

        <div class="form-group">
            <label>Department</label>
            <select name="department" required>
                <option value="" disabled>Select Department</option>
                <?php foreach($departments as $dept): ?>
                    <option value="<?php echo $dept; ?>" <?php echo ($faculty['department']==$dept)?'selected':''; ?>>
                        <?php echo $dept; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Role</label>
            <select name="role" required>
                <option value="faculty" <?php echo ($faculty['role']=='faculty')?'selected':''; ?>>Faculty</option>
                <option value="admin" <?php echo ($faculty['role']=='admin')?'selected':''; ?>>Admin</option>
            </select>
        </div>

        <button type="submit" name="update" class="btn-submit">Update Faculty</button>
    </form>
    <a href="manage_faculty.php" class="back-link">&larr; Back to Faculty List</a>
</div>
</body>
</html>
<?php $conn->close(); ?>
