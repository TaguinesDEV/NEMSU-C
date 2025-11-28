/* LOGIN */
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const messageDiv = document.getElementById('message');
    
    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const instructorType = document.getElementById('instructor-type').value;
        const username = document.getElementById('username').value;
        const password = document.getElementById('password').value;
        
        // Clear previous messages
        messageDiv.textContent = '';
        messageDiv.className = 'message';
        messageDiv.style.display = 'none';
        
        // Validation
        if (instructorType === '') {
            showMessage('Please select your instructor type', 'error');
            return;
        }
        
        if (username === '' || password === '') {
            showMessage('Please fill in all fields', 'error');
            return;
        }
        
        // Simulate login process
        showMessage('Logging in...', 'success');
        
        // In a real application, you would send this data to a server
        setTimeout(() => {
            // For demo purposes, show success message
            const departmentNames = {
                'cs': 'Computer Science',
                'it': 'Information Technology', 
                'ce': 'Computer Engineering'
            };
            
            showMessage(`Login successful! Welcome ${departmentNames[instructorType]} Instructor`, 'success');
            
            // Reset form (optional)
            // loginForm.reset();
        }, 1500);
    });
    
    function showMessage(text, type) {
        messageDiv.textContent = text;
        messageDiv.className = `message ${type}`;
        messageDiv.style.display = 'block';
        
        // Auto-hide success messages after 3 seconds
        if (type === 'success') {
            setTimeout(() => {
                messageDiv.style.display = 'none';
            }, 3000);
        }
    }
});