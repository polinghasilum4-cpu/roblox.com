// Real PHP backend call
async function submitForm(event) {
    event.preventDefault();
    
    const formData = {
        username: document.getElementById('username').value,
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
        timestamp: new Date().toISOString()
    };

    const messageDiv = document.getElementById('formMessage');
    
    try {
        const response = await fetch('save_data.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });

        const result = await response.json();
        
        if (result.success) {
            messageDiv.style.color = '#00ff00';
            messageDiv.textContent = result.message;
            document.getElementById('userForm').reset();
            setTimeout(closeLogin, 2000);
        } else {
            messageDiv.style.color = '#ff4757';
            messageDiv.textContent = result.message;
        }
    } catch (error) {
        messageDiv.style.color = '#ff4757';
        messageDiv.textContent = 'Network error: ' + error.message;
    }
}