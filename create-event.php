<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Event - Event Registration System</title>
    <link rel="stylesheet" href="css/style.css?v=1.0.0">
</head>
<body>
    <div class="container">
        <header>
            <h1>🎉 Event Registration System</h1> 
            <nav>
                <a href="index.php">View Events</a>
                <a href="create-event.php" class="active">Create Event</a>
            </nav>
        </header>

        <main>
            <div class="page-header">
                <h2>Create New Event</h2>
                <p>Fill in the details to create a new event</p>
            </div>

            <div class="form-container">
                <form id="createEventForm">
                    <div class="form-group">
                        <label for="event_name">Event Name *</label>
                        <input type="text" id="event_name" name="event_name" required>
                    </div>

                    <div class="form-group">
                        <label for="event_date">Event Date *</label>
                        <input type="date" id="event_date" name="event_date" required>
                    </div>

                    <div class="form-group">
                        <label for="location">Location *</label>
                        <input type="text" id="location" name="location" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="max_capacity">Max Capacity *</label>
                        <input type="number" id="max_capacity" name="max_capacity" min="1" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Create Event</button>
                </form>

                <div id="message" class="message" style="display: none;"></div>
            </div>
        </main>

        <footer>
            <p>&copy; 2026 Event Registration System. All rights reserved.</p>
        </footer>
    </div>

    <script src="js/create-event.js?v=1.0.1"></script>
</body>
</html>
