# Event Registration System

A full-stack web application where users can view upcoming events and register to attend them. Organizers can create new events and see who has registered.

## Features

1. **Event Listing** - Browse all upcoming events with details (name, date, location, description, available seats)
2. **Event Creation** - Add new events with name, date, location, description, and max capacity
3. **Event Registration** - Register for an event by providing name, email, and phone number
4. **View Registrations** - See the list of participants registered for each event
5. **Capacity Management** - Automatically prevents registrations when an event is fully booked
6. **Duplicate Prevention** - Blocks duplicate registrations using the same email or phone for the same event

## Tech Stack

- **Frontend:** HTML, CSS, JavaScript (Vanilla)
- **Backend:** PHP
- **Database:** MySQL
- **API:** REST API endpoints returning JSON responses

## Project Structure

```
event-registration-system/
├── api/
│   ├── events.php          # Events API (GET all/single, POST create)
│   └── registrations.php   # Registrations API (GET by event, POST register)
├── config/
│   └── database.php        # Database connection configuration
├── css/
│   └── style.css           # Application styles
├── database/
│   └── setup.sql           # Database setup script
├── js/
│   ├── main.js             # Event listing and registration logic
│   ├── create-event.js     # Event creation form logic
│   └── registrations.js    # View registrations page logic
├── index.php               # Main page - event listing
├── create-event.php        # Create event form page
└── view-registrations.php  # View registrations page
```

## Database Setup

1. Start XAMPP and ensure MySQL is running
2. Open phpMyAdmin (http://localhost/phpmyadmin) or MySQL Workbench
3. Run the SQL script located at `database/setup.sql`:

```sql
CREATE DATABASE IF NOT EXISTS event_registration;
USE event_registration;

CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    location VARCHAR(255) NOT NULL,
    description TEXT,
    max_capacity INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    participant_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id)
);
```

## How to Run

1. Install [XAMPP](https://www.apachefriends.org/download.html)
2. Clone this repository into the XAMPP `htdocs` folder:
   ```
   cd /path/to/xampp/htdocs
   git clone <repository-url>
   ```
3. Start Apache and MySQL from the XAMPP control panel
4. Run the database setup script (see Database Setup above)
5. Open your browser and navigate to:
   ```
   http://localhost/event-registration-system/
   ```

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/events.php` | Fetch all events with registration counts |
| GET | `/api/events.php?id=X` | Fetch a single event by ID |
| POST | `/api/events.php` | Create a new event (JSON body) |
| GET | `/api/registrations.php?event_id=X` | Get registrations for an event |
| POST | `/api/registrations.php` | Register for an event (JSON body) |

### Example: Create Event (POST)
```json
{
    "event_name": "Tech Conference 2026",
    "event_date": "2026-06-15",
    "location": "Convention Center",
    "description": "Annual technology conference",
    "max_capacity": 200
}
```

### Example: Register for Event (POST)
```json
{
    "event_id": 1,
    "participant_name": "John Doe",
    "email": "john@example.com",
    "phone": "1234567890"
}
```

## Challenges Faced

- **Capacity Management**: Implemented server-side validation to prevent race conditions where multiple users might try to register for the last available seat simultaneously.
- **Duplicate Registration Prevention**: Added checks for both email and phone number to ensure a participant cannot register twice for the same event.
- **Modal Registration Form**: Built a modal-based registration flow on the event listing page for a smoother user experience without page navigation.
- **Real-time UI Updates**: After successful registration, the event list automatically refreshes to show updated seat availability.
