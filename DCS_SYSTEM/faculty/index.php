<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
                    <p>We're glad to see you again. Log in to access your account and continue where you left off!</p>
                    <div class="features">
                        <div class="feature">
                            <span class="feature-icon">📊</span>
                            <span>Grade Management</span>
                        </div>
                        <div class="feature">
                            <span class="feature-icon">👨‍🏫</span>
                            <span>Course Materials</span>
                        </div>
                        <div class="feature">
                            <span class="feature-icon">📚</span>
                            <span>Student Portal</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="right-side">
            <div class="login-card">
                <div class="card-header">
                    <div class="logo-section">
                        <div class="logo">
                             <img src="logo.png" alt="Logo" style="width:300px; position:absolute; top:20px; left:220px;margin-top:130px; justify:center">
                            <div class="logo-icon">🎓</div>
                            <div class="logo-text">
                                <span class="logo-title">NEMSU-CANTILAN</span>
                                <span class="logo-subtitle">Portal</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="form-header">
                        <h2>Sign In to Your Account</h2>
                        <p>Select your department and enter your credentials</p>
                    </div>
                    
                    <form class="login-form" action="login_process.php" method="POST">
    <div class="form-group">
                <label>Department</label>
                <div class="select-wrapper">
                    <select class="department-select" name="department" required>
                        <option value="">Choose your department</option>
                        <option value="CS">Computer Science</option>
                        <option value="IT">Information Technology</option>
                        <option value="CPE">Computer Engineering</option>
                    </select>
                    <div class="select-arrow">▼</div>
                </div>
            </div>
            
            <div class="form-group">
                <label>Instructor ID / Email</label>
                <div class="input-wrapper">
                    <input type="text" name="username" placeholder="Enter your instructor ID or email" required>
                    <span class="input-icon">👤</span>
                </div>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <input type="password" name="password" placeholder="Enter your password" required>
                    <span class="input-icon"></span>
                </div>
            </div>

            <button type="submit" class="login-btn">
                <span class="btn-text">Access Dashboard</span>
                <span class="btn-arrow">→</span>
            </button>
        </form>

                 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const departmentSelect = document.querySelector('.department-select');
            
            departmentSelect.addEventListener('change', function() {
                document.querySelectorAll('.demo-card').forEach(card => {
                    card.classList.remove('active');
                });
                
                if (this.value === 'cs') {
                    document.querySelector('.demo-card.cs').classList.add('active');
                } else if (this.value === 'it') {
                    document.querySelector('.demo-card.it').classList.add('active');
                } else if (this.value === 'cpe') {
                    document.querySelector('.demo-card.cpe').classList.add('active');
                }
            });

            // Add input focus effects
            document.querySelectorAll('input, select').forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focused');
                });
            });
        });
    </script>
</body>
</html>