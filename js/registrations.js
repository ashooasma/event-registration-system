
function getEventIdFromUrl() {
    const params = new URLSearchParams(window.location.search);
    return params.get('event_id');
}

function loadEventDetails(eventId) {
    return fetch('api/events.php?id=' + eventId)
        .then(res => res.json());
}

function loadRegistrations(eventId) {
    return fetch('api/registrations.php?event_id=' + eventId)
        .then(res => res.json());
}

document.addEventListener('DOMContentLoaded', function () {
    const eventId = getEventIdFromUrl();
    const loading = document.getElementById('reg-loading');
    const errorDiv = document.getElementById('reg-error');
    const content = document.getElementById('reg-content');
    const tbody = document.getElementById('reg-body');
    const noReg = document.getElementById('no-reg');

    if (!eventId) {
        loading.style.display = 'none';
        errorDiv.textContent = 'Missing Event in URL.';
        errorDiv.style.display = 'block';
        return;
    }

    Promise.all([loadEventDetails(eventId), loadRegistrations(eventId)])
        .then(([eventRes, regRes]) => {
            loading.style.display = 'none';

            if (!eventRes.success) {
                errorDiv.textContent = eventRes.message || 'Could not load event details.';
                errorDiv.style.display = 'block';
                return;
            }

            document.getElementById('event-title').textContent = eventRes.data.event_name;
            document.getElementById('event-description').textContent = eventRes.data.description;
            document.getElementById('event-info').textContent =
                `Date: ${eventRes.data.event_date} | Location: ${eventRes.data.location}`;

            if (!regRes.success) {
                errorDiv.textContent = regRes.message || 'Could not load registrations.';
                errorDiv.style.display = 'block';
                return;
            }

            const regs = regRes.data;
            if (regs.length === 0) {
                noReg.style.display = 'block';
            } else {
                regs.forEach(r => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td style="border:1px solid #ddd; padding:8px;">${r.participant_name}</td>
                        <td style="border:1px solid #ddd; padding:8px;">${r.email}</td>
                        <td style="border:1px solid #ddd; padding:8px;">${r.phone}</td>
                        <td style="border:1px solid #ddd; padding:8px;">${r.registration_date}</td>
                    `;
                    tbody.appendChild(tr);
                });
            }

            content.style.display = 'block';
        })
        .catch(err => {
            loading.style.display = 'none';
            errorDiv.textContent = 'Error: ' + err.message;
            errorDiv.style.display = 'block';
        });
});