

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
                    <div class="serial-number">ID: 000001</div>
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
                    
                    <form action="admin_login_process.php" method="POST">

            <div class="form-group">
                <label>IAdmin Username</label>
                <div class="input-wrapper">
                    <input type="text" name="username" placeholder="Enter Valid Admin Account" required>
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
            <a href="http://localhost/DCS_SYSTEM/faculty/">Back to Faculty Login</a>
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