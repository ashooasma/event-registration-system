<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Registrations - Event Registration System</title>
    <link rel="stylesheet" href="css/style.css?v=1.0.0">
</head>
<body>
<div class="container">
    <header>
        <h1>🎉 Event Registration System</h1>
        <nav>
            <a href="index.php">View Events</a>
            <a href="create-event.php">Create Event</a>
        </nav>
    </header>

    <main>
        <div class="page-header">
            <h2>Event Registrations</h2>
            <p>List of participants for this event</p>
        </div>

        <div id="reg-loading" class="loading">Loading registrations...</div>
        <div id="reg-error" class="error" style="display:none;"></div>
        <div id="reg-content" style="display:none;">
            <h3 id="event-title" style="margin-bottom:15px;"></h3>
            <p id="event-description" style="margin-bottom:20px; color:#666;"></p>
            <p id="event-info" style="margin-bottom:20px; color:#666;"></p>

            <table id="reg-table" style="width:100%; border-collapse:collapse;">
                <thead>
                <tr style="background:#f0f0f0;">
                    <th style="border:1px solid #ddd; padding:8px; text-align:left;">Name</th>
                    <th style="border:1px solid #ddd; padding:8px; text-align:left;">Email</th>
                    <th style="border:1px solid #ddd; padding:8px; text-align:left;">Phone</th>
                    <th style="border:1px solid #ddd; padding:8px; text-align:left;">Registered At</th>
                </tr>
                </thead>
                <tbody id="reg-body">
                </tbody>
            </table>

            <p id="no-reg" style="margin-top:15px; color:#666; display:none;">
                No registrations yet for this event.
            </p>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Event Registration System. All rights reserved.</p>
    </footer>
</div>
<script src="js/registrations.js?v=1.0.1"></script>
</body>
</html>
