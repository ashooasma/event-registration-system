// Fetch and display all events
function loadEvents() {
    const loadingDiv = document.getElementById('loading');
    const errorDiv = document.getElementById('error');
    const eventsContainer = document.getElementById('events-container');
    
    loadingDiv.style.display = 'block';
    errorDiv.style.display = 'none';
    eventsContainer.innerHTML = '';
    
    fetch('api/events.php')
        .then(response => response.json())
        .then(data => {
            loadingDiv.style.display = 'none';
            
            if (data.success) {
                if (data.data.length === 0) {
                    eventsContainer.innerHTML = '<p style="text-align: center; color: #666;">No events available at the moment.</p>';
                    return;
                }
                
                data.data.forEach(event => {
                    const eventCard = createEventCard(event);
                    eventsContainer.appendChild(eventCard);
                });
            } else {
                showError('Failed to load events: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            loadingDiv.style.display = 'none';
            showError('Error loading events: ' + error.message);
        });
}

function createEventCard(event) {
    const card = document.createElement('div');
    card.className = 'event-card';
    
    const isFullyBooked = event.available_seats <= 0;
    const capacityClass = isFullyBooked ? 'capacity-full' : 'capacity-available';
    const capacityText = isFullyBooked ? 'Fully Booked' : `${event.available_seats} seats available`;
    
    card.innerHTML = `
        <h3>${event.event_name}</h3>
        <div class="event-info">
            <strong>📅 Date:</strong> ${formatDate(event.event_date)}
        </div>
        <div class="event-info">
            <strong>📍 Location:</strong> ${event.location}
        </div>
        <div class="event-description">
            ${event.description || 'No description available'}
        </div>
        <div class="capacity-info">
            <div><strong>Total Capacity:</strong> ${event.max_capacity}</div>
            <div><strong>Registered:</strong> ${event.registered_count}</div>
            <div class="${capacityClass}">${capacityText}</div>
        </div>
        <div style="display:flex; gap:10px; margin-top:10px; flex-wrap:wrap;">
            <button class="btn btn-primary" onclick="openRegistrationModal(${event.id})" ${isFullyBooked ? 'disabled' : ''}>
                ${isFullyBooked ? 'Fully Booked' : 'Register Now'}
            </button>
            <a class="btn btn-secondary" href="view-registrations.php?event_id=${event.id}">
                View Registrations
            </a>
        </div>
    `;
    
    return card;
}

function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

function showError(message) {
    const errorDiv = document.getElementById('error');
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
}

// Modal
const modal = document.getElementById('registrationModal');
const span = document.getElementsByClassName('close')[0];

function openRegistrationModal(eventId) {
    document.getElementById('modal-event-id').value = eventId;
    document.getElementById('registrationForm').reset();
    const msgDiv = document.getElementById('modal-message');
    msgDiv.style.display = 'none';
    msgDiv.className = 'message';
    modal.style.display = 'block';
}

span.onclick = function() {
    modal.style.display = 'none';
}

window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}

// REAL registration form submission
document.getElementById('registrationForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const eventId = document.getElementById('modal-event-id').value;
    const name = document.getElementById('participant_name').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();

    const msgDiv = document.getElementById('modal-message');
    msgDiv.style.display = 'none';
    msgDiv.className = 'message';

    if (!name || !email || !phone) {
        msgDiv.textContent = 'All fields are required.';
        msgDiv.classList.add('error');
        msgDiv.style.display = 'block';
        return;
    }

    const payload = {
        event_id: parseInt(eventId),
        participant_name: name,
        email: email,
        phone: phone
    };

    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Submitting...';

    fetch('api/registrations.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Submit Registration';

        msgDiv.style.display = 'block';

        if (data.success) {
            msgDiv.textContent = data.message || 'Registration successful!';
            msgDiv.classList.add('success');

            // Refresh events to update capacity
            loadEvents();

            setTimeout(() => {
                modal.style.display = 'none';
            }, 1500);
        } else {
            msgDiv.textContent = data.message || 'Registration failed.';
            msgDiv.classList.add('error');
        }
    })
    .catch(err => {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Submit Registration';
        msgDiv.style.display = 'block';
        msgDiv.textContent = 'Error: ' + err.message;
        msgDiv.classList.add('error');
    });
});

document.addEventListener('DOMContentLoaded', loadEvents);
