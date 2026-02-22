<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registration System</title>
    <link rel="stylesheet" href="css/style.css?v=1.0.0">
</head>
<body>
    <div class="container">
        <header>
            <h1>🎉 Event Registration System</h1>
            <nav>
                <a href="index.php" class="active">View Events</a>
                <a href="create-event.php">Create Event</a>
            </nav>
        </header>

        <main>
            <div class="page-header">
                <h2>Upcoming Events</h2>
                <p>Browse and register for upcoming events</p>
            </div>

            <div id="loading" class="loading">Loading events...</div>
            <div id="error" class="error" style="display: none;"></div>
            <div id="events-container" class="events-grid"></div>
        </main>

        <footer>
            <p>&copy; 2026 Event Registration System. All rights reserved.</p>
        </footer>
    </div>

    <!-- Registration Modal -->
    <div id="registrationModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Register for Event</h2>
            <form id="registrationForm">
                <input type="hidden" id="modal-event-id">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" id="participant_name" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" id="email" required>
                </div>
                <div class="form-group">
                    <label>Phone *</label>
                    <input type="tel" id="phone" required>
                </div>
                <button type="submit" class="btn btn-primary">Submit Registration</button>
            </form>
            <div id="modal-message" class="message" style="display: none;"></div>
        </div>
    </div>

    <script src="js/main.js?v=1.0.1"></script>
</body>
</html>
