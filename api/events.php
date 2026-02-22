<?php
require_once '../config/database.php';

setJSONHeaders();

$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request - Fetch all events or single event
if ($method === 'GET') {
    $conn = getDBConnection();
    
    // Check if fetching single event
    if (isset($_GET['id'])) {
        $event_id = intval($_GET['id']);
        
        // Get event details with registration count
        $sql = "SELECT e.*, 
                (SELECT COUNT(*) FROM registrations WHERE event_id = e.id) as registered_count,
                (e.max_capacity - (SELECT COUNT(*) FROM registrations WHERE event_id = e.id)) as available_seats
                FROM events e 
                WHERE e.id = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $event_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $event = $result->fetch_assoc();
            echo json_encode([
                'success' => true,
                'data' => $event
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Event not found'
            ]);
        }
        
        $stmt->close();
    } else {
        // Get all events with registration counts
        $sql = "SELECT e.*, 
                (SELECT COUNT(*) FROM registrations WHERE event_id = e.id) as registered_count,
                (e.max_capacity - (SELECT COUNT(*) FROM registrations WHERE event_id = e.id)) as available_seats
                FROM events e 
                ORDER BY e.event_date ASC";
        
        $result = $conn->query($sql);
        $events = [];
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $events[] = $row;
            }
        }
        
        echo json_encode([
            'success' => true,
            'data' => $events
        ]);
    }
    
    $conn->close();
}

// Handle POST request - Create new event
elseif ($method === 'POST') {
    $conn = getDBConnection();
    
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate input
    if (empty($input['event_name']) || empty($input['event_date']) || 
        empty($input['location']) || empty($input['max_capacity'])) {
        echo json_encode([
            'success' => false,
            'message' => 'All fields are required'
        ]);
        exit;
    }
    
    $event_name = $input['event_name'];
    $event_date = $input['event_date'];
    $location = $input['location'];
    $description = isset($input['description']) ? $input['description'] : '';
    $max_capacity = intval($input['max_capacity']);
    
    // Validate capacity
    if ($max_capacity <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Max capacity must be greater than 0'
        ]);
        exit;
    }
    
    // Insert into database
    $sql = "INSERT INTO events (event_name, event_date, location, description, max_capacity) 
            VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $event_name, $event_date, $location, $description, $max_capacity);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Event created successfully',
            'event_id' => $conn->insert_id
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create event: ' . $conn->error
        ]);
    }
    
    $stmt->close();
    $conn->close();
}

// Handle invalid methods
else {
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
}
?>
