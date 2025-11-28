<?php
session_start();
include "../db.php"; // Correct path to go up one folder

$message = '';

if (isset($_POST['login'])) {
    // PHP is now expecting 'student_id' because we changed the input name in the form
    $student_id = trim($_POST['student_id']); 

    if (empty($student_id)) {
        $message = "Please enter your Student ID.";
    } else {
        $stmt = $conn->prepare("SELECT student_id, first_name, last_name FROM students WHERE student_id = ?");
        $stmt->bind_param("s", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $student = $result->fetch_assoc();
            $_SESSION['student_id'] = $student['student_id'];
            $_SESSION['student_name'] = $student['first_name'] . ' ' . $student['last_name'];
            header("Location: student_dashboard.php");
            exit();
        } else {
            $message = "Invalid Student ID. Please check the ID provided.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <!-- Assuming your custom style.css is located in the parent directory -->
    <link rel="stylesheet" href="../style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Add specific styles for the message div within this HTML file */
        .login-card .message {
            padding: 12px; 
            margin-bottom: 20px; 
            border-radius: 4px; 
            color: #721c24; /* Dark red text for error */
            background-color: #f8d7da; /* Light red background */
            border: 1px solid #f5c6cb;
            display: <?php echo ($message ? 'block' : 'none'); ?>; /* Show only if message exists */
        }
    </style>
</head>
<body>
    <div class="background-animation">
        <div class="floating-shape shape-1"></div>
        <div class="floating-shape shape-2"></div>
        <div class="floating-shape shape-3"></div>
    </div>

    <div class="container">
        <div class="left-side">
            <div class="glass-card">
                <div class="illustration-container">
                    <div class="illustration">
                         <!-- SVG content omitted for brevity but should be included from your original HTML -->
                         <svg viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#6366f1" />
                                    <stop offset="100%" stop-color="#8b5cf6" />
                                </linearGradient>
                                <linearGradient id="grad2" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#818cf8" />
                                    <stop offset="100%" stop-color="#a78bfa" />
                                </linearGradient>
                            </defs>
                            <circle cx="200" cy="200" r="180" fill="url(#grad1)" opacity="0.15"/>
                            <circle cx="200" cy="120" r="60" fill="url(#grad2)" opacity="0.3"/>
                            <rect x="140" y="180" width="120" height="140" rx="12" fill="url(#grad2)" opacity="0.4"/>
                            <circle cx="170" cy="220" r="18" fill="#ffffff"/>
                            <circle cx="230" cy="220" r="18" fill="#ffffff"/>
                            <path d="M160 280 C180 300, 220 300, 240 280" stroke="#ffffff" stroke-width="6" fill="none" stroke-linecap="round"/>
                            <path d="M120 180 L140 160 L260 160 L280 180" fill="url(#grad2)" opacity="0.5"/>
                            <!-- Academic elements -->
                            <rect x="80" y="240" width="35" height="45" rx="4" fill="url(#grad1)" opacity="0.6"/>
                            <rect x="285" y="240" width="35" height="45" rx="4" fill="url(#grad1)" opacity="0.6"/>
                            <!-- Decorative dots -->
                            <circle cx="100" cy="100" r="4" fill="#ffffff" opacity="0.4"/>
                            <circle cx="300" cy="300" r="4" fill="#ffffff" opacity="0.4"/>
                            <circle cx="320" cy="120" r="3" fill="#ffffff" opacity="0.3"/>
                        </svg>
                    </div>
                </div>
                <div class="welcome-content">
                    <div class="badge">ACADEMIC PORTAL</div>
                    <h1>WELCOME BACK!</h1>
                    <p>We're glad to see you again. Log in to access your account and view your academic prospectus!</p>
                    <div class="features">
                        <div class="feature">
                            <span class="feature-icon">📊</span>
                            <span>View Grades</span>
                        </div>
                        <div class="feature">
                            <span class="feature-icon">📚</span>
                            <span>Check Status</span>
                        </div>
                         <div class="feature">
                            <span class="feature-icon">🎓</span>
                            <span>Student Portal</span>
                        </div>
                    </div>
                    <div class="serial-number">NEMSU-CANTILAN</div>
                </div>
            </div>
        </div>
        
        <div class="right-side">
            <div class="login-card">
                <div class="card-header">
                    <div class="logo-section">
                        <div class="logo">
                            <div class="logo-icon">🎓</div>
                            <div class="logo-text">
                                <span class="logo-title">NEMSU-CANTILAN</span>
                                <span class="logo-subtitle">Student Portal</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="form-header">
                        <h2>Sign In to Your Account</h2>
                        <p>Enter your student ID to access your dashboard.</p>
                    </div>
                    
                    <!-- Display Error Message using the PHP variable -->
                    <?php if ($message): ?>
                        
                        <div class="message"><?php echo htmlspecialchars($message); ?></div>
                    <?php endif; ?>
                    
                    <!-- CORRECTED: Form action targets this file, input name is correct -->
                    <form class="login-form" action="student_login.php" method="POST">
            
                        <div class="form-group">
                            <label>STUDENT ID</label>
                            <div class="input-wrapper">
                                <!-- CORRECTED: name attribute is now 'student_id' -->
                                <input type="text" name="student_id" placeholder="Enter your student ID" required>
                                <span class="input-icon">👤</span>
                            </div>
                        </div>

                        <button type="submit" name="login" class="login-btn">
                            <span class="btn-text">Access Dashboard</span>
                            <span class="btn-arrow">→</span>
                        </button>
                    </form>
                 </div>
            </div>
        </div>
    </div>

    <!-- The provided JS is for a faculty login demo, not needed for this simplified form -->
    <script>
        // Add input focus effects (simplified from your JS snippet)
        document.querySelectorAll('input, select').forEach(input => {
            input.addEventListener('focus', function() {
                // Check if parentElement exists before adding class
                if (this.parentElement) this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                 if (this.parentElement) this.parentElement.classList.remove('focused');
            });
        });
    </script>
</body>
</html>

