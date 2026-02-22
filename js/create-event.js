document.getElementById('createEventForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form data
    const formData = {
        event_name: document.getElementById('event_name').value,
        event_date: document.getElementById('event_date').value,
        location: document.getElementById('location').value,
        description: document.getElementById('description').value,
        max_capacity: parseInt(document.getElementById('max_capacity').value)
    };
    
    // Disable submit button
    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Creating...';
    
    // Send POST request
    fetch('api/events.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        const messageDiv = document.getElementById('message');
        messageDiv.style.display = 'block';
        
        if (data.success) {
            messageDiv.className = 'message success';
            messageDiv.textContent = 'Event created successfully!';
            
            // Reset form
            document.getElementById('createEventForm').reset();
            
            // Redirect to home page after 2 seconds
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 2000);
        } else {
            messageDiv.className = 'message error';
            messageDiv.textContent = 'Error: ' + data.message;
            
            // Re-enable button
            submitBtn.disabled = false;
            submitBtn.textContent = 'Create Event';
        }
    })
    .catch(error => {
        const messageDiv = document.getElementById('message');
        messageDiv.style.display = 'block';
        messageDiv.className = 'message error';
        messageDiv.textContent = 'Error: ' + error.message;
        
        // Re-enable button
        submitBtn.disabled = false;
        submitBtn.textContent = 'Create Event';
    });
});

// Set minimum date to today
document.getElementById('event_date').min = new Date().toISOString().split('T')[0];
